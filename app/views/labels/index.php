<?php ob_start(); ?>

<section class="page-header">
    <h2>Etiquetas</h2>
    <a href="/labels/create" class="btn">+ Nueva etiqueta</a>
</section>

<?php if (empty($labels)): ?>
    <div class="empty-state">
        <p>No tienes etiquetas todavía.</p>
        <a href="/labels/create">Crea tu primera etiqueta</a>
    </div>
<?php else: ?>
    <div class="labels-grid">
        <?php foreach ($labels as $l): ?>
            <div class="label-row">
                <span class="label-chip" style="background-color: <?= htmlspecialchars($l['color']) ?>20; color: <?= htmlspecialchars($l['color']) ?>; border-color: <?= htmlspecialchars($l['color']) ?>40;">
                    <span class="label-dot" style="background-color: <?= htmlspecialchars($l['color']) ?>"></span>
                    <?= htmlspecialchars($l['name']) ?>
                </span>
                <a href="/labels/delete?id=<?= $l['id'] ?>"
                   class="btn-sm btn-danger"
                   onclick="return confirm('¿Eliminar etiqueta?')">Eliminar</a>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<?php $content = ob_get_clean(); ?>
<?php require_once __DIR__ . '/../layout.php'; ?>
