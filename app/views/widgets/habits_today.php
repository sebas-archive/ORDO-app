<?php
/** @var array $data */
$habits = $data['habits'] ?? [];
?>
<?php if (empty($habits)): ?>
    <p class="widget-empty">No tienes hábitos. <a href="/habits/create">Crea uno</a>.</p>
<?php else: ?>
    <ul class="widget-habit-list">
        <?php foreach ($habits as $h): ?>
            <li class="<?= $h['logged_today']?'is-done':'' ?>">
                <form method="POST" action="/habits/toggle?id=<?= $h['id'] ?>" class="inline-form">
                    <input type="hidden" name="date" value="<?= date('Y-m-d') ?>">
                    <button class="widget-habit-toggle <?= $h['logged_today']?'is-done':'' ?>" type="submit">
                        <?php if ($h['logged_today']): ?>
                            <svg width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3.5"><polyline points="20 6 9 17 4 12"/></svg>
                        <?php endif; ?>
                    </button>
                </form>
                <span class="wh-emoji"><?= $h['emoji'] ?></span>
                <span class="wh-name"><?= htmlspecialchars($h['name']) ?></span>
                <span class="wh-streak">🔥 <?= $h['streak'] ?></span>
            </li>
        <?php endforeach; ?>
    </ul>
<?php endif; ?>
<a href="/habits" class="widget-footer-link">Ver todos →</a>
