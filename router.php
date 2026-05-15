<?php

$request = $_GET['url'] ?? 'dashboard';

switch ($request) {

    // ── Auth ────────────────────────────────────
    case 'login':
        require_once __DIR__ . '/app/controllers/AuthController.php';
        $ctrl = new AuthController();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $ctrl->login($_POST['email'], $_POST['password']);
        } else {
            $ctrl->showLogin();
        }
        break;

    case 'register':
        require_once __DIR__ . '/app/controllers/AuthController.php';
        $ctrl = new AuthController();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $ctrl->register($_POST);
        } else {
            $ctrl->showRegister();
        }
        break;

    case 'logout':
        require_once __DIR__ . '/app/controllers/AuthController.php';
        $ctrl = new AuthController();
        $ctrl->logout();
        break;

    // ── Profile ─────────────────────────────────
    case 'profile':
        require_once __DIR__ . '/app/controllers/UserController.php';
        $ctrl = new UserController();
        $ctrl->profile();
        break;

    case 'profile/update':
        require_once __DIR__ . '/app/controllers/UserController.php';
        $ctrl = new UserController();
        $ctrl->update($_POST);
        break;

    // ── Dashboard ───────────────────────────────
    case 'dashboard':
        require_once __DIR__ . '/app/controllers/DashboardController.php';
        $ctrl = new DashboardController();
        $ctrl->index();
        break;

    // ── Tasks ───────────────────────────────────
    case 'tasks':
        require_once __DIR__ . '/app/controllers/TaskController.php';
        $ctrl = new TaskController();
        $ctrl->index();
        break;

    case 'tasks/create':
        require_once __DIR__ . '/app/controllers/TaskController.php';
        $ctrl = new TaskController();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $ctrl->store($_POST);
        } else {
            $ctrl->create();
        }
        break;

    case 'tasks/edit':
        require_once __DIR__ . '/app/controllers/TaskController.php';
        $ctrl = new TaskController();
        $id = $_GET['id'] ?? 0;
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $ctrl->update($id, $_POST);
        } else {
            $ctrl->edit($id);
        }
        break;

    case 'tasks/delete':
        require_once __DIR__ . '/app/controllers/TaskController.php';
        $ctrl = new TaskController();
        $ctrl->delete($_GET['id'] ?? 0);
        break;

    case 'tasks/toggle':
        require_once __DIR__ . '/app/controllers/TaskController.php';
        $ctrl = new TaskController();
        $ctrl->toggleStatus($_GET['id'] ?? 0);
        break;

    case 'tasks/board':
        require_once __DIR__ . '/app/controllers/TaskController.php';
        $ctrl = new TaskController();
        $ctrl->board();
        break;

    case 'tasks/calendar':
        require_once __DIR__ . '/app/controllers/TaskController.php';
        $ctrl = new TaskController();
        $ctrl->calendar();
        break;

    case 'tasks/move':
        require_once __DIR__ . '/app/controllers/TaskController.php';
        $ctrl = new TaskController();
        $ctrl->moveStatus();
        break;

    case 'tasks/comment':
        require_once __DIR__ . '/app/controllers/TaskController.php';
        $ctrl = new TaskController();
        $ctrl->addComment((int)($_POST['task_id'] ?? 0), $_POST['body'] ?? '');
        break;

    case 'tasks/comment/delete':
        require_once __DIR__ . '/app/controllers/TaskController.php';
        $ctrl = new TaskController();
        $ctrl->deleteComment((int)($_GET['task_id'] ?? 0), (int)($_GET['id'] ?? 0));
        break;

    // ── Labels ──────────────────────────────────
    case 'labels':
        require_once __DIR__ . '/app/controllers/LabelController.php';
        $ctrl = new LabelController();
        $ctrl->index();
        break;

    case 'labels/create':
        require_once __DIR__ . '/app/controllers/LabelController.php';
        $ctrl = new LabelController();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $ctrl->store($_POST);
        } else {
            $ctrl->create();
        }
        break;

    case 'labels/delete':
        require_once __DIR__ . '/app/controllers/LabelController.php';
        $ctrl = new LabelController();
        $ctrl->delete($_GET['id'] ?? 0);
        break;

    // ── Notes ───────────────────────────────────
    case 'notes':
        require_once __DIR__ . '/app/controllers/NoteController.php';
        $ctrl = new NoteController();
        $ctrl->index();
        break;

    case 'notes/create':
        require_once __DIR__ . '/app/controllers/NoteController.php';
        $ctrl = new NoteController();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $ctrl->store($_POST);
        } else {
            $ctrl->create();
        }
        break;

    case 'notes/edit':
        require_once __DIR__ . '/app/controllers/NoteController.php';
        $ctrl = new NoteController();
        $id = $_GET['id'] ?? 0;
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $ctrl->update($id, $_POST);
        } else {
            $ctrl->edit($id);
        }
        break;

    case 'notes/delete':
        require_once __DIR__ . '/app/controllers/NoteController.php';
        $ctrl = new NoteController();
        $ctrl->delete($_GET['id'] ?? 0);
        break;

    case 'notes/api/update':
        require_once __DIR__ . '/app/controllers/NoteController.php';
        $ctrl = new NoteController();
        $ctrl->apiUpdate((int)($_GET['id'] ?? 0));
        break;

    // ── Reminders ───────────────────────────────
    case 'reminders':
        require_once __DIR__ . '/app/controllers/ReminderController.php';
        $ctrl = new ReminderController();
        $ctrl->index();
        break;

    case 'reminders/create':
        require_once __DIR__ . '/app/controllers/ReminderController.php';
        $ctrl = new ReminderController();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $ctrl->store($_POST);
        } else {
            $ctrl->create();
        }
        break;

    case 'reminders/edit':
        require_once __DIR__ . '/app/controllers/ReminderController.php';
        $ctrl = new ReminderController();
        $id = (int) ($_GET['id'] ?? 0);
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $ctrl->update($id, $_POST);
        } else {
            $ctrl->edit($id);
        }
        break;

    case 'reminders/delete':
        require_once __DIR__ . '/app/controllers/ReminderController.php';
        $ctrl = new ReminderController();
        $ctrl->delete((int)($_GET['id'] ?? 0));
        break;

    case 'reminders/api/due':
        require_once __DIR__ . '/app/controllers/ReminderController.php';
        $ctrl = new ReminderController();
        $ctrl->apiDue();
        break;

    case 'reminders/api/ack':
        require_once __DIR__ . '/app/controllers/ReminderController.php';
        $ctrl = new ReminderController();
        $ctrl->apiAck((int)($_GET['id'] ?? 0));
        break;

    // ── Finance ─────────────────────────────────
    case 'finance':
        require_once __DIR__ . '/app/controllers/FinanceController.php';
        $ctrl = new FinanceController();
        $ctrl->index();
        break;

    case 'finance/create':
        require_once __DIR__ . '/app/controllers/FinanceController.php';
        $ctrl = new FinanceController();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $ctrl->store($_POST);
        } else {
            $ctrl->create();
        }
        break;

    case 'finance/delete':
        require_once __DIR__ . '/app/controllers/FinanceController.php';
        $ctrl = new FinanceController();
        $ctrl->delete((int)($_GET['id'] ?? 0));
        break;

    // ── Goals ───────────────────────────────────
    case 'goals':
        require_once __DIR__ . '/app/controllers/GoalController.php';
        $ctrl = new GoalController();
        $ctrl->index();
        break;

    case 'goals/create':
        require_once __DIR__ . '/app/controllers/GoalController.php';
        $ctrl = new GoalController();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $ctrl->store($_POST);
        } else {
            $ctrl->create();
        }
        break;

    case 'goals/edit':
        require_once __DIR__ . '/app/controllers/GoalController.php';
        $ctrl = new GoalController();
        $id = (int)($_GET['id'] ?? 0);
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $ctrl->update($id, $_POST);
        } else {
            $ctrl->edit($id);
        }
        break;

    case 'goals/delete':
        require_once __DIR__ . '/app/controllers/GoalController.php';
        $ctrl = new GoalController();
        $ctrl->delete((int)($_GET['id'] ?? 0));
        break;

    case 'goals/bump':
        require_once __DIR__ . '/app/controllers/GoalController.php';
        $ctrl = new GoalController();
        $ctrl->bumpProgress((int)($_GET['id'] ?? 0), (int)($_GET['d'] ?? 0));
        break;

    // ── Habits ──────────────────────────────────
    case 'habits':
        require_once __DIR__ . '/app/controllers/HabitController.php';
        $ctrl = new HabitController();
        $ctrl->index();
        break;

    case 'habits/create':
        require_once __DIR__ . '/app/controllers/HabitController.php';
        $ctrl = new HabitController();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $ctrl->store($_POST);
        } else {
            $ctrl->create();
        }
        break;

    case 'habits/toggle':
        require_once __DIR__ . '/app/controllers/HabitController.php';
        $ctrl = new HabitController();
        $ctrl->toggle((int)($_GET['id'] ?? 0));
        break;

    case 'habits/delete':
        require_once __DIR__ . '/app/controllers/HabitController.php';
        $ctrl = new HabitController();
        $ctrl->delete((int)($_GET['id'] ?? 0));
        break;

    // ── Projects ────────────────────────────────
    case 'projects':
        require_once __DIR__ . '/app/controllers/ProjectController.php';
        $ctrl = new ProjectController();
        $ctrl->index();
        break;

    case 'projects/show':
        require_once __DIR__ . '/app/controllers/ProjectController.php';
        $ctrl = new ProjectController();
        $ctrl->show((int)($_GET['id'] ?? 0));
        break;

    case 'projects/create':
        require_once __DIR__ . '/app/controllers/ProjectController.php';
        $ctrl = new ProjectController();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $ctrl->store($_POST);
        } else {
            $ctrl->create();
        }
        break;

    case 'projects/edit':
        require_once __DIR__ . '/app/controllers/ProjectController.php';
        $ctrl = new ProjectController();
        $id = (int) ($_GET['id'] ?? 0);
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $ctrl->update($id, $_POST);
        } else {
            $ctrl->edit($id);
        }
        break;

    case 'projects/delete':
        require_once __DIR__ . '/app/controllers/ProjectController.php';
        $ctrl = new ProjectController();
        $ctrl->delete((int)($_GET['id'] ?? 0));
        break;

    // ── Widgets (Dashboard) ─────────────────────
    case 'widgets/reorder':
        require_once __DIR__ . '/app/controllers/WidgetController.php';
        (new WidgetController())->reorder();
        break;
    case 'widgets/resize':
        require_once __DIR__ . '/app/controllers/WidgetController.php';
        (new WidgetController())->resize();
        break;
    case 'widgets/position':
        require_once __DIR__ . '/app/controllers/WidgetController.php';
        (new WidgetController())->setPosition();
        break;
    case 'widgets/swap':
        require_once __DIR__ . '/app/controllers/WidgetController.php';
        (new WidgetController())->swap();
        break;
    case 'widgets/remove':
        require_once __DIR__ . '/app/controllers/WidgetController.php';
        (new WidgetController())->remove();
        break;
    case 'widgets/add':
        require_once __DIR__ . '/app/controllers/WidgetController.php';
        (new WidgetController())->add();
        break;
    case 'widgets/config':
        require_once __DIR__ . '/app/controllers/WidgetController.php';
        (new WidgetController())->setConfig();
        break;
    case 'widgets/available':
        require_once __DIR__ . '/app/controllers/WidgetController.php';
        (new WidgetController())->available();
        break;

    // ── Search (AJAX, devuelve JSON) ────────────
    case 'search':
        require_once __DIR__ . '/app/controllers/SearchController.php';
        $ctrl = new SearchController();
        $ctrl->query($_GET['q'] ?? '');
        break;

    // ── Default ─────────────────────────────────
    default:
        header('Location: /dashboard');
        exit;
}
