<?php
/**
 * User Model
 * Handles user persistence, authentication, and role queries.
 */

require_once APP_ROOT . '/core/Model.php';

class User extends Model {
    public function findByEmail(string $email): ?array {
        $stmt = $this->db->prepare("SELECT * FROM users WHERE email = :email LIMIT 1");
        $stmt->execute([':email' => $email]);
        $user = $stmt->fetch();
        return $user ?: null;
    }

    public function findById(int $id): ?array {
        $stmt = $this->db->prepare("SELECT id, name, email, role, created_at FROM users WHERE id = :id LIMIT 1");
        $stmt->execute([':id' => $id]);
        $user = $stmt->fetch();
        return $user ?: null;
    }

    public function create(string $name, string $email, string $password, string $role = 'student'): int {
        // Task 4 - Q7: Password Hashing using BCRYPT
        $hash = password_hash($password, PASSWORD_BCRYPT);

        $stmt = $this->db->prepare(
            "INSERT INTO users (name, email, password, role) VALUES (:name, :email, :password, :role)"
        );
        $stmt->execute([
            ':name'     => $name,
            ':email'    => $email,
            ':password' => $hash,
            ':role'     => $role
        ]);
        return (int) $this->db->lastInsertId();
    }

    public function countStudents(): int {
        $stmt = $this->db->query("SELECT COUNT(*) as total FROM users WHERE role = 'student'");
        return (int) ($stmt->fetch()['total'] ?? 0);
    }

    /**
     * Create or replace verification code for password reset
     */
    public function createPasswordResetCode(string $email, string $code): bool {
        // Delete previous unused codes
        $del = $this->db->prepare("DELETE FROM password_resets WHERE email = :email");
        $del->execute([':email' => $email]);

        // Insert fresh code expiring in 15 minutes using MySQL server clock
        $stmt = $this->db->prepare(
            "INSERT INTO password_resets (email, code, expires_at) 
             VALUES (:email, :code, DATE_ADD(NOW(), INTERVAL 15 MINUTE))"
        );
        return $stmt->execute([
            ':email' => $email,
            ':code'  => $code
        ]);
    }

    /**
     * Verify if code is valid and not expired
     */
    public function verifyPasswordResetCode(string $email, string $code): bool {
        $stmt = $this->db->prepare(
            "SELECT id FROM password_resets 
             WHERE email = :email AND code = :code AND expires_at > NOW() 
             ORDER BY id DESC LIMIT 1"
        );
        $stmt->execute([
            ':email' => $email,
            ':code'  => trim($code)
        ]);
        return (bool) $stmt->fetch();
    }

    /**
     * Update user password using BCRYPT hash
     */
    public function updatePassword(string $email, string $newPassword): bool {
        $hash = password_hash($newPassword, PASSWORD_BCRYPT);
        $stmt = $this->db->prepare("UPDATE users SET password = :password WHERE email = :email");
        return $stmt->execute([
            ':password' => $hash,
            ':email'    => $email
        ]);
    }

    /**
     * Delete used password reset codes
     */
    public function clearPasswordResetCodes(string $email): bool {
        $stmt = $this->db->prepare("DELETE FROM password_resets WHERE email = :email");
        return $stmt->execute([':email' => $email]);
    }
}
