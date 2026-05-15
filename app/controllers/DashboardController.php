<?php

require_once __DIR__ . '/../models/Task.php';
require_once __DIR__ . '/../models/Note.php';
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
        $taskModel = new Task($conn);
        $noteModel = new Note($conn);
        $userId = $_SESSION['user_id'];

        $taskCounts   = $taskModel->countByStatus($userId);
        $noteCount    = $noteModel->countByUser($userId);
        $recentTasks  = $taskModel->allByUser($userId);
        $recentTasks  = array_slice($recentTasks, 0, 5);
        $reminders    = $taskModel->upcomingReminders($userId);

        require_once __DIR__ . '/../views/dashboard.php';
    }
}
