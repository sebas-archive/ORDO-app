<?php

class User
{
    private $conn;

    public function __construct($db)
    {
        $this->conn = $db;
    }

    public function findByEmail(string $email): array|false
    {
        $stmt = $this->conn->prepare('SELECT * FROM users WHERE email = ?');
        $stmt->execute([$email]);
        return $stmt->fetch();
    }

    public function findById(int $id): array|false
    {
        $stmt = $this->conn->prepare(
            'SELECT id, name, email, avatar, bio, created_at FROM users WHERE id = ?'
        );
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function create(array $data): bool
    {
        $stmt = $this->conn->prepare(
            'INSERT INTO users (name, email, password) VALUES (?, ?, ?)'
        );
        return $stmt->execute([
            htmlspecialchars($data['name']),
            htmlspecialchars($data['email']),
            password_hash($data['password'], PASSWORD_DEFAULT),
        ]);
    }

    public function updateProfile(int $id, array $data): bool
    {
        $stmt = $this->conn->prepare(
            'UPDATE users SET name = ?, email = ?, avatar = ?, bio = ? WHERE id = ?'
        );
        return $stmt->execute([
            htmlspecialchars($data['name']),
            htmlspecialchars($data['email']),
            !empty($data['avatar']) ? trim($data['avatar']) : null,
            !empty($data['bio'])    ? htmlspecialchars($data['bio']) : null,
            $id,
        ]);
    }

    public function updatePassword(int $id, string $newPassword): bool
    {
        $stmt = $this->conn->prepare('UPDATE users SET password = ? WHERE id = ?');
        return $stmt->execute([
            password_hash($newPassword, PASSWORD_DEFAULT),
            $id,
        ]);
    }

    public function verifyPassword(int $id, string $password): bool
    {
        $stmt = $this->conn->prepare('SELECT password FROM users WHERE id = ?');
        $stmt->execute([$id]);
        $row = $stmt->fetch();
        return $row && password_verify($password, $row['password']);
    }

    public function emailExistsForOther(string $email, int $exceptId): bool
    {
        $stmt = $this->conn->prepare(
            'SELECT COUNT(*) FROM users WHERE email = ? AND id <> ?'
        );
        $stmt->execute([$email, $exceptId]);
        return (int) $stmt->fetchColumn() > 0;
    }
}
