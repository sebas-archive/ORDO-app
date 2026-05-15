<?php

require_once __DIR__ . '/../models/Note.php';
require_once __DIR__ . '/../../config/database.php';

class NoteController
{
    private $noteModel;

    public function __construct()
    {
        global $conn;
        $this->authCheck();
        $this->noteModel = new Note($conn);
    }

    private function authCheck(): void
    {
        if (!isset($_SESSION['user_id'])) {
            header('Location: /login');
            exit;
        }
    }

    /** Vista tipo Notion: lista lateral + página activa */
    public function index(): void
    {
        $notes = $this->noteModel->allByUser($_SESSION['user_id']);

        // Nota activa: ?id=X o la primera disponible
        $activeId   = (int) ($_GET['id'] ?? 0);
        $activeNote = null;
        if ($activeId) {
            $activeNote = $this->noteModel->findById($activeId);
            // Seguridad: solo ver notas propias
            if ($activeNote && $activeNote['user_id'] != $_SESSION['user_id']) {
                $activeNote = null;
            }
        }
        if (!$activeNote && !empty($notes)) {
            $activeNote = $this->noteModel->findById($notes[0]['id']);
        }

        $message = $_SESSION['message'] ?? null;
        unset($_SESSION['message']);

        require_once __DIR__ . '/../views/notes/index.php';
    }

    public function create(): void
    {
        require_once __DIR__ . '/../views/notes/create.php';
    }

    public function store(array $data): void
    {
        $id = $this->noteModel->create($data, $_SESSION['user_id']);
        $_SESSION['message'] = 'Nota creada.';
        header('Location: /notes?id=' . $id);
        exit;
    }

    public function edit(int $id): void
    {
        $note = $this->noteModel->findById($id);
        require_once __DIR__ . '/../views/notes/edit.php';
    }

    public function update(int $id, array $data): void
    {
        $this->noteModel->update($id, $data);
        $_SESSION['message'] = 'Nota actualizada.';
        header('Location: /notes?id=' . $id);
        exit;
    }

    public function delete(int $id): void
    {
        $this->noteModel->delete($id);
        $_SESSION['message'] = 'Nota eliminada.';
        header('Location: /notes');
        exit;
    }

    /** Endpoint AJAX: auto-save de campos individuales (title, content, emoji, color) */
    public function apiUpdate(int $id): void
    {
        header('Content-Type: application/json');

        $note = $this->noteModel->findById($id);
        if (!$note || $note['user_id'] != $_SESSION['user_id']) {
            http_response_code(403);
            echo json_encode(['error' => 'forbidden']);
            exit;
        }

        $payload = json_decode(file_get_contents('php://input'), true) ?? [];

        // Merge con valores actuales (solo actualiza lo enviado)
        $data = [
            'title'   => $payload['title']   ?? $note['title'],
            'emoji'   => $payload['emoji']   ?? $note['emoji'],
            'content' => $payload['content'] ?? $note['content'],
            'color'   => $payload['color']   ?? $note['color'],
        ];

        $ok = $this->noteModel->update($id, $data);
        $updated = $this->noteModel->findById($id);

        echo json_encode([
            'ok'         => $ok,
            'updated_at' => $updated['updated_at'] ?? null,
        ]);
        exit;
    }
}
