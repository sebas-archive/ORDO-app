<?php
/** @var array $data */
$activities = $data['activities'] ?? [];
$icons = ['created'=>'➕','updated'=>'✏️','deleted'=>'🗑️','status_changed'=>'🔁','commented'=>'💬'];
?>
<?php if (empty($activities)): ?>
    <p class="widget-empty">Sin actividad aún.</p>
<?php else: ?>
    <ul class="widget-activity-list">
        <?php foreach ($activities as $a): ?>
            <li>
                <span class="wa-icon"><?= $icons[$a['action']] ?? '•' ?></span>
                <span class="wa-text">
                    <strong><?= ucfirst(str_replace('_',' ',$a['action'])) ?></strong>
                    <em><?= htmlspecialchars($a['entity_type']) ?></em>
                    <?php if ($a['detail']): ?>— <?= htmlspecialchars($a['detail']) ?><?php endif; ?>
                </span>
                <small><?= date('d/m H:i', strtotime($a['created_at'])) ?></small>
            </li>
        <?php endforeach; ?>
    </ul>
<?php endif; ?>
