<?php

require_once __DIR__ . '/../models/Label.php';
require_once __DIR__ . '/../../config/database.php';

class LabelController
{
    private $labelModel;

    public function __construct()
    {
        global $conn;
        if (!isset($_SESSION['user_id'])) {
            header('Location: /login');
            exit;
        }
        $this->labelModel = new Label($conn);
    }

    public function index(): void
    {
        $labels = $this->labelModel->allByUser($_SESSION['user_id']);
        require_once __DIR__ . '/../views/labels/index.php';
    }

    public function create(): void
    {
        require_once __DIR__ . '/../views/labels/create.php';
    }

    public function store(array $data): void
    {
        $this->labelModel->create($data, $_SESSION['user_id']);
        $_SESSION['message'] = 'Etiqueta creada.';
        header('Location: /labels');
        exit;
    }

    public function delete(int $id): void
    {
        $this->labelModel->delete($id);
        $_SESSION['message'] = 'Etiqueta eliminada.';
        header('Location: /labels');
        exit;
    }
}
