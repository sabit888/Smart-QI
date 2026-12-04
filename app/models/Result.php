<?php
/**
 * Result Model
 * Records exam attempts and question-level answers using database transactions.
 */

require_once APP_ROOT . '/core/Model.php';

class Result extends Model {
    /**
     * Store complete exam result and details within a secure transaction
     */
    public function recordAttempt(
        int $userId, 
        int $quizId, 
        int $totalQuestions, 
        int $correctAnswers, 
        float $scorePercentage, 
        string $status, 
        int $timeTaken, 
        array $answerAudit,
        int $incorrectAnswers = 0,
        int $unansweredCount = 0,
        float $negativeMarksDeducted = 0.00,
        float $earnedMarks = 0.00,
        float $totalMarks = 0.00,
        ?string $certificateId = null,
        string $studentName = ''
    ): int {
        try {
            $this->db->beginTransaction();

            // Auto-generate a certificate ID for passing students
            if ($status === 'Passed' && empty($certificateId)) {
                $certificateId = 'SQI-' . date('Y') . '-' . strtoupper(substr(bin2hex(random_bytes(4)), 0, 8));
            }

            $stmt = $this->db->prepare(
                "INSERT INTO results (user_id, student_name, quiz_id, total_questions, correct_answers, score_percentage, status, time_taken_seconds, incorrect_answers, unanswered_count, negative_marks_deducted, earned_marks, total_marks, certificate_id)
                 VALUES (:user_id, :student_name, :quiz_id, :total, :correct, :score, :status, :time_taken, :incorrect, :unanswered, :neg_deducted, :earned, :tot_marks, :cert_id)"
            );
            $stmt->execute([
                ':user_id'      => $userId,
                ':student_name' => $studentName,
                ':quiz_id'      => $quizId,
                ':total'        => $totalQuestions,
                ':correct'      => $correctAnswers,
                ':score'        => $scorePercentage,
                ':status'       => $status,
                ':time_taken'   => $timeTaken,
                ':incorrect'    => $incorrectAnswers,
                ':unanswered'   => $unansweredCount,
                ':neg_deducted' => $negativeMarksDeducted,
                ':earned'       => $earnedMarks,
                ':tot_marks'    => $totalMarks,
                ':cert_id'      => $certificateId
            ]);

            $resultId = (int) $this->db->lastInsertId();

            // Insert per-question audit records
            $detailStmt = $this->db->prepare(
                "INSERT INTO result_details (result_id, student_id, question_id, selected_option, is_correct)
                 VALUES (:result_id, :student_id, :question_id, :selected, :is_correct)"
            );

            foreach ($answerAudit as $audit) {
                $detailStmt->execute([
                    ':result_id'   => $resultId,
                    ':student_id'  => $userId,
                    ':question_id' => $audit['question_id'],
                    ':selected'    => $audit['selected_option'],
                    ':is_correct'  => $audit['is_correct'],
                ]);
            }

            $this->db->commit();
            return $resultId;
        } catch (Exception $e) {
            $this->db->rollBack();
            throw $e;
        }
    }

    /**
     * Check for rapid duplicate submission within a time window (Race Condition Prevention)
     */
    public function getRecentSubmission(int $userId, int $quizId, int $secondsWindow = 6): ?array {
        $stmt = $this->db->prepare(
            "SELECT * FROM results 
             WHERE user_id = :user_id AND quiz_id = :quiz_id 
               AND attempted_at >= DATE_SUB(NOW(), INTERVAL :sec SECOND)
             ORDER BY id DESC LIMIT 1"
        );
        $stmt->execute([
            ':user_id' => $userId,
            ':quiz_id' => $quizId,
            ':sec'     => $secondsWindow
        ]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    /**
     * Get result details by ID
     */
    public function getById(int $resultId): ?array {
        $stmt = $this->db->prepare(
            "SELECT r.*, q.title as quiz_title, q.category, q.difficulty, q.pass_percentage, q.negative_marking, u.name as student_name, u.email as student_email
             FROM results r
             JOIN quizzes q ON r.quiz_id = q.id
             JOIN users u ON r.user_id = u.id
             WHERE r.id = :id LIMIT 1"
        );
        $stmt->execute([':id' => $resultId]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    /**
     * Get single result by ID with certificate information
     */
    public function getByCertificateId(string $certId): ?array {
        $stmt = $this->db->prepare(
            "SELECT r.*, q.title as quiz_title, q.category, q.difficulty, q.pass_percentage, u.name as student_name, u.email as student_email
             FROM results r
             JOIN quizzes q ON r.quiz_id = q.id
             JOIN users u ON r.user_id = u.id
             WHERE r.certificate_id = :cert_id LIMIT 1"
        );
        $stmt->execute([':cert_id' => $certId]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    /**
     * Get result breakdown per question with assigned marks and explanation
     */
    public function getBreakdown(int $resultId): array {
        $stmt = $this->db->prepare(
            "SELECT rd.*, q.question_text, q.option_a, q.option_b, q.option_c, q.option_d, q.correct_option, q.marks, q.explanation
             FROM result_details rd
             JOIN questions q ON rd.question_id = q.id
             WHERE rd.result_id = :result_id"
        );
        $stmt->execute([':result_id' => $resultId]);
        return $stmt->fetchAll();
    }

    /**
     * Get student attempts
     */
    public function getByUserId(int $userId): array {
        $stmt = $this->db->prepare(
            "SELECT r.*, q.title as quiz_title, q.duration_minutes
             FROM results r
             JOIN quizzes q ON r.quiz_id = q.id
             WHERE r.user_id = :user_id
             ORDER BY r.id DESC"
        );
        $stmt->execute([':user_id' => $userId]);
        return $stmt->fetchAll();
    }

    /**
     * Admin: get all results with optional quiz filtering
     */
    public function getAllForAdmin(?int $quizId = null): array {
        if ($quizId !== null && $quizId > 0) {
            $sql = "SELECT r.*, q.title as quiz_title, u.name as student_name, u.email as student_email
                    FROM results r
                    JOIN quizzes q ON r.quiz_id = q.id
                    JOIN users u ON r.user_id = u.id
                    WHERE r.quiz_id = :quiz_id
                    ORDER BY r.id DESC";
            $stmt = $this->db->prepare($sql);
            $stmt->execute([':quiz_id' => $quizId]);
            return $stmt->fetchAll();
        }

        $sql = "SELECT r.*, q.title as quiz_title, u.name as student_name, u.email as student_email
                FROM results r
                JOIN quizzes q ON r.quiz_id = q.id
                JOIN users u ON r.user_id = u.id
                ORDER BY r.id DESC";
        return $this->db->query($sql)->fetchAll();
    }

    /**
     * Admin: get participation statistics for each quiz (Exam Report Summary)
     */
    public function getQuizParticipationStats(): array {
        $sql = "SELECT q.id as quiz_id, q.title as quiz_title, q.category, q.difficulty, q.pass_percentage,
                       COUNT(r.id) as total_attempts,
                       COUNT(DISTINCT r.user_id) as total_participants,
                       COALESCE(SUM(CASE WHEN r.status = 'Passed' THEN 1 ELSE 0 END), 0) as passed_count,
                       COALESCE(ROUND(AVG(r.score_percentage), 1), 0) as average_score
                FROM quizzes q
                LEFT JOIN results r ON q.id = r.quiz_id
                GROUP BY q.id, q.title, q.category, q.difficulty, q.pass_percentage
                ORDER BY total_participants DESC, q.id ASC";
        return $this->db->query($sql)->fetchAll();
    }

    public function countTotalAttempts(): int {
        $stmt = $this->db->query("SELECT COUNT(*) as total FROM results");
        return (int) ($stmt->fetch()['total'] ?? 0);
    }

    /**
     * Get Ranked Leaderboard
     * Demonstrates PHP Associative Arrays & Array Sorting Functions (Lecture 4 Slide 54-61)
     */
    public function getLeaderboard(?int $quizId = null): array {
        if ($quizId !== null && $quizId > 0) {
            $stmt = $this->db->prepare(
                "SELECT r.id, r.user_id, r.quiz_id, r.score_percentage, r.correct_answers, 
                        r.total_questions, r.time_taken_seconds, r.attempted_at,
                        u.name as student_name, u.email as student_email,
                        q.title as quiz_title
                 FROM results r
                 JOIN users u ON r.user_id = u.id
                 JOIN quizzes q ON r.quiz_id = q.id
                 WHERE r.quiz_id = :quiz_id"
            );
            $stmt->execute([':quiz_id' => $quizId]);
            $rows = $stmt->fetchAll();
        } else {
            $sql = "SELECT r.id, r.user_id, r.quiz_id, r.score_percentage, r.correct_answers, 
                           r.total_questions, r.time_taken_seconds, r.attempted_at,
                           u.name as student_name, u.email as student_email,
                           q.title as quiz_title
                    FROM results r
                    JOIN users u ON r.user_id = u.id
                    JOIN quizzes q ON r.quiz_id = q.id";
            $rows = $this->db->query($sql)->fetchAll();
        }

        // Apply PHP Array Sorting algorithm on associative rows
        // Lecture 4: Sorting by score (descending) and time taken (ascending)
        usort($rows, function($a, $b) {
            if ($a['score_percentage'] == $b['score_percentage']) {
                return $a['time_taken_seconds'] <=> $b['time_taken_seconds'];
            }
            return ($a['score_percentage'] > $b['score_percentage']) ? -1 : 1;
        });

        // Add Rank property using foreach key loop (Lecture 4)
        $ranked = [];
        $rank = 1;
        foreach ($rows as $row) {
            $row['rank'] = $rank++;
            $ranked[] = $row;
        }

        return $ranked;
    }
}
