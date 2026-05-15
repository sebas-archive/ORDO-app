<?php
$theme   = $_COOKIE['theme']   ?? 'light';
$sidebar = $_COOKIE['sidebar'] ?? 'expanded';

// Avatar del usuario activo (cacheado en sesión)
$userAvatar = $_SESSION['user_avatar'] ?? null;
if (isset($_SESSION['user_id']) && !isset($_SESSION['user_avatar_loaded'])) {
    require_once __DIR__ . '/../../config/database.php';
    $st = $conn->prepare('SELECT avatar FROM users WHERE id = ?');
    $st->execute([$_SESSION['user_id']]);
    $userAvatar = $st->fetchColumn() ?: null;
    $_SESSION['user_avatar'] = $userAvatar;
    $_SESSION['user_avatar_loaded'] = true;
}
?>
<!DOCTYPE html>
<html lang="es" data-theme="<?= htmlspecialchars($theme) ?>" data-sidebar="<?= htmlspecialchars($sidebar) ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ORDO — Tu espacio de trabajo</title>
    <link rel="stylesheet" href="/css/style.css">
</head>
<body>

<?php if (isset($_SESSION['user_id'])): ?>
<div class="app-shell">
    <aside class="sidebar" aria-label="Navegación principal">
        <div class="sidebar-top">
            <a href="/dashboard" class="workspace">
                <span class="workspace-icon">O</span>
                <span class="workspace-name">ORDO</span>
            </a>
            <button class="btn-icon sidebar-toggle" id="sidebarToggle" title="Colapsar sidebar" aria-label="Colapsar sidebar">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="11 17 6 12 11 7"/><polyline points="18 17 13 12 18 7"/></svg>
            </button>
        </div>

        <button class="search-trigger" id="searchTrigger">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
            <span>Buscar</span>
            <kbd>Ctrl K</kbd>
        </button>

        <nav class="sidebar-nav">
            <div class="nav-section">
                <span class="nav-section-label">Espacio</span>
                <a href="/dashboard" class="nav-item">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/></svg>
                    <span>Dashboard</span>
                </a>
                <a href="/tasks" class="nav-item">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="9 11 12 14 22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/></svg>
                    <span>Tareas</span>
                </a>
                <a href="/projects" class="nav-item">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 19a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h5l2 3h9a2 2 0 0 1 2 2z"/></svg>
                    <span>Proyectos</span>
                </a>
                <a href="/notes" class="nav-item">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
                    <span>Notas</span>
                </a>
                <a href="/reminders" class="nav-item">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/><path d="M13.73 21a2 2 0 0 1-3.46 0"/></svg>
                    <span>Recordatorios</span>
                </a>
                <a href="/habits" class="nav-item">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
                    <span>Hábitos</span>
                </a>
                <a href="/goals" class="nav-item">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><circle cx="12" cy="12" r="6"/><circle cx="12" cy="12" r="2"/></svg>
                    <span>Metas</span>
                </a>
                <a href="/finance" class="nav-item">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="12" y1="1" x2="12" y2="23"/><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>
                    <span>Finanzas</span>
                </a>
                <a href="/labels" class="nav-item">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20.59 13.41l-7.17 7.17a2 2 0 0 1-2.83 0L2 12V2h10l8.59 8.59a2 2 0 0 1 0 2.82z"/><line x1="7" y1="7" x2="7.01" y2="7"/></svg>
                    <span>Etiquetas</span>
                </a>
                <a href="/templates" class="nav-item">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/></svg>
                    <span>Plantillas</span>
                </a>
            </div>

            <div class="nav-section">
                <span class="nav-section-label">Acciones rápidas</span>
                <a href="/tasks/create" class="nav-item">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                    <span>Nueva tarea</span>
                </a>
                <a href="/notes/create" class="nav-item">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                    <span>Nueva nota</span>
                </a>
                <a href="/reminders/create" class="nav-item">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                    <span>Nuevo recordatorio</span>
                </a>
            </div>
        </nav>

        <div class="sidebar-bottom">
            <button class="btn-icon theme-toggle" id="themeToggle" title="Cambiar tema" aria-label="Cambiar tema">
                <svg class="icon-sun" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="5"/><line x1="12" y1="1" x2="12" y2="3"/><line x1="12" y1="21" x2="12" y2="23"/><line x1="4.22" y1="4.22" x2="5.64" y2="5.64"/><line x1="18.36" y1="18.36" x2="19.78" y2="19.78"/><line x1="1" y1="12" x2="3" y2="12"/><line x1="21" y1="12" x2="23" y2="12"/><line x1="4.22" y1="19.78" x2="5.64" y2="18.36"/><line x1="18.36" y1="5.64" x2="19.78" y2="4.22"/></svg>
                <svg class="icon-moon" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"/></svg>
            </button>
            <a href="/profile" class="user-chip" title="Editar perfil">
                <span class="avatar">
                    <?php if (!empty($userAvatar)): ?>
                        <img src="<?= htmlspecialchars($userAvatar) ?>" alt="Avatar">
                    <?php else: ?>
                        <?= strtoupper(substr($_SESSION['user_name'], 0, 1)) ?>
                    <?php endif; ?>
                </span>
                <span class="user-name"><?= htmlspecialchars($_SESSION['user_name']) ?></span>
            </a>
            <a href="/logout" class="btn-icon" title="Cerrar sesión" aria-label="Cerrar sesión">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
            </a>
        </div>
    </aside>

    <main class="content">
        <?php if (isset($_SESSION['message'])): ?>
            <div class="flash"><?= htmlspecialchars($_SESSION['message']) ?></div>
            <?php unset($_SESSION['message']); ?>
        <?php endif; ?>

        <?= $content ?? '' ?>
    </main>
</div>

<!-- Modal de atajos -->
<div class="search-modal" id="shortcutsModal" role="dialog" aria-modal="true" hidden>
    <div class="search-box shortcuts-box">
        <div class="shortcuts-head">
            <h3>Atajos de teclado</h3>
            <button class="btn-icon" id="shortcutsClose" aria-label="Cerrar">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
            </button>
        </div>
        <div class="shortcuts-body">
            <div class="shortcut-group">
                <span class="shortcut-label">Navegación</span>
                <div class="shortcut-row"><span>Búsqueda global</span><kbd>Ctrl</kbd><kbd>K</kbd></div>
                <div class="shortcut-row"><span>Nueva tarea</span><kbd>Ctrl</kbd><kbd>N</kbd></div>
                <div class="shortcut-row"><span>Ir a Dashboard</span><kbd>G</kbd><kbd>D</kbd></div>
                <div class="shortcut-row"><span>Ir a Tareas</span><kbd>G</kbd><kbd>T</kbd></div>
                <div class="shortcut-row"><span>Ir a Notas</span><kbd>G</kbd><kbd>N</kbd></div>
                <div class="shortcut-row"><span>Ir a Kanban</span><kbd>G</kbd><kbd>K</kbd></div>
                <div class="shortcut-row"><span>Ir a Calendario</span><kbd>G</kbd><kbd>C</kbd></div>
            </div>
            <div class="shortcut-group">
                <span class="shortcut-label">Interfaz</span>
                <div class="shortcut-row"><span>Toggle sidebar</span><kbd>[</kbd></div>
                <div class="shortcut-row"><span>Toggle tema</span><kbd>T</kbd></div>
                <div class="shortcut-row"><span>Cerrar modal</span><kbd>Esc</kbd></div>
                <div class="shortcut-row"><span>Esta ayuda</span><kbd>?</kbd></div>
            </div>
            <div class="shortcut-group">
                <span class="shortcut-label">Editor Markdown</span>
                <div class="shortcut-row"><span>Negrita</span><code>**texto**</code></div>
                <div class="shortcut-row"><span>Cursiva</span><code>_texto_</code></div>
                <div class="shortcut-row"><span>Título</span><code># H1</code></div>
                <div class="shortcut-row"><span>Lista</span><code>- item</code></div>
                <div class="shortcut-row"><span>Checklist</span><code>- [ ] todo</code></div>
                <div class="shortcut-row"><span>Código</span><code>`código`</code></div>
            </div>
        </div>
    </div>
</div>

<!-- Modal de búsqueda global -->
<div class="search-modal" id="searchModal" role="dialog" aria-modal="true" hidden>
    <div class="search-box">
        <div class="search-input-wrap">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
            <input type="text" id="searchInput" placeholder="Buscar tareas, notas..." autocomplete="off">
            <kbd>ESC</kbd>
        </div>
        <div class="search-results" id="searchResults">
            <p class="search-empty">Escribe para buscar.</p>
        </div>
    </div>
</div>

<?php else: ?>
    <main class="auth-shell">
        <?php if (isset($_SESSION['message'])): ?>
            <div class="flash"><?= htmlspecialchars($_SESSION['message']) ?></div>
            <?php unset($_SESSION['message']); ?>
        <?php endif; ?>
        <?= $content ?? '' ?>
    </main>
<?php endif; ?>

<script src="/js/app.js" defer></script>
</body>
</html>
