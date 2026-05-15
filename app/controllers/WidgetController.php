<?php

require_once __DIR__ . '/../models/UserWidget.php';
require_once __DIR__ . '/../models/WidgetRegistry.php';
require_once __DIR__ . '/../../config/database.php';

class WidgetController
{
    private $model;

    public function __construct()
    {
        global $conn;
        if (!isset($_SESSION['user_id'])) {
            http_response_code(401);
            echo json_encode(['error' => 'unauthorized']);
            exit;
        }
        $this->model = new UserWidget($conn);
        header('Content-Type: application/json');
    }

    public function reorder(): void
    {
        $payload = json_decode(file_get_contents('php://input'), true) ?? [];
        $keys = $payload['keys'] ?? [];
        if (!is_array($keys) || empty($keys)) {
            http_response_code(400);
            echo json_encode(['error' => 'bad request']);
            return;
        }
        $this->model->reorder($_SESSION['user_id'], $keys);
        echo json_encode(['ok' => true]);
    }

    public function resize(): void
    {
        $payload = json_decode(file_get_contents('php://input'), true) ?? [];
        $key  = $payload['key']  ?? '';
        $ok   = $this->model->resize($_SESSION['user_id'], $key, $payload['size'] ?? '');
        $layout = $this->model->relayout($_SESSION['user_id'], $key);
        echo json_encode(['ok' => $ok, 'layout' => $layout]);
    }

    public function setPosition(): void
    {
        $payload = json_decode(file_get_contents('php://input'), true) ?? [];
        $key = $payload['key'] ?? '';
        $ok = $this->model->setPosition(
            $_SESSION['user_id'],
            $key,
            (int)($payload['col'] ?? 1),
            (int)($payload['row'] ?? 1)
        );
        $layout = $this->model->relayout($_SESSION['user_id'], $key);
        echo json_encode(['ok' => $ok, 'layout' => $layout]);
    }

    public function swap(): void
    {
        $payload = json_decode(file_get_contents('php://input'), true) ?? [];
        $a = $payload['a'] ?? '';
        $b = $payload['b'] ?? '';
        $ok = $this->model->swapPositions($_SESSION['user_id'], $a, $b);
        // Prioriza el widget arrastrado (a) para que conserve la posición destino
        $layout = $this->model->relayout($_SESSION['user_id'], $a);
        echo json_encode(['ok' => $ok, 'layout' => $layout]);
    }

    public function remove(): void
    {
        $payload = json_decode(file_get_contents('php://input'), true) ?? [];
        $ok = $this->model->remove($_SESSION['user_id'], $payload['key'] ?? '');
        // Tras quitar un widget, recompacta para evitar huecos / inconsistencias
        $layout = $this->model->relayout($_SESSION['user_id']);
        echo json_encode(['ok' => $ok, 'layout' => $layout]);
    }

    public function add(): void
    {
        $payload = json_decode(file_get_contents('php://input'), true) ?? [];
        $key = $payload['key'] ?? '';
        $ok = $this->model->add($_SESSION['user_id'], $key);
        $layout = $this->model->relayout($_SESSION['user_id'], $key);
        echo json_encode(['ok' => $ok, 'layout' => $layout]);
    }

    public function setConfig(): void
    {
        $payload = json_decode(file_get_contents('php://input'), true) ?? [];
        $key    = $payload['key']    ?? '';
        $config = $payload['config'] ?? [];
        $ok = $this->model->setConfig($_SESSION['user_id'], $key, $config);
        echo json_encode(['ok' => $ok]);
    }

    public function available(): void
    {
        // Devuelve la lista completa de widgets disponibles + los que están ocultos
        $current = $this->model->getAll($_SESSION['user_id'], false);
        $visibleByKey = [];
        foreach ($current as $w) $visibleByKey[$w['widget_key']] = (int)$w['visible'];

        $list = [];
        foreach (WidgetRegistry::all() as $key => $meta) {
            $list[] = [
                'key'         => $key,
                'title'       => $meta['title'],
                'icon'        => $meta['icon'],
                'description' => $meta['description'],
                'visible'     => $visibleByKey[$key] ?? 0,
            ];
        }
        echo json_encode(['widgets' => $list]);
    }
}
