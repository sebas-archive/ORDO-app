<?php

class Note
{
    private $conn;

    public function __construct($db)
    {
        $this->conn = $db;
    }

    public function allByUser(int $userId): array
    {
        $stmt = $this->conn->prepare(
            'SELECT * FROM notes WHERE user_id = ? ORDER BY updated_at DESC'
        );
        $stmt->execute([$userId]);
        return $stmt->fetchAll();
    }

    public function findById(int $id): array|false
    {
        $stmt = $this->conn->prepare('SELECT * FROM notes WHERE id = ?');
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function create(array $data, int $userId): int
    {
        $stmt = $this->conn->prepare(
            'INSERT INTO notes (user_id, title, emoji, content, color) VALUES (?, ?, ?, ?, ?)'
        );
        $stmt->execute([
            $userId,
            htmlspecialchars($data['title']),
            $data['emoji'] ?? '📝',
            htmlspecialchars($data['content'] ?? ''),
            $data['color'] ?? '#ffffff',
        ]);
        return (int) $this->conn->lastInsertId();
    }

    public function update(int $id, array $data): bool
    {
        $stmt = $this->conn->prepare(
            'UPDATE notes SET title = ?, emoji = ?, content = ?, color = ? WHERE id = ?'
        );
        return $stmt->execute([
            htmlspecialchars($data['title']),
            $data['emoji'] ?? '📝',
            htmlspecialchars($data['content'] ?? ''),
            $data['color'] ?? '#ffffff',
            $id,
        ]);
    }

    public function delete(int $id): bool
    {
        $stmt = $this->conn->prepare('DELETE FROM notes WHERE id = ?');
        return $stmt->execute([$id]);
    }

    public function countByUser(int $userId): int
    {
        $stmt = $this->conn->prepare(
            'SELECT COUNT(*) FROM notes WHERE user_id = ?'
        );
        $stmt->execute([$userId]);
        return (int) $stmt->fetchColumn();
    }
}
