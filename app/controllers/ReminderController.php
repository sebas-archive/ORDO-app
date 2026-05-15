<?php

require_once __DIR__ . '/../models/Reminder.php';
require_once __DIR__ . '/../../config/database.php';

class ReminderController
{
    private $reminderModel;

    public function __construct()
    {
        global $conn;
        if (!isset($_SESSION['user_id'])) {
            // Para endpoints AJAX, devolver 401
            if (str_starts_with($_GET['url'] ?? '', 'reminders/api')) {
                http_response_code(401);
                echo json_encode(['error' => 'unauthorized']);
                exit;
            }
            header('Location: /login');
            exit;
        }
        $this->reminderModel = new Reminder($conn);
    }

    public function index(): void
    {
        $reminders = $this->reminderModel->allByUser($_SESSION['user_id']);
        $message   = $_SESSION['message'] ?? null;
        unset($_SESSION['message']);
        require_once __DIR__ . '/../views/reminders/index.php';
    }

    public function create(): void
    {
        require_once __DIR__ . '/../views/reminders/create.php';
    }

    public function store(array $data): void
    {
        if (empty($data['title']) || empty($data['remind_at'])) {
            $_SESSION['message'] = 'Título y fecha son obligatorios.';
            header('Location: /reminders/create');
            exit;
        }
        $this->reminderModel->create($data, $_SESSION['user_id']);
        $_SESSION['message'] = 'Recordatorio creado.';
        header('Location: /reminders');
        exit;
    }

    public function edit(int $id): void
    {
        $reminder = $this->reminderModel->findById($id);
        require_once __DIR__ . '/../views/reminders/edit.php';
    }

    public function update(int $id, array $data): void
    {
        $this->reminderModel->update($id, $data);
        $_SESSION['message'] = 'Recordatorio actualizado.';
        header('Location: /reminders');
        exit;
    }

    public function delete(int $id): void
    {
        $this->reminderModel->delete($id);
        $_SESSION['message'] = 'Recordatorio eliminado.';
        header('Location: /reminders');
        exit;
    }

    /** Endpoint AJAX: devuelve los recordatorios que deben sonar */
    public function apiDue(): void
    {
        header('Content-Type: application/json');
        $due = $this->reminderModel->dueNow($_SESSION['user_id']);
        echo json_encode(['reminders' => $due]);
        exit;
    }

    /** Marcar como visto (después de sonar) */
    public function apiAck(int $id): void
    {
        header('Content-Type: application/json');
        $ok = $this->reminderModel->acknowledge($id);
        echo json_encode(['ok' => $ok]);
        exit;
    }
}
