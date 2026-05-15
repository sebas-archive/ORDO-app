<?php

class Activity
{
    private $conn;

    public function __construct($db)
    {
        $this->conn = $db;
    }

    public function log(int $userId, string $entityType, int $entityId, string $action, ?string $detail = null): bool
    {
        $stmt = $this->conn->prepare(
            'INSERT INTO activity_log (user_id, entity_type, entity_id, action, detail)
             VALUES (?, ?, ?, ?, ?)'
        );
        return $stmt->execute([$userId, $entityType, $entityId, $action, $detail]);
    }

    public function recent(int $userId, int $limit = 8): array
    {
        $stmt = $this->conn->prepare(
            'SELECT * FROM activity_log
             WHERE user_id = ?
             ORDER BY created_at DESC LIMIT ?'
        );
        $stmt->bindValue(1, $userId, PDO::PARAM_INT);
        $stmt->bindValue(2, $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }
}
