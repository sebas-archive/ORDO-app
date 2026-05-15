<?php

class Comment
{
    private $conn;

    public function __construct($db)
    {
        $this->conn = $db;
    }

    public function byTask(int $taskId): array
    {
        $stmt = $this->conn->prepare(
            'SELECT c.*, u.name AS user_name
             FROM task_comments c
             LEFT JOIN users u ON u.id = c.user_id
             WHERE c.task_id = ?
             ORDER BY c.created_at ASC'
        );
        $stmt->execute([$taskId]);
        return $stmt->fetchAll();
    }

    public function create(int $taskId, int $userId, string $body): bool
    {
        $body = trim($body);
        if ($body === '') return false;
        $stmt = $this->conn->prepare(
            'INSERT INTO task_comments (task_id, user_id, body) VALUES (?, ?, ?)'
        );
        return $stmt->execute([$taskId, $userId, htmlspecialchars($body)]);
    }

    public function delete(int $id, int $userId): bool
    {
        $stmt = $this->conn->prepare(
            'DELETE FROM task_comments WHERE id = ? AND user_id = ?'
        );
        return $stmt->execute([$id, $userId]);
    }
}
