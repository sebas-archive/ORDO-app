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
        foreach ($defaults as $key) {
            $size = $meta[$key]['default_size'] ?? 'medium';
            $this->conn->prepare(
                'INSERT IGNORE INTO user_widgets (user_id, widget_key, position, size, visible)
                 VALUES (?, ?, ?, ?, 1)'
            )->execute([$userId, $key, $pos++, $size]);
        }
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
        // ¿Ya existe pero oculto? hacerlo visible
        $existing = $this->conn->prepare(
            'SELECT id FROM user_widgets WHERE user_id = ? AND widget_key = ?'
        );
        $existing->execute([$userId, $key]);
        if ($existing->fetch()) {
            return $this->setVisible($userId, $key, true);
        }

        // Calcula posición al final
        $pos = (int) $this->conn->prepare(
            'SELECT COALESCE(MAX(position), 0) + 1 FROM user_widgets WHERE user_id = ?'
        );
        $stmt = $this->conn->prepare(
            'SELECT COALESCE(MAX(position), 0) + 1 FROM user_widgets WHERE user_id = ?'
        );
        $stmt->execute([$userId]);
        $nextPos = (int) $stmt->fetchColumn();

        $ins = $this->conn->prepare(
            'INSERT INTO user_widgets (user_id, widget_key, position, size, visible)
             VALUES (?, ?, ?, ?, 1)'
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
