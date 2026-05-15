<?php

require_once __DIR__ . '/../models/Task.php';
require_once __DIR__ . '/../models/Note.php';
require_once __DIR__ . '/../models/Reminder.php';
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
        $taskModel     = new Task($conn);
        $noteModel     = new Note($conn);
        $reminderModel = new Reminder($conn);
        $activity      = new Activity($conn);
        $userId        = $_SESSION['user_id'];

        $taskCounts   = $taskModel->countByStatus($userId);
        $noteCount    = $noteModel->countByUser($userId);
        $recentTasks  = array_slice($taskModel->allByUser($userId), 0, 5);
        $reminders    = $reminderModel->upcoming($userId, 5);
        $activities   = $activity->recent($userId, 8);

        require_once __DIR__ . '/../views/dashboard.php';
    }
}
