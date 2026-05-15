<?php

require_once __DIR__ . '/../models/Task.php';
require_once __DIR__ . '/../models/Note.php';
require_once __DIR__ . '/../models/Reminder.php';
require_once __DIR__ . '/../models/Project.php';
require_once __DIR__ . '/../models/Habit.php';
require_once __DIR__ . '/../models/Goal.php';
require_once __DIR__ . '/../models/Finance.php';
require_once __DIR__ . '/../models/Activity.php';
require_once __DIR__ . '/../models/UserWidget.php';
require_once __DIR__ . '/../models/WidgetRegistry.php';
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

        $widgetModel = new UserWidget($conn);
        // Red de seguridad: corrige cualquier solapamiento heredado antes de renderizar
        $widgetModel->relayout($userId);
        $widgets     = $widgetModel->getAll($userId, true);
        $registry    = WidgetRegistry::all();

        // Prepara data por widget activo
        $widgetsData = [];
        foreach ($widgets as $w) {
            $key = $w['widget_key'];
            $widgetsData[$key] = $this->loadDataFor($key, $userId, $conn);
        }

        require_once __DIR__ . '/../views/dashboard.php';
    }

    private function loadDataFor(string $key, int $userId, $conn): array
    {
        switch ($key) {
            case 'summary': {
                $taskModel = new Task($conn);
                $noteModel = new Note($conn);
                $projModel = new Project($conn);
                $habitModel = new Habit($conn);
                $habits = $habitModel->allByUser($userId);
                $doneToday = 0;
                foreach ($habits as $h) {
                    if ($habitModel->loggedToday($h['id'])) $doneToday++;
                }
                return [
                    'task_counts'        => $taskModel->countByStatus($userId),
                    'note_count'         => $noteModel->countByUser($userId),
                    'project_count'      => $projModel->countActive($userId),
                    'habits_today_done'  => [$doneToday, count($habits)],
                ];
            }

            case 'priority_tasks': {
                $taskModel = new Task($conn);
                $all = $taskModel->allByUser($userId);
                // filtra alta prioridad o vencidas
                $priority = array_filter($all, fn($t) =>
                    $t['status'] !== 'completed' &&
                    ($t['priority'] === 'high' ||
                     ($t['due_date'] && strtotime($t['due_date']) <= strtotime('+2 days')))
                );
                return ['priority_tasks' => array_slice(array_values($priority), 0, 6)];
            }

            case 'habits_today': {
                $habitModel = new Habit($conn);
                $habits = $habitModel->allByUser($userId);
                foreach ($habits as &$h) {
                    $h['logged_today'] = $habitModel->loggedToday($h['id']);
                    $h['streak']       = $habitModel->currentStreak($h['id']);
                }
                return ['habits' => array_slice($habits, 0, 6)];
            }

            case 'goals_progress': {
                $goalModel = new Goal($conn);
                $all = $goalModel->allByUser($userId);
                $active = array_filter($all, fn($g) => $g['status'] === 'active');
                return ['goals' => array_slice(array_values($active), 0, 5)];
            }

            case 'calendar': {
                $taskModel = new Task($conn);
                $year  = (int) date('Y');
                $month = (int) date('n');
                $tasks = $taskModel->byMonth($userId, $year, $month);
                $byDay = [];
                foreach ($tasks as $t) {
                    $byDay[(int) date('j', strtotime($t['due_date']))][] = $t;
                }
                return ['calendar_tasks' => $byDay];
            }

            case 'finance': {
                $financeModel = new Finance($conn);
                return ['finance' => $financeModel->monthSummary($userId, date('Y-m'))];
            }

            case 'recent_notes': {
                $noteModel = new Note($conn);
                return ['recent_notes' => array_slice($noteModel->allByUser($userId), 0, 5)];
            }

            case 'activity': {
                $activity = new Activity($conn);
                return ['activities' => $activity->recent($userId, 6)];
            }

            case 'weekly_stats': {
                // Tareas completadas por día los últimos 7 días
                $stmt = $conn->prepare(
                    'SELECT DATE(updated_at) AS d, COUNT(*) AS done
                     FROM tasks
                     WHERE user_id = ? AND status = "completed"
                       AND updated_at >= DATE_SUB(CURDATE(), INTERVAL 6 DAY)
                     GROUP BY DATE(updated_at)'
                );
                $stmt->execute([$userId]);
                $byDate = [];
                foreach ($stmt->fetchAll() as $r) $byDate[$r['d']] = (int)$r['done'];

                $labels = ['L','M','X','J','V','S','D'];
                $series = [];
                for ($i = 6; $i >= 0; $i--) {
                    $d   = date('Y-m-d', strtotime("-$i days"));
                    $dow = (int) date('N', strtotime($d)) - 1; // 0..6
                    $series[] = [
                        'label' => $labels[$dow],
                        'done'  => $byDate[$d] ?? 0,
                        'total' => $byDate[$d] ?? 0,
                    ];
                }
                return ['weekly_stats' => $series];
            }

            default:
                return [];
        }
    }
}
