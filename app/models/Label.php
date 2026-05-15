<?php

class Label
{
    private $conn;

    public function __construct($db)
    {
        $this->conn = $db;
    }

    public function allByUser(int $userId): array
    {
        $stmt = $this->conn->prepare(
            'SELECT * FROM labels WHERE user_id = ? ORDER BY name ASC'
        );
        $stmt->execute([$userId]);
        return $stmt->fetchAll();
    }

    public function findById(int $id): array|false
    {
        $stmt = $this->conn->prepare('SELECT * FROM labels WHERE id = ?');
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function create(array $data, int $userId): int
    {
        $stmt = $this->conn->prepare(
            'INSERT INTO labels (user_id, name, color) VALUES (?, ?, ?)'
        );
        $stmt->execute([
            $userId,
            htmlspecialchars($data['name']),
            $data['color'] ?? '#3b82f6',
        ]);
        return (int) $this->conn->lastInsertId();
    }

    public function update(int $id, array $data): bool
    {
        $stmt = $this->conn->prepare(
            'UPDATE labels SET name = ?, color = ? WHERE id = ?'
        );
        return $stmt->execute([
            htmlspecialchars($data['name']),
            $data['color'] ?? '#3b82f6',
            $id,
        ]);
    }

    public function delete(int $id): bool
    {
        $stmt = $this->conn->prepare('DELETE FROM labels WHERE id = ?');
        return $stmt->execute([$id]);
    }

    public function attachToTask(int $taskId, array $labelIds): void
    {
        // Limpia primero
        $del = $this->conn->prepare('DELETE FROM task_labels WHERE task_id = ?');
        $del->execute([$taskId]);

        if (empty($labelIds)) return;

        $ins = $this->conn->prepare(
            'INSERT INTO task_labels (task_id, label_id) VALUES (?, ?)'
        );
        foreach ($labelIds as $lid) {
            $ins->execute([$taskId, (int) $lid]);
        }
    }

    public function getByTask(int $taskId): array
    {
        $stmt = $this->conn->prepare(
            'SELECT l.* FROM labels l
             INNER JOIN task_labels tl ON tl.label_id = l.id
             WHERE tl.task_id = ?
             ORDER BY l.name ASC'
        );
        $stmt->execute([$taskId]);
        return $stmt->fetchAll();
    }
}
