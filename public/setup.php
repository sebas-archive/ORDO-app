<?php
/**
 * ORDO — Asistente de instalación web
 * 
 * Útil en hosting compartido (InfinityFree, etc.) donde
 * no se puede ejecutar un script bash.
 * 
 * Visita:  http://tusitio.com/setup.php
 */

$step  = $_GET['step'] ?? 'check';
$error = null;
$ok    = null;

// ── Paso 1: Verificar conexión actual ─────────────
if ($step === 'check') {
    $configOk = false;
    try {
        require_once __DIR__ . '/../config/database.php';
        $stmt = $conn->query('SELECT COUNT(*) FROM users');
        $configOk = true;
    } catch (Exception $e) {
        $error = $e->getMessage();
    }
    if ($configOk) {
        $ok = '✅ Conexión a la base de datos establecida correctamente.';
    }
}

// ── Paso 2: Aplicar migraciones ────────────────────
if ($step === 'migrate') {
    require_once __DIR__ . '/../config/database.php';
    try {
        $files = glob(__DIR__ . '/../sql/schema.sql');
        $migrations = glob(__DIR__ . '/../sql/migration_v*.sql');
        sort($migrations);
        $files = array_merge($files, $migrations);

        foreach ($files as $f) {
            $sql = file_get_contents($f);
            $conn->exec($sql);
        }
        $ok = '✅ Migraciones aplicadas correctamente.';
    } catch (Exception $e) {
        $error = 'Error al aplicar migraciones: ' . $e->getMessage();
    }
}

// ── Paso 3: Crear usuario demo ─────────────────────
if ($step === 'seed') {
    require_once __DIR__ . '/../config/database.php';
    try {
        require __DIR__ . '/../sql/seed_demo.php';
        $ok = '✅ Usuario demo creado: demo@ordo.app / demo1234';
    } catch (Exception $e) {
        $error = 'Error al crear demo: ' . $e->getMessage();
    }
}
?>
<!DOCTYPE html>
<html lang="es" data-theme="light">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>ORDO — Instalación</title>
<style>
* { margin: 0; padding: 0; box-sizing: border-box; }
body {
    font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Inter, sans-serif;
    background: linear-gradient(135deg, #6c63ff, #4f47d6);
    min-height: 100vh;
    display: grid;
    place-items: center;
    padding: 2rem;
    color: #1f2937;
}
.card {
    background: #fff;
    border-radius: 20px;
    padding: 2.5rem;
    max-width: 520px;
    width: 100%;
    box-shadow: 0 30px 60px rgba(0,0,0,.25);
}
.card h1 {
    font-size: 1.6rem;
    font-weight: 800;
    color: #6c63ff;
    margin-bottom: .3rem;
}
.card p { color: #64748b; margin-bottom: 1.25rem; line-height: 1.5; }
.card h2 { font-size: 1rem; font-weight: 700; margin: 1.5rem 0 .75rem; color: #1f2937; }
.card ul { margin-bottom: 1.25rem; padding-left: 1.25rem; }
.card li { margin-bottom: .4rem; font-size: .9rem; color: #475569; }
.msg { padding: .85rem 1rem; border-radius: 10px; margin-bottom: 1rem; font-size: .9rem; }
.msg-ok  { background: #f0fdf4; color: #15803d; border: 1px solid #bbf7d0; }
.msg-err { background: #fef2f2; color: #dc2626; border: 1px solid #fecaca; }
.btn {
    display: block;
    width: 100%;
    padding: .85rem;
    background: linear-gradient(135deg, #6c63ff, #5b54e8);
    color: #fff;
    border: none;
    border-radius: 10px;
    font-size: .95rem;
    font-weight: 600;
    font-family: inherit;
    cursor: pointer;
    text-align: center;
    text-decoration: none;
    margin-top: .5rem;
    transition: all .2s;
    box-shadow: 0 6px 20px rgba(108,99,255,.35);
}
.btn:hover { transform: translateY(-2px); box-shadow: 0 10px 28px rgba(108,99,255,.45); }
.btn-outline {
    background: transparent;
    color: #6c63ff;
    border: 1.5px solid #6c63ff;
    box-shadow: none;
}
.btn-outline:hover { background: #f5f3ff; box-shadow: none; }
.actions { display: flex; gap: .5rem; margin-top: .5rem; }
.actions .btn { flex: 1; }
code { background: #f1f5f9; padding: .15rem .35rem; border-radius: 4px; font-size: .82rem; }
hr { border: none; border-top: 1px solid #e5e7eb; margin: 1.25rem 0; }
</style>
</head>
<body>
<div class="card">
    <h1>⚡ ORDO</h1>
    <p>Asistente de instalación</p>

    <?php if ($error): ?>
        <div class="msg msg-err"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>
    <?php if ($ok): ?>
        <div class="msg msg-ok"><?= htmlspecialchars($ok) ?></div>
    <?php endif; ?>

    <h2>📋 Estado</h2>
    <ul>
        <li>📁 PHP <?= phpversion() ?></li>
        <li>🔌 <?php
            $exts = ['pdo_mysql', 'mbstring', 'gd'];
            foreach ($exts as $e) {
                echo extension_loaded($e)
                    ? "✅ $e "
                    : "❌ $e (faltante) ";
            }
        ?></li>
    </ul>

    <hr>

    <?php if ($step === 'check' && !$ok): ?>
        <h2>🔧 Configurar base de datos</h2>
        <p>Edita <code>config/database.php</code> con las credenciales de tu hosting y recarga esta página.</p>
        <a href="?step=migrate" class="btn">Ya configuré — aplicar migraciones</a>

    <?php elseif ($step === 'check' && $ok): ?>
        <h2>✅ Todo listo</h2>
        <p>La base de datos funciona correctamente.</p>
        <div class="actions">
            <a href="/" class="btn">Ir al inicio</a>
            <a href="?step=migrate" class="btn btn-outline">Reaplicar migraciones</a>
        </div>

    <?php elseif ($step === 'migrate'): ?>
        <h2>📦 Crear usuario demo</h2>
        <p>Carga un usuario con datos de ejemplo para probar todas las funcionalidades.</p>
        <div class="actions">
            <a href="?step=seed" class="btn">Sí, cargar demo</a>
            <a href="/" class="btn btn-outline">No, ir al inicio</a>
        </div>

    <?php elseif ($step === 'seed'): ?>
        <h2>🎉 Instalación completa</h2>
        <p>ORDO está listo para usar.</p>
        <a href="/" class="btn">Ir al inicio</a>
    <?php endif; ?>
</div>
</body>
</html>
