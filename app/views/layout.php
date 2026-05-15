<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NotionApp — Tu espacio de trabajo</title>
    <link rel="stylesheet" href="/css/style.css">
</head>
<body>
    <?php if (isset($_SESSION['user_id'])): ?>
    <header>
        <div class="header-inner">
            <a href="/dashboard" class="logo">NotionApp</a>
            <nav>
                <ul>
                    <li><a href="/dashboard">Dashboard</a></li>
                    <li><a href="/tasks">Tareas</a></li>
                    <li><a href="/notes">Notas</a></li>
                </ul>
            </nav>
            <div class="user-menu">
                <span><?= htmlspecialchars($_SESSION['user_name']) ?></span>
                <a href="/logout" class="btn-logout">Salir</a>
            </div>
        </div>
    </header>
    <?php endif; ?>

    <main>
        <?php if (isset($_SESSION['message'])): ?>
            <div class="flash"><?= htmlspecialchars($_SESSION['message']) ?></div>
            <?php unset($_SESSION['message']); ?>
        <?php endif; ?>

        <?= $content ?? '' ?>
    </main>

    <footer>
        <p>&copy; <?= date('Y') ?> NotionApp — Proyecto Ingeniería Web II</p>
    </footer>
</body>
</html>
