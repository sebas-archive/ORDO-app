<?php ob_start(); ?>

<section class="page-header">
    <div>
        <h2>Metas</h2>
        <p class="page-subtitle">Anuales, trimestrales, mensuales y semanales</p>
    </div>
    <a href="/goals/create" class="btn">+ Nueva meta</a>
</section>

<?php
$levelLabels = [
    'yearly'    => ['title' => 'Anuales',     'icon' => '🌟'],
    'quarterly' => ['title' => 'Trimestrales','icon' => '🚀'],
    'monthly'   => ['title' => 'Mensuales',   'icon' => '📅'],
    'weekly'    => ['title' => 'Semanales',   'icon' => '⚡'],
];
$hasAny = array_reduce($groups, fn($a, $g) => $a + count($g), 0) > 0;
?>

<?php if (!$hasAny): ?>
    <div class="empty-state">
        <p>Aún no tienes metas definidas.</p>
        <a href="/goals/create">Define tu primera meta</a>
    </div>
<?php else: ?>
    <?php foreach ($levelLabels as $key => $info): if (empty($groups[$key])) continue; ?>
        <section class="goals-section">
            <h3 class="goals-section-title">
                <span><?= $info['icon'] ?></span>
                <?= $info['title'] ?>
                <span class="goals-count"><?= count($groups[$key]) ?></span>
            </h3>

            <div class="goals-grid">
                <?php foreach ($groups[$key] as $g): ?>
                    <article class="goal-card <?= $g['status']==='done' ? 'is-done' : '' ?>">
                        <header class="goal-head">
                            <span class="goal-emoji" style="background: <?= $g['color'] ?>20"><?= $g['emoji'] ?></span>
                            <div class="goal-info">
                                <h4><?= htmlspecialchars($g['title']) ?></h4>
                                <?php if (!empty($g['deadline'])): ?>
                                    <small>📅 <?= date('d/m/Y', strtotime($g['deadline'])) ?></small>
                                <?php endif; ?>
                            </div>
                            <span class="status <?= $g['status'] ?>"><?= $g['status'] ?></span>
                        </header>

                        <?php if (!empty($g['description'])): ?>
                            <p class="goal-desc"><?= htmlspecialchars($g['description']) ?></p>
                        <?php endif; ?>

                        <div class="goal-progress">
                            <div class="progress-bar progress-bar-lg">
                                <div class="progress-fill" style="width: <?= $g['progress'] ?>%; background: <?= $g['color'] ?>"></div>
                            </div>
                            <strong class="goal-progress-label"><?= $g['progress'] ?>%</strong>
                        </div>

                        <footer class="goal-footer">
                            <div class="goal-bump">
                                <a href="/goals/bump?id=<?= $g['id'] ?>&d=-10" class="btn-icon" title="-10%">−</a>
                                <a href="/goals/bump?id=<?= $g['id'] ?>&d=10"  class="btn-icon" title="+10%">+</a>
                            </div>
                            <div class="goal-actions">
                                <a href="/goals/edit?id=<?= $g['id'] ?>" class="btn-sm">Editar</a>
                                <a href="/goals/delete?id=<?= $g['id'] ?>" class="btn-sm btn-danger"
                                   onclick="return confirm('¿Eliminar?')">×</a>
                            </div>
                        </footer>
                    </article>
                <?php endforeach; ?>
            </div>
        </section>
    <?php endforeach; ?>
<?php endif; ?>

<?php $content = ob_get_clean(); ?>
<?php require_once __DIR__ . '/../layout.php'; ?>
