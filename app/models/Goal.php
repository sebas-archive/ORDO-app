<?php

class Goal
{
    private $conn;

    public function __construct($db)
    {
        $this->conn = $db;
    }

    public function allByUser(int $userId): array
    {
        $stmt = $this->conn->prepare(
            'SELECT * FROM goals
             WHERE user_id = ?
             ORDER BY FIELD(level, "yearly","quarterly","monthly","weekly"), created_at DESC'
        );
        $stmt->execute([$userId]);
        return $stmt->fetchAll();
    }

    public function groupedByLevel(int $userId): array
    {
        $all = $this->allByUser($userId);
        $groups = ['yearly'=>[], 'quarterly'=>[], 'monthly'=>[], 'weekly'=>[]];
        foreach ($all as $g) $groups[$g['level']][] = $g;
        return $groups;
    }

    public function findById(int $id): array|false
    {
        $stmt = $this->conn->prepare('SELECT * FROM goals WHERE id = ?');
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function create(array $data, int $userId): int
    {
        $stmt = $this->conn->prepare(
            'INSERT INTO goals (user_id, title, description, level, emoji, color, progress, deadline, linked_habit_id, linked_project_id)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)'
        );
        $stmt->execute([
            $userId,
            htmlspecialchars($data['title']),
            htmlspecialchars($data['description'] ?? ''),
            $data['level'] ?? 'monthly',
            $data['emoji'] ?? '🎯',
            $data['color'] ?? '#8b5cf6',
            max(0, min(100, (int)($data['progress'] ?? 0))),
            $data['deadline'] ?: null,
            !empty($data['linked_habit_id'])   ? (int)$data['linked_habit_id']   : null,
            !empty($data['linked_project_id']) ? (int)$data['linked_project_id'] : null,
        ]);
        return (int) $this->conn->lastInsertId();
    }

    public function update(int $id, array $data): bool
    {
        $stmt = $this->conn->prepare(
            'UPDATE goals SET title = ?, description = ?, level = ?, emoji = ?, color = ?,
                              progress = ?, status = ?, deadline = ?,
                              linked_habit_id = ?, linked_project_id = ?
             WHERE id = ?'
        );
        return $stmt->execute([
            htmlspecialchars($data['title']),
            htmlspecialchars($data['description'] ?? ''),
            $data['level'] ?? 'monthly',
            $data['emoji'] ?? '🎯',
            $data['color'] ?? '#8b5cf6',
            max(0, min(100, (int)($data['progress'] ?? 0))),
            $data['status'] ?? 'active',
            $data['deadline'] ?: null,
            !empty($data['linked_habit_id'])   ? (int)$data['linked_habit_id']   : null,
            !empty($data['linked_project_id']) ? (int)$data['linked_project_id'] : null,
            $id,
        ]);
    }

    public function delete(int $id): bool
    {
        $stmt = $this->conn->prepare('DELETE FROM goals WHERE id = ?');
        return $stmt->execute([$id]);
    }

    public function updateProgress(int $id, int $progress): bool
    {
        $progress = max(0, min(100, $progress));
        $stmt = $this->conn->prepare('UPDATE goals SET progress = ? WHERE id = ?');
        return $stmt->execute([$progress, $id]);
    }
}
