<?php ob_start(); ?>

<section class="page-header">
    <div>
        <h2>Plantillas</h2>
        <p class="page-subtitle">Comienza más rápido con plantillas predefinidas</p>
    </div>
</section>

<div class="templates-grid">
    <?php foreach ($templates as $key => $tpl): ?>
        <article class="template-card">
            <div class="template-cover" style="background-color: <?= $tpl['color'] ?>">
                <span class="template-icon"><?= $tpl['icon'] ?></span>
            </div>
            <div class="template-body">
                <h3><?= htmlspecialchars($tpl['title']) ?></h3>
                <p><?= htmlspecialchars($tpl['desc']) ?></p>
            </div>
            <footer class="template-foot">
                <a href="/templates/use?id=<?= $key ?>" class="btn-sm">Usar plantilla</a>
            </footer>
        </article>
    <?php endforeach; ?>
</div>

<?php $content = ob_get_clean(); ?>
<?php require_once __DIR__ . '/../layout.php'; ?>
