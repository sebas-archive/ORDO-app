<?php

require_once __DIR__ . '/../models/Goal.php';
require_once __DIR__ . '/../models/Habit.php';
require_once __DIR__ . '/../models/Project.php';
require_once __DIR__ . '/../../config/database.php';

class GoalController
{
    private $goalModel;
    private $habitModel;
    private $projectModel;

    public function __construct()
    {
        global $conn;
        if (!isset($_SESSION['user_id'])) {
            header('Location: /login');
            exit;
        }
        $this->goalModel    = new Goal($conn);
        $this->habitModel   = new Habit($conn);
        $this->projectModel = new Project($conn);
    }

    public function index(): void
    {
        $groups = $this->goalModel->groupedByLevel($_SESSION['user_id']);
        require_once __DIR__ . '/../views/goals/index.php';
    }

    public function create(): void
    {
        $habits   = $this->habitModel->allByUser($_SESSION['user_id']);
        $projects = $this->projectModel->allByUser($_SESSION['user_id']);
        $goal     = ['title'=>'','description'=>'','level'=>'monthly','emoji'=>'🎯','color'=>'#8b5cf6','progress'=>0,'deadline'=>'','linked_habit_id'=>null,'linked_project_id'=>null,'status'=>'active'];
        $action   = '/goals/create';
        $title    = 'Nueva meta';
        require_once __DIR__ . '/../views/goals/_form.php';
    }

    public function store(array $data): void
    {
        $this->goalModel->create($data, $_SESSION['user_id']);
        $_SESSION['message'] = 'Meta creada.';
        header('Location: /goals');
        exit;
    }

    public function edit(int $id): void
    {
        $goal     = $this->goalModel->findById($id);
        $habits   = $this->habitModel->allByUser($_SESSION['user_id']);
        $projects = $this->projectModel->allByUser($_SESSION['user_id']);
        $action   = '/goals/edit?id=' . $id;
        $title    = 'Editar meta';
        require_once __DIR__ . '/../views/goals/_form.php';
    }

    public function update(int $id, array $data): void
    {
        $this->goalModel->update($id, $data);
        $_SESSION['message'] = 'Meta actualizada.';
        header('Location: /goals');
        exit;
    }

    public function delete(int $id): void
    {
        $this->goalModel->delete($id);
        $_SESSION['message'] = 'Meta eliminada.';
        header('Location: /goals');
        exit;
    }

    public function bumpProgress(int $id, int $delta): void
    {
        $g = $this->goalModel->findById($id);
        if ($g) {
            $this->goalModel->updateProgress($id, $g['progress'] + $delta);
        }
        header('Location: /goals');
        exit;
    }
}
