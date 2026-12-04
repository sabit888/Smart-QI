<?php
/**
 * Question Model (Entity 2 for CRUD)
 * Demonstrates complete Create, Read, Update, Delete with PDO prepared statements.
 */

require_once APP_ROOT . '/core/Model.php';

class Question extends Model {
    /**
     * Read all questions for a specific quiz
     */
    public function getByQuizId(int $quizId): array {
        $stmt = $this->db->prepare(
            "SELECT * FROM questions WHERE quiz_id = :quiz_id ORDER BY id ASC"
        );
        $stmt->execute([':quiz_id' => $quizId]);
        return $stmt->fetchAll();
    }

    /**
     * Read single question by ID
     */
    public function getById(int $id): ?array {
        $stmt = $this->db->prepare("SELECT * FROM questions WHERE id = :id LIMIT 1");
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    /**
     * CREATE Question
     */
    public function create(int $quizId, string $text, string $optA, string $optB, string $optC, string $optD, string $correctOpt, int $marks = 1, ?string $explanation = null): int {
        $stmt = $this->db->prepare(
            "INSERT INTO questions (quiz_id, question_text, option_a, option_b, option_c, option_d, correct_option, marks, explanation)
             VALUES (:quiz_id, :text, :opt_a, :opt_b, :opt_c, :opt_d, :correct_opt, :marks, :explanation)"
        );
        $stmt->execute([
            ':quiz_id'     => $quizId,
            ':text'        => $text,
            ':opt_a'       => $optA,
            ':opt_b'       => $optB,
            ':opt_c'       => $optC,
            ':opt_d'       => $optD,
            ':correct_opt' => strtoupper($correctOpt),
            ':marks'       => $marks,
            ':explanation' => $explanation
        ]);
        return (int) $this->db->lastInsertId();
    }

    /**
     * UPDATE Question
     */
    public function update(int $id, string $text, string $optA, string $optB, string $optC, string $optD, string $correctOpt, int $marks = 1, ?string $explanation = null): bool {
        $stmt = $this->db->prepare(
            "UPDATE questions 
             SET question_text = :text, option_a = :opt_a, option_b = :opt_b, 
                 option_c = :opt_c, option_d = :opt_d, correct_option = :correct_opt, marks = :marks, explanation = :explanation
             WHERE id = :id"
        );
        return $stmt->execute([
            ':id'          => $id,
            ':text'        => $text,
            ':opt_a'       => $optA,
            ':opt_b'       => $optB,
            ':opt_c'       => $optC,
            ':opt_d'       => $optD,
            ':correct_opt' => strtoupper($correctOpt),
            ':marks'       => $marks,
            ':explanation' => $explanation
        ]);
    }

    /**
     * DELETE Question
     */
    public function delete(int $id): bool {
        $stmt = $this->db->prepare("DELETE FROM questions WHERE id = :id");
        return $stmt->execute([':id' => $id]);
    }

    public function countAll(): int {
        $stmt = $this->db->query("SELECT COUNT(*) as total FROM questions");
        return (int) ($stmt->fetch()['total'] ?? 0);
    }
}
