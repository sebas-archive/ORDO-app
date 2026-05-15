<?php

class Task
{
    private $conn;

    public function __construct($db)
    {
        $this->conn = $db;
    }

    public function allByUser(int $userId): array
    {
        $stmt = $this->conn->prepare(
            'SELECT * FROM tasks WHERE user_id = ? ORDER BY created_at DESC'
        );
        $stmt->execute([$userId]);
        return $stmt->fetchAll();
    }

    public function findById(int $id): array|false
    {
        $stmt = $this->conn->prepare('SELECT * FROM tasks WHERE id = ?');
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function create(array $data, int $userId): bool
    {
        $stmt = $this->conn->prepare(
            'INSERT INTO tasks (user_id, title, description, priority, due_date, reminder_at)
             VALUES (?, ?, ?, ?, ?, ?)'
        );
        return $stmt->execute([
            $userId,
            htmlspecialchars($data['title']),
            htmlspecialchars($data['description'] ?? ''),
            $data['priority'] ?? 'medium',
            $data['due_date'] ?: null,
            $data['reminder_at'] ?: null,
        ]);
    }

    public function update(int $id, array $data): bool
    {
        $stmt = $this->conn->prepare(
            'UPDATE tasks SET title=?, description=?, priority=?, due_date=?, reminder_at=?
             WHERE id=?'
        );
        return $stmt->execute([
            htmlspecialchars($data['title']),
            htmlspecialchars($data['description'] ?? ''),
            $data['priority'] ?? 'medium',
            $data['due_date'] ?: null,
            $data['reminder_at'] ?: null,
            $id,
        ]);
    }

    public function delete(int $id): bool
    {
        $stmt = $this->conn->prepare('DELETE FROM tasks WHERE id = ?');
        return $stmt->execute([$id]);
    }

    public function toggleStatus(int $id): bool
    {
        $task = $this->findById($id);
        $newStatus = ($task['status'] === 'completed') ? 'pending' : 'completed';
        $stmt = $this->conn->prepare('UPDATE tasks SET status = ? WHERE id = ?');
        return $stmt->execute([$newStatus, $id]);
    }

    public function countByStatus(int $userId): array
    {
        $stmt = $this->conn->prepare(
            "SELECT status, COUNT(*) as total FROM tasks WHERE user_id = ? GROUP BY status"
        );
        $stmt->execute([$userId]);
        $counts = ['pending' => 0, 'in_progress' => 0, 'completed' => 0];
        foreach ($stmt->fetchAll() as $row) {
            $counts[$row['status']] = (int) $row['total'];
        }
        return $counts;
    }

    public function upcomingReminders(int $userId): array
    {
        $stmt = $this->conn->prepare(
            'SELECT * FROM tasks
             WHERE user_id = ? AND reminder_at IS NOT NULL AND reminder_at >= NOW()
             ORDER BY reminder_at ASC LIMIT 5'
        );
        $stmt->execute([$userId]);
        return $stmt->fetchAll();
    }
}
