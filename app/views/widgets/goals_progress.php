<?php
/** @var array $data */
$goals = $data['goals'] ?? [];
?>
<?php if (empty($goals)): ?>
    <p class="widget-empty">No tienes metas. <a href="/goals/create">Define una</a>.</p>
<?php else: ?>
    <ul class="widget-goals-list">
        <?php foreach ($goals as $g): ?>
            <li>
                <div class="wg-head">
                    <span><?= $g['emoji'] ?> <?= htmlspecialchars($g['title']) ?></span>
                    <strong><?= $g['progress'] ?>%</strong>
                </div>
                <div class="progress-bar">
                    <div class="progress-fill" style="width: <?= $g['progress'] ?>%; background: <?= $g['color'] ?>"></div>
                </div>
            </li>
        <?php endforeach; ?>
    </ul>
<?php endif; ?>
<a href="/goals" class="widget-footer-link">Ver todas →</a>
