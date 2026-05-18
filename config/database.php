<?php

/**
 * ORDO — Conexión a base de datos
 *
 * Soporta:
 *   - Socket Unix (más rápido, default con "localhost")
 *   - TCP (más compatible, se fuerza con "127.0.0.1")
 *
 * Variables de entorno:
 *   DB_HOST — host (default: 127.0.0.1 para evitar problemas de socket)
 *   DB_NAME — nombre de BD (default: todo_app)
 *   DB_USER — usuario (default: todoapp)
 *   DB_PASS — contraseña (default: todoapp123)
 */

$host = getenv('DB_HOST') ?: '127.0.0.1';
$db   = getenv('DB_NAME') ?: 'todo_app';
$user = getenv('DB_USER') ?: 'todoapp';
$pass = getenv('DB_PASS') ?: 'todoapp123';

// Detectar si es una petición AJAX/API (devuelve JSON en lugar de HTML)
$isApi = (
    (isset($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest')
    || (isset($_SERVER['HTTP_ACCEPT']) && strpos($_SERVER['HTTP_ACCEPT'], 'application/json') !== false)
    || (isset($_SERVER['SCRIPT_NAME']) && strpos($_SERVER['SCRIPT_NAME'], '/widgets/') !== false)
);

// Intentar conectar
try {
    $conn = new PDO(
        "mysql:host=$host;dbname=$db;charset=utf8mb4",
        $user,
        $pass,
        [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ]
    );
} catch (PDOException $e) {
    $msg = $e->getMessage();

    // Para peticiones AJAX/API → JSON
    if ($isApi) {
        http_response_code(500);
        header('Content-Type: application/json');
        echo json_encode([
            'error'   => 'database_connection_failed',
            'message' => 'No se pudo conectar a la base de datos.',
            'detail'  => $msg,
        ]);
        exit;
    }

    // Peticiones normales → HTML con ayuda
    $isServerDown = str_contains($msg, 'No such file or directory') || str_contains($msg, 'Connection refused');
    $help = $isServerDown ? match (PHP_OS_FAMILY) {
        'Linux'   => 'Linux:  sudo systemctl start mariadb',
        'Darwin'  => 'macOS:  brew services start mariadb',
        'Windows' => 'Windows:  net start MariaDB',
        default   => 'Inicia el servicio de MariaDB/MySQL.',
    } : null;

    die(
        '<!DOCTYPE html><html lang="es"><head><meta charset="UTF-8">'
        . '<meta name="viewport" content="width=device-width,initial-scale=1">'
        . '<title>ORDO — Error de conexión</title>'
        . '<style>'
        . '*{margin:0;padding:0;box-sizing:border-box}'
        . 'body{font-family:-apple-system,BlinkMacSystemFont,Inter,sans-serif;'
        . 'background:linear-gradient(135deg,#6c63ff,#4f47d6);min-height:100vh;'
        . 'display:grid;place-items:center;padding:2rem;color:#1f2937}'
        . '.card{background:#fff;border-radius:20px;padding:2.5rem;'
        . 'max-width:520px;width:100%;box-shadow:0 30px 60px rgba(0,0,0,.25)}'
        . '.card h2{font-size:1.3rem;font-weight:700;margin-bottom:.5rem}'
        . '.card p{color:#64748b;line-height:1.5;margin-bottom:1rem}'
        . 'pre{background:#f1f5f9;padding:.75rem;border-radius:8px;'
        . 'font-size:.82rem;overflow-x:auto;margin-bottom:1rem;white-space:pre-wrap}'
        . '.btn{display:inline-block;padding:.75rem 1.25rem;'
        . 'background:linear-gradient(135deg,#6c63ff,#5b54e8);color:#fff;'
        . 'border:none;border-radius:10px;font-size:.9rem;font-weight:600;'
        . 'cursor:pointer;text-decoration:none;transition:all .2s;'
        . 'box-shadow:0 6px 20px rgba(108,99,255,.35)}'
        . '.btn:hover{transform:translateY(-2px)}'
        . 'details{margin-top:1rem;font-size:.85rem}'
        . 'details summary{cursor:pointer;font-weight:600;color:#6c63ff}'
        . 'details pre{margin-top:.5rem;font-size:.75rem;color:#64748b}'
        . '</style></head><body>'
        . '<div class="card">'
        . '<h2>' . ($isServerDown ? '🔌 MySQL no está corriendo' : '❌ Error de conexión') . '</h2>'
        . '<p>' . ($isServerDown
            ? 'MariaDB/MySQL no está activo. Inicia el servicio e intenta de nuevo:'
            : 'No se pudo conectar a la base de datos con las credenciales actuales.'
        ) . '</p>'
        . ($help ? '<pre>' . htmlspecialchars($help) . '</pre>' : '')
        . '<pre>' . htmlspecialchars($msg) . '</pre>'
        . ($isServerDown
            ? '<p style="font-size:.85rem;color:#64748b;line-height:1.5;">'
              . 'Después de iniciar MySQL, <a href="/" style="color:#6c63ff;font-weight:600;">recarga la página</a>.</p>'
            : '<p style="font-size:.85rem;color:#64748b;line-height:1.5;">'
              . 'Revisa <code>config/database.php</code> o las variables de entorno '
              . '<code>DB_HOST</code>, <code>DB_USER</code>, <code>DB_PASS</code>, <code>DB_NAME</code>.</p>'
        )
        . '</div></body></html>'
    );
}
