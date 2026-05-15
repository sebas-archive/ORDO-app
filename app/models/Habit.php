<?php

class Habit
{
    private $conn;

    public function __construct($db)
    {
        $this->conn = $db;
    }

    public function allByUser(int $userId): array
    {
        $stmt = $this->conn->prepare(
            'SELECT h.*,
                    (SELECT COUNT(*) FROM habit_logs WHERE habit_id = h.id) AS total_logs
             FROM habits h
             WHERE h.user_id = ?
             ORDER BY h.created_at ASC'
        );
        $stmt->execute([$userId]);
        return $stmt->fetchAll();
    }

    public function findById(int $id): array|false
    {
        $stmt = $this->conn->prepare('SELECT * FROM habits WHERE id = ?');
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function create(array $data, int $userId): int
    {
        $stmt = $this->conn->prepare(
            'INSERT INTO habits (user_id, name, emoji, color, frequency, target_per_week)
             VALUES (?, ?, ?, ?, ?, ?)'
        );
        $stmt->execute([
            $userId,
            htmlspecialchars($data['name']),
            $data['emoji'] ?? '✅',
            $data['color'] ?? '#10b981',
            $data['frequency'] ?? 'daily',
            (int)($data['target_per_week'] ?? 7),
        ]);
        return (int) $this->conn->lastInsertId();
    }

    public function delete(int $id): bool
    {
        $stmt = $this->conn->prepare('DELETE FROM habits WHERE id = ?');
        return $stmt->execute([$id]);
    }

    /** Toggle log for a date (insert or delete) */
    public function toggleLog(int $habitId, string $date): bool
    {
        $check = $this->conn->prepare(
            'SELECT id FROM habit_logs WHERE habit_id = ? AND log_date = ?'
        );
        $check->execute([$habitId, $date]);
        $row = $check->fetch();

        if ($row) {
            $del = $this->conn->prepare('DELETE FROM habit_logs WHERE id = ?');
            return $del->execute([$row['id']]);
        }

        $ins = $this->conn->prepare(
            'INSERT INTO habit_logs (habit_id, log_date) VALUES (?, ?)'
        );
        return $ins->execute([$habitId, $date]);
    }

    /** Devuelve array de fechas (YYYY-MM-DD) marcadas */
    public function logsByHabit(int $habitId, ?string $from = null): array
    {
        $sql = 'SELECT log_date FROM habit_logs WHERE habit_id = ?';
        $params = [$habitId];
        if ($from) {
            $sql .= ' AND log_date >= ?';
            $params[] = $from;
        }
        $sql .= ' ORDER BY log_date ASC';
        $stmt = $this->conn->prepare($sql);
        $stmt->execute($params);
        return array_column($stmt->fetchAll(), 'log_date');
    }

    /** Streak actual: días consecutivos hasta hoy */
    public function currentStreak(int $habitId): int
    {
        $logs = $this->logsByHabit($habitId);
        if (empty($logs)) return 0;

        $set = array_flip($logs);
        $streak = 0;
        $cursor = new DateTime('today');

        // Si hoy no está marcado, retrocede un día para empezar
        if (!isset($set[$cursor->format('Y-m-d')])) {
            $cursor->modify('-1 day');
        }

        while (isset($set[$cursor->format('Y-m-d')])) {
            $streak++;
            $cursor->modify('-1 day');
        }
        return $streak;
    }

    public function completionThisWeek(int $habitId): int
    {
        $monday = (new DateTime('monday this week'))->format('Y-m-d');
        $stmt = $this->conn->prepare(
            'SELECT COUNT(*) FROM habit_logs WHERE habit_id = ? AND log_date >= ?'
        );
        $stmt->execute([$habitId, $monday]);
        return (int) $stmt->fetchColumn();
    }

    public function loggedToday(int $habitId): bool
    {
        $stmt = $this->conn->prepare(
            'SELECT 1 FROM habit_logs WHERE habit_id = ? AND log_date = CURDATE() LIMIT 1'
        );
        $stmt->execute([$habitId]);
        return (bool) $stmt->fetchColumn();
    }
}
