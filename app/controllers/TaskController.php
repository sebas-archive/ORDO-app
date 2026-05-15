<?php

require_once __DIR__ . '/../models/Task.php';
require_once __DIR__ . '/../models/Label.php';
require_once __DIR__ . '/../models/Comment.php';
require_once __DIR__ . '/../models/Activity.php';
require_once __DIR__ . '/../../config/database.php';

class TaskController
{
    private $taskModel;
    private $labelModel;
    private $commentModel;
    private $activity;

    public function __construct()
    {
        global $conn;
        $this->authCheck();
        $this->taskModel    = new Task($conn);
        $this->labelModel   = new Label($conn);
        $this->commentModel = new Comment($conn);
        $this->activity     = new Activity($conn);
    }

    private function authCheck(): void
    {
        if (!isset($_SESSION['user_id'])) {
            header('Location: /login');
            exit;
        }
    }

    public function index(): void
    {
        $tasks  = $this->taskModel->allByUser($_SESSION['user_id']);
        $labels = $this->labelModel->allByUser($_SESSION['user_id']);
        // Adjuntar labels a cada tarea
        foreach ($tasks as &$t) {
            $t['labels'] = $this->labelModel->getByTask($t['id']);
            $t['subtasks_count'] = count($this->taskModel->subtasks($t['id']));
        }
        unset($t);
        $message = $_SESSION['message'] ?? null;
        unset($_SESSION['message']);
        require_once __DIR__ . '/../views/tasks/index.php';
    }

    public function board(): void
    {
        $groups = $this->taskModel->groupedByStatus($_SESSION['user_id']);
        foreach ($groups as $status => &$list) {
            foreach ($list as &$t) {
                $t['labels'] = $this->labelModel->getByTask($t['id']);
            }
            unset($t);
        }
        unset($list);
        require_once __DIR__ . '/../views/tasks/board.php';
    }

    public function calendar(): void
    {
        $year  = (int) ($_GET['y'] ?? date('Y'));
        $month = (int) ($_GET['m'] ?? date('n'));
        $tasks = $this->taskModel->byMonth($_SESSION['user_id'], $year, $month);

        // Mapa por día
        $byDay = [];
        foreach ($tasks as $t) {
            $day = (int) date('j', strtotime($t['due_date']));
            $byDay[$day][] = $t;
        }

        require_once __DIR__ . '/../views/tasks/calendar.php';
    }

    public function create(): void
    {
        $labels = $this->labelModel->allByUser($_SESSION['user_id']);
        require_once __DIR__ . '/../views/tasks/create.php';
    }

    public function store(array $data): void
    {
        $taskId = $this->taskModel->create($data, $_SESSION['user_id']);
        if (!empty($data['labels'])) {
            $this->labelModel->attachToTask($taskId, $data['labels']);
        }
        $this->activity->log($_SESSION['user_id'], 'task', $taskId, 'created', $data['title']);
        $_SESSION['message'] = 'Tarea creada.';
        $back = !empty($data['parent_id']) ? '/tasks/edit?id=' . (int)$data['parent_id'] : '/tasks';
        header("Location: $back");
        exit;
    }

    public function edit(int $id): void
    {
        $task          = $this->taskModel->findById($id);
        $labels        = $this->labelModel->allByUser($_SESSION['user_id']);
        $taskLabels    = array_column($this->labelModel->getByTask($id), 'id');
        $subtasks      = $this->taskModel->subtasks($id);
        $comments      = $this->commentModel->byTask($id);
        require_once __DIR__ . '/../views/tasks/edit.php';
    }

    public function update(int $id, array $data): void
    {
        $this->taskModel->update($id, $data);
        $this->labelModel->attachToTask($id, $data['labels'] ?? []);
        $this->activity->log($_SESSION['user_id'], 'task', $id, 'updated', $data['title']);
        $_SESSION['message'] = 'Tarea actualizada.';
        header('Location: /tasks');
        exit;
    }

    public function delete(int $id): void
    {
        $task = $this->taskModel->findById($id);
        $this->taskModel->delete($id);
        if ($task) {
            $this->activity->log($_SESSION['user_id'], 'task', $id, 'deleted', $task['title']);
        }
        $_SESSION['message'] = 'Tarea eliminada.';
        header('Location: /tasks');
        exit;
    }

    public function toggleStatus(int $id): void
    {
        $this->taskModel->toggleStatus($id);
        $task = $this->taskModel->findById($id);
        if ($task) {
            $this->activity->log($_SESSION['user_id'], 'task', $id, 'status_changed', $task['status']);
        }
        header('Location: /tasks');
        exit;
    }

    public function addComment(int $taskId, string $body): void
    {
        $this->commentModel->create($taskId, $_SESSION['user_id'], $body);
        $this->activity->log($_SESSION['user_id'], 'task', $taskId, 'commented', mb_substr($body, 0, 60));
        header("Location: /tasks/edit?id=$taskId");
        exit;
    }

    public function deleteComment(int $taskId, int $commentId): void
    {
        $this->commentModel->delete($commentId, $_SESSION['user_id']);
        header("Location: /tasks/edit?id=$taskId");
        exit;
    }

    /**
     * Endpoint AJAX para drag-and-drop del Kanban.
     */
    public function moveStatus(): void
    {
        header('Content-Type: application/json');
        $payload = json_decode(file_get_contents('php://input'), true) ?? $_POST;
        $id     = (int) ($payload['id'] ?? 0);
        $status = $payload['status'] ?? '';

        if (!$id || !$status) {
            http_response_code(400);
            echo json_encode(['ok' => false, 'error' => 'missing params']);
            return;
        }

        $ok = $this->taskModel->updateStatus($id, $status);
        echo json_encode(['ok' => $ok]);
    }
}
