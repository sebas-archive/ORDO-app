<?php

require_once __DIR__ . '/../models/Task.php';
require_once __DIR__ . '/../models/Note.php';
require_once __DIR__ . '/../models/Reminder.php';
require_once __DIR__ . '/../models/Project.php';
require_once __DIR__ . '/../models/Habit.php';
require_once __DIR__ . '/../models/Goal.php';
require_once __DIR__ . '/../models/Finance.php';
require_once __DIR__ . '/../models/Activity.php';
require_once __DIR__ . '/../../config/database.php';

class DashboardController
{
    public function __construct()
    {
        if (!isset($_SESSION['user_id'])) {
            header('Location: /login');
            exit;
        }
    }

    public function index(): void
    {
        global $conn;
        $userId = $_SESSION['user_id'];

        $taskModel     = new Task($conn);
        $noteModel     = new Note($conn);
        $reminderModel = new Reminder($conn);
        $projectModel  = new Project($conn);
        $habitModel    = new Habit($conn);
        $financeModel  = new Finance($conn);
        $activity      = new Activity($conn);

        $taskCounts     = $taskModel->countByStatus($userId);
        $noteCount      = $noteModel->countByUser($userId);
        $projectCount   = $projectModel->countActive($userId);
        $recentTasks    = array_slice($taskModel->allByUser($userId), 0, 5);
        $reminders      = $reminderModel->upcoming($userId, 4);
        $activities     = $activity->recent($userId, 6);

        // Hábitos del día
        $habits = $habitModel->allByUser($userId);
        foreach ($habits as &$h) {
            $h['logged_today'] = $habitModel->loggedToday($h['id']);
            $h['streak']       = $habitModel->currentStreak($h['id']);
        }
        unset($h);

        // Resumen financiero del mes
        $finance = $financeModel->monthSummary($userId, date('Y-m'));

        require_once __DIR__ . '/../views/dashboard.php';
    }
}
