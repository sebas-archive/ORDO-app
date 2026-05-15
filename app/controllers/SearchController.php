<?php

require_once __DIR__ . '/../../config/database.php';

class SearchController
{
    public function __construct()
    {
        if (!isset($_SESSION['user_id'])) {
            http_response_code(401);
            echo json_encode(['error' => 'unauthorized']);
            exit;
        }
    }

    public function query(string $q): void
    {
        global $conn;
        header('Content-Type: application/json');

        $q = trim($q);
        if ($q === '') {
            echo json_encode(['tasks' => [], 'notes' => []]);
            exit;
        }

        $like = '%' . $q . '%';
        $uid  = $_SESSION['user_id'];

        // Buscar en tareas (title + description)
        $stmtT = $conn->prepare(
            'SELECT id, title FROM tasks
             WHERE user_id = ? AND (title LIKE ? OR description LIKE ?)
             ORDER BY updated_at DESC LIMIT 8'
        );
        $stmtT->execute([$uid, $like, $like]);
        $tasks = $stmtT->fetchAll();

        // Buscar en notas (title + content)
        $stmtN = $conn->prepare(
            'SELECT id, title FROM notes
             WHERE user_id = ? AND (title LIKE ? OR content LIKE ?)
             ORDER BY updated_at DESC LIMIT 8'
        );
        $stmtN->execute([$uid, $like, $like]);
        $notes = $stmtN->fetchAll();

        echo json_encode(['tasks' => $tasks, 'notes' => $notes]);
        exit;
    }
}
