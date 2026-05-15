<?php

require_once __DIR__ . '/../models/Task.php';
require_once __DIR__ . '/../../config/database.php';

class TaskController
{
    private $taskModel;

    public function __construct()
    {
        global $conn;
        $this->authCheck();
        $this->taskModel = new Task($conn);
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
        $tasks = $this->taskModel->allByUser($_SESSION['user_id']);
        $message = $_SESSION['message'] ?? null;
        unset($_SESSION['message']);
        require_once __DIR__ . '/../views/tasks/index.php';
    }

    public function create(): void
    {
        require_once __DIR__ . '/../views/tasks/create.php';
    }

    public function store(array $data): void
    {
        $this->taskModel->create($data, $_SESSION['user_id']);
        $_SESSION['message'] = 'Tarea creada.';
        header('Location: /tasks');
        exit;
    }

    public function edit(int $id): void
    {
        $task = $this->taskModel->findById($id);
        require_once __DIR__ . '/../views/tasks/edit.php';
    }

    public function update(int $id, array $data): void
    {
        $this->taskModel->update($id, $data);
        $_SESSION['message'] = 'Tarea actualizada.';
        header('Location: /tasks');
        exit;
    }

    public function delete(int $id): void
    {
        $this->taskModel->delete($id);
        $_SESSION['message'] = 'Tarea eliminada.';
        header('Location: /tasks');
        exit;
    }

    public function toggleStatus(int $id): void
    {
        $this->taskModel->toggleStatus($id);
        header('Location: /tasks');
        exit;
    }
}
