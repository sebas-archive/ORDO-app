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
        $stmt = $this->conn->prepare('SELECT id, name, email, created_at FROM users WHERE id = ?');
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
}
