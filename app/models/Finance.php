<?php

class Finance
{
    private $conn;

    public function __construct($db)
    {
        $this->conn = $db;
    }

    // ─── Categorías ────────────────────────────
    public function categories(int $userId): array
    {
        $stmt = $this->conn->prepare(
            'SELECT * FROM finance_categories WHERE user_id = ? ORDER BY type, name'
        );
        $stmt->execute([$userId]);
        return $stmt->fetchAll();
    }

    public function createCategory(array $data, int $userId): int
    {
        $stmt = $this->conn->prepare(
            'INSERT INTO finance_categories (user_id, name, color, emoji, type) VALUES (?, ?, ?, ?, ?)'
        );
        $stmt->execute([
            $userId,
            htmlspecialchars($data['name']),
            $data['color'] ?? '#3b82f6',
            $data['emoji'] ?? '💰',
            $data['type'] ?? 'expense',
        ]);
        return (int) $this->conn->lastInsertId();
    }

    // ─── Entries ───────────────────────────────
    public function entries(int $userId, ?string $month = null): array
    {
        $sql = 'SELECT e.*, c.name AS category_name, c.color AS category_color, c.emoji AS category_emoji
                FROM finance_entries e
                LEFT JOIN finance_categories c ON c.id = e.category_id
                WHERE e.user_id = ?';
        $params = [$userId];
        if ($month) {
            $sql .= ' AND DATE_FORMAT(e.entry_date, "%Y-%m") = ?';
            $params[] = $month;
        }
        $sql .= ' ORDER BY e.entry_date DESC, e.id DESC';
        $stmt = $this->conn->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public function createEntry(array $data, int $userId): int
    {
        $stmt = $this->conn->prepare(
            'INSERT INTO finance_entries (user_id, category_id, type, amount, description, entry_date)
             VALUES (?, ?, ?, ?, ?, ?)'
        );
        $stmt->execute([
            $userId,
            !empty($data['category_id']) ? (int)$data['category_id'] : null,
            $data['type'],
            (float)$data['amount'],
            htmlspecialchars($data['description'] ?? ''),
            $data['entry_date'] ?: date('Y-m-d'),
        ]);
        return (int) $this->conn->lastInsertId();
    }

    public function deleteEntry(int $id, int $userId): bool
    {
        $stmt = $this->conn->prepare(
            'DELETE FROM finance_entries WHERE id = ? AND user_id = ?'
        );
        return $stmt->execute([$id, $userId]);
    }

    // ─── Stats ─────────────────────────────────
    public function monthSummary(int $userId, string $month): array
    {
        $stmt = $this->conn->prepare(
            'SELECT type, SUM(amount) AS total
             FROM finance_entries
             WHERE user_id = ? AND DATE_FORMAT(entry_date, "%Y-%m") = ?
             GROUP BY type'
        );
        $stmt->execute([$userId, $month]);
        $result = ['income' => 0.0, 'expense' => 0.0];
        foreach ($stmt->fetchAll() as $r) {
            $result[$r['type']] = (float)$r['total'];
        }
        $result['balance'] = $result['income'] - $result['expense'];
        return $result;
    }

    /** Agrupado por categoría para el mes */
    public function byCategory(int $userId, string $month, string $type = 'expense'): array
    {
        $stmt = $this->conn->prepare(
            'SELECT c.id, c.name, c.color, c.emoji, SUM(e.amount) AS total
             FROM finance_entries e
             LEFT JOIN finance_categories c ON c.id = e.category_id
             WHERE e.user_id = ? AND DATE_FORMAT(e.entry_date, "%Y-%m") = ? AND e.type = ?
             GROUP BY c.id
             ORDER BY total DESC'
        );
        $stmt->execute([$userId, $month, $type]);
        return $stmt->fetchAll();
    }

    /** Serie mensual de los últimos 6 meses */
    public function last6Months(int $userId): array
    {
        $stmt = $this->conn->prepare(
            'SELECT DATE_FORMAT(entry_date, "%Y-%m") AS m,
                    type,
                    SUM(amount) AS total
             FROM finance_entries
             WHERE user_id = ?
               AND entry_date >= DATE_SUB(CURDATE(), INTERVAL 6 MONTH)
             GROUP BY m, type
             ORDER BY m ASC'
        );
        $stmt->execute([$userId]);

        // Inicializa 6 meses con ceros
        $months = [];
        for ($i = 5; $i >= 0; $i--) {
            $months[date('Y-m', strtotime("-$i month"))] = ['income' => 0.0, 'expense' => 0.0];
        }
        foreach ($stmt->fetchAll() as $r) {
            if (isset($months[$r['m']])) {
                $months[$r['m']][$r['type']] = (float)$r['total'];
            }
        }
        return $months;
    }
}
