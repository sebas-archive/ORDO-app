<?php

class Task
{
    private $conn;

    public function __construct($db)
    {
        $this->conn = $db;
    }

    public function allByUser(int $userId, bool $rootOnly = true): array
    {
        $sql = 'SELECT * FROM tasks WHERE user_id = ?';
        if ($rootOnly) {
            $sql .= ' AND parent_id IS NULL';
        }
        $sql .= ' ORDER BY
                    CASE status
                        WHEN "in_progress" THEN 1
                        WHEN "pending"     THEN 2
                        WHEN "completed"   THEN 3
                    END,
                    FIELD(priority, "high", "medium", "low"),
                    created_at DESC';
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([$userId]);
        return $stmt->fetchAll();
    }

    public function findById(int $id): array|false
    {
        $stmt = $this->conn->prepare('SELECT * FROM tasks WHERE id = ?');
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function subtasks(int $parentId): array
    {
        $stmt = $this->conn->prepare(
            'SELECT * FROM tasks WHERE parent_id = ? ORDER BY created_at ASC'
        );
        $stmt->execute([$parentId]);
        return $stmt->fetchAll();
    }

    public function create(array $data, int $userId): int
    {
        $stmt = $this->conn->prepare(
            'INSERT INTO tasks (user_id, parent_id, project_id, title, description, priority, due_date, reminder_at)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?)'
        );
        $stmt->execute([
            $userId,
            !empty($data['parent_id'])  ? (int) $data['parent_id']  : null,
            !empty($data['project_id']) ? (int) $data['project_id'] : null,
            htmlspecialchars($data['title']),
            htmlspecialchars($data['description'] ?? ''),
            $data['priority'] ?? 'medium',
            $data['due_date'] ?: null,
            $data['reminder_at'] ?: null,
        ]);
        return (int) $this->conn->lastInsertId();
    }

    public function update(int $id, array $data): bool
    {
        $stmt = $this->conn->prepare(
            'UPDATE tasks SET title = ?, description = ?, priority = ?, due_date = ?, reminder_at = ?, project_id = ?
             WHERE id = ?'
        );
        return $stmt->execute([
            htmlspecialchars($data['title']),
            htmlspecialchars($data['description'] ?? ''),
            $data['priority'] ?? 'medium',
            $data['due_date'] ?: null,
            $data['reminder_at'] ?: null,
            !empty($data['project_id']) ? (int)$data['project_id'] : null,
            $id,
        ]);
    }

    public function updateStatus(int $id, string $status): bool
    {
        $valid = ['pending', 'in_progress', 'completed'];
        if (!in_array($status, $valid, true)) return false;
        $stmt = $this->conn->prepare('UPDATE tasks SET status = ? WHERE id = ?');
        return $stmt->execute([$status, $id]);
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
            'SELECT status, COUNT(*) as total FROM tasks WHERE user_id = ? AND parent_id IS NULL GROUP BY status'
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

    public function groupedByStatus(int $userId): array
    {
        $stmt = $this->conn->prepare(
            'SELECT * FROM tasks
             WHERE user_id = ? AND parent_id IS NULL
             ORDER BY FIELD(priority, "high", "medium", "low"), created_at DESC'
        );
        $stmt->execute([$userId]);
        $groups = ['pending' => [], 'in_progress' => [], 'completed' => []];
        foreach ($stmt->fetchAll() as $row) {
            $groups[$row['status']][] = $row;
        }
        return $groups;
    }

    public function byMonth(int $userId, int $year, int $month): array
    {
        $stmt = $this->conn->prepare(
            'SELECT * FROM tasks
             WHERE user_id = ?
             AND due_date IS NOT NULL
             AND YEAR(due_date) = ? AND MONTH(due_date) = ?'
        );
        $stmt->execute([$userId, $year, $month]);
        return $stmt->fetchAll();
    }
}
