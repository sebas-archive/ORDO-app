<?php
require_once __DIR__ . '/../../models/Markdown.php';
ob_start();
?>

<section class="page-header">
    <h2>Mis Notas</h2>
    <a href="/notes/create" class="btn">+ Nueva nota</a>
</section>

<?php if (empty($notes)): ?>
    <div class="empty-state">
        <p>No tienes notas todavía.</p>
        <a href="/notes/create">Crea tu primera nota</a>
    </div>
<?php else: ?>
    <div class="notes-grid">
        <?php foreach ($notes as $note): ?>
        <article class="note-card" style="background-color: <?= htmlspecialchars($note['color']) ?>">
            <h3><?= htmlspecialchars($note['title']) ?></h3>
            <div class="note-content"><?= Markdown::toHtml($note['content'] ?? '') ?></div>
            <footer class="note-footer">
                <small><?= date('d/m/Y H:i', strtotime($note['updated_at'])) ?></small>
                <div class="actions">
                    <a href="/notes/edit?id=<?= $note['id'] ?>" class="btn-sm">Editar</a>
                    <a href="/notes/delete?id=<?= $note['id'] ?>"
                       class="btn-sm btn-danger"
                       onclick="return confirm('¿Eliminar?')">×</a>
                </div>
            </footer>
        </article>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<?php $content = ob_get_clean(); ?>
<?php require_once __DIR__ . '/../layout.php'; ?>
