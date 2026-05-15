<?php ob_start(); ?>

<section class="page-header">
    <div>
        <h2>Proyectos</h2>
        <p class="page-subtitle">Agrupa tareas en iniciativas más grandes</p>
    </div>
    <a href="/projects/create" class="btn">+ Nuevo proyecto</a>
</section>

<?php if (empty($projects)): ?>
    <div class="empty-state">
        <p>Aún no tienes proyectos.</p>
        <a href="/projects/create">Crea tu primer proyecto</a>
    </div>
<?php else: ?>
    <div class="projects-grid">
        <?php foreach ($projects as $p):
            $progress = ($p['task_count'] > 0)
                ? (int) round(($p['done_count'] / $p['task_count']) * 100)
                : 0;
        ?>
            <a href="/projects/show?id=<?= $p['id'] ?>" class="project-card status-<?= $p['status'] ?>">
                <div class="project-card-head">
                    <span class="project-emoji" style="background: <?= $p['color'] ?>20"><?= $p['emoji'] ?: '📁' ?></span>
                    <span class="status <?= $p['status'] ?>"><?= $p['status'] ?></span>
                </div>
                <h3><?= htmlspecialchars($p['name']) ?></h3>
                <?php if (!empty($p['description'])): ?>
                    <p class="project-desc"><?= htmlspecialchars($p['description']) ?></p>
                <?php endif; ?>
                <div class="project-progress">
                    <div class="progress-bar">
                        <div class="progress-fill" style="width: <?= $progress ?>%; background: <?= $p['color'] ?>"></div>
                    </div>
                    <span class="progress-label"><?= $p['done_count'] ?>/<?= $p['task_count'] ?> · <?= $progress ?>%</span>
                </div>
                <?php if ($p['deadline']): ?>
                    <div class="project-deadline">📅 <?= date('d/m/Y', strtotime($p['deadline'])) ?></div>
                <?php endif; ?>
            </a>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<?php $content = ob_get_clean(); ?>
<?php require_once __DIR__ . '/../layout.php'; ?>
