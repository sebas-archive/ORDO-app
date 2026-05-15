<?php

require_once __DIR__ . '/../models/Project.php';
require_once __DIR__ . '/../models/Task.php';
require_once __DIR__ . '/../../config/database.php';

class ProjectController
{
    private $projectModel;

    public function __construct()
    {
        global $conn;
        if (!isset($_SESSION['user_id'])) {
            header('Location: /login');
            exit;
        }
        $this->projectModel = new Project($conn);
    }

    public function index(): void
    {
        $projects = $this->projectModel->allByUser($_SESSION['user_id']);
        require_once __DIR__ . '/../views/projects/index.php';
    }

    public function show(int $id): void
    {
        $project = $this->projectModel->findById($id);
        if (!$project || $project['user_id'] != $_SESSION['user_id']) {
            header('Location: /projects'); exit;
        }
        $tasks    = $this->projectModel->tasks($id);
        $progress = $this->projectModel->progress($id);
        require_once __DIR__ . '/../views/projects/show.php';
    }

    public function create(): void
    {
        require_once __DIR__ . '/../views/projects/create.php';
    }

    public function store(array $data): void
    {
        $id = $this->projectModel->create($data, $_SESSION['user_id']);
        $_SESSION['message'] = 'Proyecto creado.';
        header('Location: /projects/show?id=' . $id);
        exit;
    }

    public function edit(int $id): void
    {
        $project = $this->projectModel->findById($id);
        require_once __DIR__ . '/../views/projects/edit.php';
    }

    public function update(int $id, array $data): void
    {
        $this->projectModel->update($id, $data);
        $_SESSION['message'] = 'Proyecto actualizado.';
        header('Location: /projects/show?id=' . $id);
        exit;
    }

    public function delete(int $id): void
    {
        $this->projectModel->delete($id);
        $_SESSION['message'] = 'Proyecto eliminado.';
        header('Location: /projects');
        exit;
    }
}
