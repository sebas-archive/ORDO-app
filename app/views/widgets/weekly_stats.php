<?php
/** @var array $data */
$series = $data['weekly_stats'] ?? [];  // array de 7 días: ['label'=>'Lun','done'=>3,'total'=>5]
$maxVal = 1;
foreach ($series as $d) $maxVal = max($maxVal, $d['total'] ?? 0, $d['done'] ?? 0);
$weekDone = array_sum(array_column($series, 'done'));
?>
<div class="widget-weekly">
    <div class="ws-summary">
        <span><strong><?= $weekDone ?></strong> tareas completadas esta semana</span>
    </div>
    <div class="ws-chart">
        <?php foreach ($series as $d):
            $hPct = $maxVal > 0 ? round(($d['done'] / $maxVal) * 100) : 0;
        ?>
            <div class="ws-bar-col" title="<?= $d['done'] ?? 0 ?> completadas">
                <div class="ws-bar" style="height: <?= $hPct ?>%"></div>
                <span class="ws-bar-label"><?= $d['label'] ?></span>
            </div>
        <?php endforeach; ?>
    </div>
</div>
