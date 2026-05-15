<?php

require_once __DIR__ . '/WidgetRegistry.php';

class UserWidget
{
    private $conn;

    public function __construct($db)
    {
        $this->conn = $db;
    }

    /**
     * Devuelve los widgets configurados (creando defaults si no hay nada).
     */
    public function getAll(int $userId, bool $onlyVisible = true): array
    {
        $stmt = $this->conn->prepare(
            'SELECT * FROM user_widgets WHERE user_id = ? ORDER BY position ASC, id ASC'
        );
        $stmt->execute([$userId]);
        $rows = $stmt->fetchAll();

        if (empty($rows)) {
            $this->seedDefaults($userId);
            $stmt->execute([$userId]);
            $rows = $stmt->fetchAll();
        }

        // Asegura que solo se devuelvan widgets registrados
        $rows = array_filter($rows, fn($r) => WidgetRegistry::has($r['widget_key']));
        if ($onlyVisible) {
            $rows = array_filter($rows, fn($r) => (int)$r['visible'] === 1);
        }
        return array_values($rows);
    }

    public function seedDefaults(int $userId): void
    {
        $defaults = WidgetRegistry::defaults();
        $meta     = WidgetRegistry::all();
        $pos      = 0;

        // Auto-layout en 4 columnas con tetris simple
        $occupied = [];   // mapa "col-row" => 1
        $layoutFor = function(string $size) use (&$occupied): array {
            [$cols, $rows] = self::sizeToSpan($size);
            for ($r = 1; $r < 200; $r++) {
                for ($c = 1; $c <= 5 - $cols; $c++) {
                    // ¿caben en (c..c+cols-1, r..r+rows-1)?
                    $fits = true;
                    for ($cc = 0; $cc < $cols && $fits; $cc++) {
                        for ($rr = 0; $rr < $rows && $fits; $rr++) {
                            if (isset($occupied[($c+$cc) . '-' . ($r+$rr)])) $fits = false;
                        }
                    }
                    if ($fits) {
                        for ($cc = 0; $cc < $cols; $cc++) {
                            for ($rr = 0; $rr < $rows; $rr++) {
                                $occupied[($c+$cc) . '-' . ($r+$rr)] = 1;
                            }
                        }
                        return [$c, $r];
                    }
                }
            }
            return [1, 1];
        };

        foreach ($defaults as $key) {
            $size = $meta[$key]['default_size'] ?? 'medium';
            [$col, $row] = $layoutFor($size);
            $this->conn->prepare(
                'INSERT IGNORE INTO user_widgets (user_id, widget_key, position, size, visible, grid_col, grid_row)
                 VALUES (?, ?, ?, ?, 1, ?, ?)'
            )->execute([$userId, $key, $pos++, $size, $col, $row]);
        }
    }

    public static function sizeToSpan(string $size): array
    {
        return match($size) {
            'small'  => [1, 1],
            'medium' => [2, 1],
            'large'  => [2, 2],
            'wide'   => [4, 1],
            default  => [2, 1],
        };
    }

    public function reorder(int $userId, array $keys): void
    {
        $pos = 0;
        $stmt = $this->conn->prepare(
            'UPDATE user_widgets SET position = ? WHERE user_id = ? AND widget_key = ?'
        );
        foreach ($keys as $key) {
            $stmt->execute([$pos++, $userId, $key]);
        }
    }

    public function resize(int $userId, string $key, string $size): bool
    {
        if (!in_array($size, ['small','medium','large','wide'], true)) return false;
        $stmt = $this->conn->prepare(
            'UPDATE user_widgets SET size = ? WHERE user_id = ? AND widget_key = ?'
        );
        return $stmt->execute([$size, $userId, $key]);
    }

    public function setPosition(int $userId, string $key, int $col, int $row): bool
    {
        $col = max(1, min(4, $col));
        $row = max(1, $row);
        $stmt = $this->conn->prepare(
            'UPDATE user_widgets SET grid_col = ?, grid_row = ? WHERE user_id = ? AND widget_key = ?'
        );
        return $stmt->execute([$col, $row, $userId, $key]);
    }

    public function swapPositions(int $userId, string $keyA, string $keyB): bool
    {
        $stmt = $this->conn->prepare(
            'SELECT widget_key, grid_col, grid_row FROM user_widgets WHERE user_id = ? AND widget_key IN (?, ?)'
        );
        $stmt->execute([$userId, $keyA, $keyB]);
        $rows = $stmt->fetchAll();
        if (count($rows) !== 2) return false;
        $by = [];
        foreach ($rows as $r) $by[$r['widget_key']] = $r;
        $this->setPosition($userId, $keyA, (int)$by[$keyB]['grid_col'], (int)$by[$keyB]['grid_row']);
        $this->setPosition($userId, $keyB, (int)$by[$keyA]['grid_col'], (int)$by[$keyA]['grid_row']);
        return true;
    }

    public function setVisible(int $userId, string $key, bool $visible): bool
    {
        $stmt = $this->conn->prepare(
            'UPDATE user_widgets SET visible = ? WHERE user_id = ? AND widget_key = ?'
        );
        return $stmt->execute([$visible ? 1 : 0, $userId, $key]);
    }

    public function add(int $userId, string $key): bool
    {
        if (!WidgetRegistry::has($key)) return false;
        $meta = WidgetRegistry::all()[$key];

        $existing = $this->conn->prepare(
            'SELECT id FROM user_widgets WHERE user_id = ? AND widget_key = ?'
        );
        $existing->execute([$userId, $key]);
        if ($existing->fetch()) {
            return $this->setVisible($userId, $key, true);
        }

        $stmt = $this->conn->prepare(
            'SELECT COALESCE(MAX(position), 0) + 1 FROM user_widgets WHERE user_id = ?'
        );
        $stmt->execute([$userId]);
        $nextPos = (int) $stmt->fetchColumn();

        // Calcula la siguiente fila libre
        $stmt = $this->conn->prepare(
            'SELECT COALESCE(MAX(grid_row), 0) + 1 FROM user_widgets WHERE user_id = ? AND visible = 1'
        );
        $stmt->execute([$userId]);
        $nextRow = (int) $stmt->fetchColumn();

        $ins = $this->conn->prepare(
            'INSERT INTO user_widgets (user_id, widget_key, position, size, visible, grid_col, grid_row)
             VALUES (?, ?, ?, ?, 1, 1, ?)'
        );
        return $ins->execute([$userId, $key, $nextPos, $meta['default_size'], $nextRow]);
    }

    public function remove(int $userId, string $key): bool
    {
        return $this->setVisible($userId, $key, false);
    }

    public function setConfig(int $userId, string $key, array $config): bool
    {
        $stmt = $this->conn->prepare(
            'UPDATE user_widgets SET config = ? WHERE user_id = ? AND widget_key = ?'
        );
        return $stmt->execute([json_encode($config), $userId, $key]);
    }

    public function getConfig(int $userId, string $key): array
    {
        $stmt = $this->conn->prepare(
            'SELECT config FROM user_widgets WHERE user_id = ? AND widget_key = ?'
        );
        $stmt->execute([$userId, $key]);
        $raw = $stmt->fetchColumn();
        if (!$raw) return [];
        return json_decode($raw, true) ?: [];
    }
}
