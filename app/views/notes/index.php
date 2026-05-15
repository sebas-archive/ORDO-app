<?php
require_once __DIR__ . '/../../models/Markdown.php';
ob_start();
?>

<div class="notion-workspace">
    <!-- Lista lateral de notas -->
    <aside class="notes-sidebar">
        <div class="notes-sidebar-head">
            <span class="notes-sidebar-label">Notas</span>
            <a href="/notes/create" class="btn-icon" title="Nueva nota">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
            </a>
        </div>

        <?php if (empty($notes)): ?>
            <p class="notes-empty">Aún no tienes notas.</p>
        <?php else: ?>
            <ul class="notes-list">
                <?php foreach ($notes as $n): ?>
                    <li>
                        <a href="/notes?id=<?= $n['id'] ?>"
                           class="notes-list-item <?= ($activeNote && $activeNote['id'] == $n['id']) ? 'is-active' : '' ?>">
                            <span class="notes-list-emoji"><?= $n['emoji'] ?: '📝' ?></span>
                            <span class="notes-list-title"><?= htmlspecialchars($n['title']) ?></span>
                        </a>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
    </aside>

    <!-- Página activa -->
    <article class="notion-page">
        <?php if (!$activeNote): ?>
            <div class="notion-empty">
                <h2>Tus notas</h2>
                <p>Selecciona una nota en la izquierda o <a href="/notes/create">crea una nueva</a>.</p>
            </div>
        <?php else: ?>
            <header class="notion-page-head">
                <div class="notion-page-cover" style="background-color: <?= htmlspecialchars($activeNote['color']) ?>">
                </div>
                <div class="notion-page-emoji"><?= $activeNote['emoji'] ?: '📝' ?></div>
                <h1 class="notion-page-title"><?= htmlspecialchars($activeNote['title']) ?></h1>
                <div class="notion-page-meta">
                    <span>Actualizado el <?= date('d \d\e F Y · H:i', strtotime($activeNote['updated_at'])) ?></span>
                </div>
                <div class="notion-page-actions">
                    <a href="/notes/edit?id=<?= $activeNote['id'] ?>" class="btn-sm">
                        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                        Editar
                    </a>
                    <a href="/notes/delete?id=<?= $activeNote['id'] ?>"
                       class="btn-sm btn-danger"
                       onclick="return confirm('¿Eliminar nota?')">
                        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-2 14a2 2 0 0 1-2 2H9a2 2 0 0 1-2-2L5 6"/></svg>
                        Eliminar
                    </a>
                </div>
            </header>

            <div class="notion-page-body">
                <?php if (trim($activeNote['content'] ?? '') === ''): ?>
                    <p class="notion-placeholder">Esta nota está vacía. <a href="/notes/edit?id=<?= $activeNote['id'] ?>">Comienza a escribir</a>.</p>
                <?php else: ?>
                    <?= Markdown::toHtml($activeNote['content']) ?>
                <?php endif; ?>
            </div>
        <?php endif; ?>
    </article>
</div>

<?php $content = ob_get_clean(); ?>
<?php require_once __DIR__ . '/../layout.php'; ?>
