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

        // Inserta con posición preferida (1,1). relayout() lo moverá al primer hueco libre.
        $ins = $this->conn->prepare(
            'INSERT INTO user_widgets (user_id, widget_key, position, size, visible, grid_col, grid_row)
             VALUES (?, ?, ?, ?, 1, 1, 1)'
        );
        return $ins->execute([$userId, $key, $nextPos, $meta['default_size']]);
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

    /**
     * Reorganiza todos los widgets visibles del usuario evitando solapamientos.
     * Tipo tetris: cada widget intenta su posición preferida, si está ocupada
     * busca la siguiente celda libre escaneando a la derecha y luego hacia abajo.
     *
     * @param ?string $priorityKey Si se pasa, ese widget se coloca primero
     *                             (preserva su posición tras un drag/resize).
     * @return array{string, array{col:int,row:int}} mapa key => {col,row}
     */
    public function relayout(int $userId, ?string $priorityKey = null): array
    {
        $stmt = $this->conn->prepare(
            'SELECT widget_key, size, grid_col, grid_row, position
             FROM user_widgets WHERE user_id = ? AND visible = 1'
        );
        $stmt->execute([$userId]);
        $widgets = $stmt->fetchAll();
        if (empty($widgets)) return [];

        // Orden: prioridad primero, luego por (row, col, position)
        usort($widgets, function ($a, $b) use ($priorityKey) {
            if ($priorityKey) {
                if ($a['widget_key'] === $priorityKey) return -1;
                if ($b['widget_key'] === $priorityKey) return 1;
            }
            $cmp = ((int)$a['grid_row']) - ((int)$b['grid_row']);
            if ($cmp !== 0) return $cmp;
            $cmp = ((int)$a['grid_col']) - ((int)$b['grid_col']);
            if ($cmp !== 0) return $cmp;
            return ((int)$a['position']) - ((int)$b['position']);
        });

        $occupied = [];
        $final    = [];

        foreach ($widgets as $w) {
            [$cs, $rs] = self::sizeToSpan($w['size']);
            $prefCol = max(1, (int)($w['grid_col'] ?: 1));
            $prefRow = max(1, (int)($w['grid_row'] ?: 1));
            // Clamp horizontal al grid de 4 columnas
            if ($prefCol + $cs - 1 > 4) $prefCol = max(1, 5 - $cs);

            [$col, $row] = $this->findFreeCell($occupied, $prefCol, $prefRow, $cs, $rs);
            for ($cc = 0; $cc < $cs; $cc++) {
                for ($rr = 0; $rr < $rs; $rr++) {
                    $occupied[($col + $cc) . '-' . ($row + $rr)] = $w['widget_key'];
                }
            }
            $final[$w['widget_key']] = ['col' => $col, 'row' => $row];
        }

        // Persistir solo los cambios reales
        $update = $this->conn->prepare(
            'UPDATE user_widgets SET grid_col = ?, grid_row = ?
             WHERE user_id = ? AND widget_key = ?'
        );
        foreach ($widgets as $w) {
            $pos = $final[$w['widget_key']];
            if ((int)$w['grid_col'] !== $pos['col'] || (int)$w['grid_row'] !== $pos['row']) {
                $update->execute([$pos['col'], $pos['row'], $userId, $w['widget_key']]);
            }
        }

        return $final;
    }

    private function findFreeCell(array $occupied, int $prefCol, int $prefRow, int $cs, int $rs): array
    {
        for ($r = $prefRow; $r < 500; $r++) {
            // En la fila preferida, comienza por la columna preferida
            $startCol = ($r === $prefRow) ? $prefCol : 1;
            for ($c = $startCol; $c <= 5 - $cs; $c++) {
                if ($this->cellsFree($occupied, $c, $r, $cs, $rs)) return [$c, $r];
            }
            // En la fila preferida intenta también columnas anteriores
            if ($r === $prefRow && $prefCol > 1) {
                for ($c = 1; $c < $prefCol; $c++) {
                    if ($this->cellsFree($occupied, $c, $r, $cs, $rs)) return [$c, $r];
                }
            }
        }
        return [1, 1]; // fallback
    }

    private function cellsFree(array $occupied, int $col, int $row, int $cs, int $rs): bool
    {
        for ($cc = 0; $cc < $cs; $cc++) {
            for ($rr = 0; $rr < $rs; $rr++) {
                if (isset($occupied[($col + $cc) . '-' . ($row + $rr)])) return false;
            }
        }
        return true;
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
