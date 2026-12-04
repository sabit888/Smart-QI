<?php
/**
 * Quiz Model (Entity 1 for CRUD)
 * Demonstrates complete Create, Read, Update, Delete with PDO prepared statements.
 */

require_once APP_ROOT . '/core/Model.php';

class Quiz extends Model {
    /**
     * Read all quizzes with question counts
     */
    public function getAll(): array {
        $sql = "SELECT q.*, u.name as creator_name, 
                       (SELECT COUNT(*) FROM questions WHERE quiz_id = q.id) as question_count
                FROM quizzes q
                LEFT JOIN users u ON q.created_by = u.id
                ORDER BY q.id DESC";
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll();
    }

    /**
     * Read active quizzes for students
     */
    public function getActiveQuizzes(): array {
        $sql = "SELECT q.*, 
                       (SELECT COUNT(*) FROM questions WHERE quiz_id = q.id) as question_count
                FROM quizzes q
                WHERE q.is_active = 1
                ORDER BY q.id DESC";
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll();
    }

    /**
     * Read single quiz by ID
     */
    public function getById(int $id): ?array {
        $stmt = $this->db->prepare(
            "SELECT q.*, (SELECT COUNT(*) FROM questions WHERE quiz_id = q.id) as question_count 
             FROM quizzes q WHERE q.id = :id LIMIT 1"
        );
        $stmt->execute([':id' => $id]);
        $quiz = $stmt->fetch();
        return $quiz ?: null;
    }

    /**
     * CREATE Quiz
     */
    public function create(string $title, string $description, int $duration, float $passPercentage, int $createdBy, string $category = 'Web Engineering', string $difficulty = 'Intermediate', float $negativeMarking = 0.00): int {
        $stmt = $this->db->prepare(
            "INSERT INTO quizzes (title, category, description, duration_minutes, difficulty, pass_percentage, negative_marking, is_active, created_by)
             VALUES (:title, :category, :description, :duration, :difficulty, :pass, :negative_marking, 1, :created_by)"
        );
        $stmt->execute([
            ':title'            => $title,
            ':category'         => $category,
            ':description'      => $description,
            ':duration'         => $duration,
            ':difficulty'       => $difficulty,
            ':pass'             => $passPercentage,
            ':negative_marking' => $negativeMarking,
            ':created_by'       => $createdBy
        ]);
        return (int) $this->db->lastInsertId();
    }

    /**
     * UPDATE Quiz
     */
    public function update(int $id, string $title, string $description, int $duration, float $passPercentage, int $isActive, string $category = 'Web Engineering', string $difficulty = 'Intermediate', float $negativeMarking = 0.00): bool {
        $stmt = $this->db->prepare(
            "UPDATE quizzes 
             SET title = :title, category = :category, description = :description, duration_minutes = :duration, 
                 difficulty = :difficulty, pass_percentage = :pass, negative_marking = :negative_marking, is_active = :active
             WHERE id = :id"
        );
        return $stmt->execute([
            ':id'               => $id,
            ':title'            => $title,
            ':category'         => $category,
            ':description'      => $description,
            ':duration'         => $duration,
            ':difficulty'       => $difficulty,
            ':pass'             => $passPercentage,
            ':negative_marking' => $negativeMarking,
            ':active'           => $isActive
        ]);
    }

    /**
     * DELETE Quiz
     */
    public function delete(int $id): bool {
        $stmt = $this->db->prepare("DELETE FROM quizzes WHERE id = :id");
        return $stmt->execute([':id' => $id]);
    }

    public function countAll(): int {
        $stmt = $this->db->query("SELECT COUNT(*) as total FROM quizzes");
        return (int) ($stmt->fetch()['total'] ?? 0);
    }
}
