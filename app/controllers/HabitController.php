<?php

require_once __DIR__ . '/../models/Habit.php';
require_once __DIR__ . '/../../config/database.php';

class HabitController
{
    private $habitModel;

    public function __construct()
    {
        global $conn;
        if (!isset($_SESSION['user_id'])) {
            header('Location: /login');
            exit;
        }
        $this->habitModel = new Habit($conn);
    }

    public function index(): void
    {
        $habits = $this->habitModel->allByUser($_SESSION['user_id']);

        // Para cada hábito: streak, logs últimos 12 semanas (heatmap)
        $heatmapStart = (new DateTime('-83 days'))->format('Y-m-d'); // 84 días = 12 semanas
        foreach ($habits as &$h) {
            $h['streak']         = $this->habitModel->currentStreak($h['id']);
            $h['week_count']     = $this->habitModel->completionThisWeek($h['id']);
            $h['logged_today']   = $this->habitModel->loggedToday($h['id']);
            $h['logs']           = $this->habitModel->logsByHabit($h['id'], $heatmapStart);
        }
        unset($h);

        require_once __DIR__ . '/../views/habits/index.php';
    }

    public function create(): void
    {
        require_once __DIR__ . '/../views/habits/create.php';
    }

    public function store(array $data): void
    {
        if (empty($data['name'])) {
            header('Location: /habits/create');
            exit;
        }
        $this->habitModel->create($data, $_SESSION['user_id']);
        $_SESSION['message'] = 'Hábito creado.';
        header('Location: /habits');
        exit;
    }

    public function toggle(int $id): void
    {
        $habit = $this->habitModel->findById($id);
        if (!$habit || $habit['user_id'] != $_SESSION['user_id']) {
            header('Location: /habits'); exit;
        }
        $date = $_POST['date'] ?? date('Y-m-d');
        $this->habitModel->toggleLog($id, $date);

        // AJAX response
        if (($_SERVER['HTTP_X_REQUESTED_WITH'] ?? '') === 'fetch') {
            header('Content-Type: application/json');
            echo json_encode([
                'ok'         => true,
                'streak'     => $this->habitModel->currentStreak($id),
                'week_count' => $this->habitModel->completionThisWeek($id),
            ]);
            exit;
        }
        header('Location: /habits');
        exit;
    }

    public function delete(int $id): void
    {
        $this->habitModel->delete($id);
        $_SESSION['message'] = 'Hábito eliminado.';
        header('Location: /habits');
        exit;
    }
}
