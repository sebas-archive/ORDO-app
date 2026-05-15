<?php
/** @var array $data */
$notes = $data['recent_notes'] ?? [];
?>
<?php if (empty($notes)): ?>
    <p class="widget-empty">Sin notas. <a href="/notes/create">Crea una</a>.</p>
<?php else: ?>
    <ul class="widget-notes-list">
        <?php foreach ($notes as $n): ?>
            <li>
                <a href="/notes?id=<?= $n['id'] ?>">
                    <span class="wn-emoji"><?= $n['emoji'] ?: '📝' ?></span>
                    <span class="wn-title"><?= htmlspecialchars($n['title']) ?></span>
                    <span class="wn-date"><?= date('d/m', strtotime($n['updated_at'])) ?></span>
                </a>
            </li>
        <?php endforeach; ?>
    </ul>
<?php endif; ?>
<a href="/notes" class="widget-footer-link">Ver todas →</a>
