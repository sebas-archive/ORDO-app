<?php

class Project
{
    private $conn;

    public function __construct($db)
    {
        $this->conn = $db;
    }

    public function allByUser(int $userId): array
    {
        $stmt = $this->conn->prepare(
            'SELECT p.*,
                    (SELECT COUNT(*) FROM tasks t WHERE t.project_id = p.id) AS task_count,
                    (SELECT COUNT(*) FROM tasks t WHERE t.project_id = p.id AND t.status = "completed") AS done_count
             FROM projects p
             WHERE p.user_id = ?
             ORDER BY
                FIELD(p.status, "active","paused","done","archived"),
                p.created_at DESC'
        );
        $stmt->execute([$userId]);
        return $stmt->fetchAll();
    }

    public function findById(int $id): array|false
    {
        $stmt = $this->conn->prepare('SELECT * FROM projects WHERE id = ?');
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function create(array $data, int $userId): int
    {
        $stmt = $this->conn->prepare(
            'INSERT INTO projects (user_id, name, emoji, description, color, status, deadline)
             VALUES (?, ?, ?, ?, ?, ?, ?)'
        );
        $stmt->execute([
            $userId,
            htmlspecialchars($data['name']),
            $data['emoji'] ?? '📁',
            htmlspecialchars($data['description'] ?? ''),
            $data['color']   ?? '#3b82f6',
            $data['status']  ?? 'active',
            $data['deadline'] ?: null,
        ]);
        return (int) $this->conn->lastInsertId();
    }

    public function update(int $id, array $data): bool
    {
        $stmt = $this->conn->prepare(
            'UPDATE projects SET name = ?, emoji = ?, description = ?, color = ?, status = ?, deadline = ?
             WHERE id = ?'
        );
        return $stmt->execute([
            htmlspecialchars($data['name']),
            $data['emoji'] ?? '📁',
            htmlspecialchars($data['description'] ?? ''),
            $data['color']   ?? '#3b82f6',
            $data['status']  ?? 'active',
            $data['deadline'] ?: null,
            $id,
        ]);
    }

    public function delete(int $id): bool
    {
        $stmt = $this->conn->prepare('DELETE FROM projects WHERE id = ?');
        return $stmt->execute([$id]);
    }

    public function tasks(int $projectId): array
    {
        $stmt = $this->conn->prepare(
            'SELECT * FROM tasks WHERE project_id = ? AND parent_id IS NULL ORDER BY
             FIELD(status, "in_progress","pending","completed"),
             FIELD(priority, "high","medium","low"),
             created_at DESC'
        );
        $stmt->execute([$projectId]);
        return $stmt->fetchAll();
    }

    public function progress(int $projectId): int
    {
        $stmt = $this->conn->prepare(
            'SELECT COUNT(*) AS total,
                    SUM(CASE WHEN status="completed" THEN 1 ELSE 0 END) AS done
             FROM tasks WHERE project_id = ?'
        );
        $stmt->execute([$projectId]);
        $r = $stmt->fetch();
        $total = (int)$r['total'];
        if ($total === 0) return 0;
        return (int) round(((int)$r['done'] / $total) * 100);
    }

    public function countActive(int $userId): int
    {
        $stmt = $this->conn->prepare(
            'SELECT COUNT(*) FROM projects WHERE user_id = ? AND status = "active"'
        );
        $stmt->execute([$userId]);
        return (int) $stmt->fetchColumn();
    }
}
