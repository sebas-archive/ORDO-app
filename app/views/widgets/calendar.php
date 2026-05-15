<?php
/** @var array $data */
$year  = (int) date('Y');
$month = (int) date('n');
$today = (int) date('j');
$byDay = $data['calendar_tasks'] ?? [];

$firstDay     = mktime(0,0,0,$month,1,$year);
$daysInMonth  = (int) date('t', $firstDay);
$startWeekday = (int) date('N', $firstDay);
$months = ['Enero','Febrero','Marzo','Abril','Mayo','Junio','Julio','Agosto','Septiembre','Octubre','Noviembre','Diciembre'];
?>
<div class="widget-cal-head">
    <strong><?= $months[$month-1] ?> <?= $year ?></strong>
</div>
<div class="widget-cal">
    <?php foreach (['L','M','X','J','V','S','D'] as $d): ?>
        <span class="wc-dow"><?= $d ?></span>
    <?php endforeach; ?>
    <?php for ($i = 1; $i < $startWeekday; $i++) echo '<span class="wc-cell is-empty"></span>'; ?>
    <?php for ($d = 1; $d <= $daysInMonth; $d++):
        $isToday = ($d === $today);
        $hasTasks = isset($byDay[$d]) && count($byDay[$d]) > 0;
    ?>
        <a href="/tasks/calendar?y=<?= $year ?>&m=<?= $month ?>"
           class="wc-cell <?= $isToday?'is-today':'' ?> <?= $hasTasks?'has-tasks':'' ?>"
           title="<?= $hasTasks ? count($byDay[$d]).' tareas' : '' ?>">
            <?= $d ?>
            <?php if ($hasTasks): ?><span class="wc-dot"></span><?php endif; ?>
        </a>
    <?php endfor; ?>
</div>
