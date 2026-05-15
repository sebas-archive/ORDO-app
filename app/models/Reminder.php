<?php

class Reminder
{
    private $conn;

    public function __construct($db)
    {
        $this->conn = $db;
    }

    public function allByUser(int $userId): array
    {
        $stmt = $this->conn->prepare(
            'SELECT * FROM reminders WHERE user_id = ? ORDER BY remind_at ASC'
        );
        $stmt->execute([$userId]);
        return $stmt->fetchAll();
    }

    public function findById(int $id): array|false
    {
        $stmt = $this->conn->prepare('SELECT * FROM reminders WHERE id = ?');
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function upcoming(int $userId, int $limit = 5): array
    {
        $stmt = $this->conn->prepare(
            'SELECT * FROM reminders
             WHERE user_id = ? AND remind_at >= NOW() AND acknowledged = 0
             ORDER BY remind_at ASC LIMIT ?'
        );
        $stmt->bindValue(1, $userId, PDO::PARAM_INT);
        $stmt->bindValue(2, $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    /** Recordatorios que deben dispararse ahora (vencidos y no acked) */
    public function dueNow(int $userId): array
    {
        $stmt = $this->conn->prepare(
            'SELECT * FROM reminders
             WHERE user_id = ?
             AND remind_at <= NOW()
             AND acknowledged = 0
             ORDER BY remind_at ASC'
        );
        $stmt->execute([$userId]);
        return $stmt->fetchAll();
    }

    public function create(array $data, int $userId): int
    {
        $stmt = $this->conn->prepare(
            'INSERT INTO reminders (user_id, title, description, remind_at, sound)
             VALUES (?, ?, ?, ?, ?)'
        );
        $stmt->execute([
            $userId,
            htmlspecialchars($data['title']),
            htmlspecialchars($data['description'] ?? ''),
            $data['remind_at'],
            $data['sound'] ?? 'bell',
        ]);
        return (int) $this->conn->lastInsertId();
    }

    public function update(int $id, array $data): bool
    {
        $stmt = $this->conn->prepare(
            'UPDATE reminders SET title = ?, description = ?, remind_at = ?, sound = ?,
                                  fired = 0, acknowledged = 0
             WHERE id = ?'
        );
        return $stmt->execute([
            htmlspecialchars($data['title']),
            htmlspecialchars($data['description'] ?? ''),
            $data['remind_at'],
            $data['sound'] ?? 'bell',
            $id,
        ]);
    }

    public function delete(int $id): bool
    {
        $stmt = $this->conn->prepare('DELETE FROM reminders WHERE id = ?');
        return $stmt->execute([$id]);
    }

    public function acknowledge(int $id): bool
    {
        $stmt = $this->conn->prepare(
            'UPDATE reminders SET acknowledged = 1, fired = 1 WHERE id = ?'
        );
        return $stmt->execute([$id]);
    }

    public function markFired(int $id): bool
    {
        $stmt = $this->conn->prepare('UPDATE reminders SET fired = 1 WHERE id = ?');
        return $stmt->execute([$id]);
    }

    public function countActive(int $userId): int
    {
        $stmt = $this->conn->prepare(
            'SELECT COUNT(*) FROM reminders WHERE user_id = ? AND acknowledged = 0'
        );
        $stmt->execute([$userId]);
        return (int) $stmt->fetchColumn();
    }
}
