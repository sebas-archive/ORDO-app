<?php
ob_start();

$months = ['Enero','Febrero','Marzo','Abril','Mayo','Junio','Julio','Agosto','Septiembre','Octubre','Noviembre','Diciembre'];
$prevM = $month - 1; $prevY = $year; if ($prevM < 1) { $prevM = 12; $prevY--; }
$nextM = $month + 1; $nextY = $year; if ($nextM > 12) { $nextM = 1; $nextY++; }

$firstDay   = mktime(0,0,0,$month,1,$year);
$daysInMonth = (int) date('t', $firstDay);
$startWeekday = (int) date('N', $firstDay); // 1 (lun) .. 7 (dom)
?>

<section class="page-header">
    <h2>Tareas</h2>
    <div class="view-switcher">
        <a href="/tasks" class="view-btn">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="8" y1="6" x2="21" y2="6"/><line x1="8" y1="12" x2="21" y2="12"/><line x1="8" y1="18" x2="21" y2="18"/></svg>
            <span>Lista</span>
        </a>
        <a href="/tasks/board" class="view-btn">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="6" height="18"/><rect x="10" y="3" width="6" height="12"/><rect x="17" y="3" width="4" height="8"/></svg>
            <span>Kanban</span>
        </a>
        <a href="/tasks/calendar" class="view-btn is-active">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
            <span>Calendario</span>
        </a>
        <a href="/tasks/create" class="btn">+ Nueva</a>
    </div>
</section>

<div class="calendar-header">
    <h3><?= $months[$month-1] ?> <?= $year ?></h3>
    <div class="calendar-nav">
        <a href="/tasks/calendar?y=<?= $prevY ?>&m=<?= $prevM ?>" class="btn-sm">← Anterior</a>
        <a href="/tasks/calendar" class="btn-sm">Hoy</a>
        <a href="/tasks/calendar?y=<?= $nextY ?>&m=<?= $nextM ?>" class="btn-sm">Siguiente →</a>
    </div>
</div>

<div class="calendar">
    <?php foreach (['Lun','Mar','Mié','Jue','Vie','Sáb','Dom'] as $d): ?>
        <div class="calendar-dow"><?= $d ?></div>
    <?php endforeach; ?>

    <?php
    // Rellenar días vacíos antes del 1
    for ($i = 1; $i < $startWeekday; $i++) echo '<div class="calendar-cell is-empty"></div>';

    $today = date('Y-n-j');
    for ($d = 1; $d <= $daysInMonth; $d++):
        $isToday = ($today === "$year-$month-$d");
        $cellTasks = $byDay[$d] ?? [];
    ?>
        <div class="calendar-cell <?= $isToday ? 'is-today' : '' ?>">
            <span class="calendar-day"><?= $d ?></span>
            <?php foreach ($cellTasks as $t): ?>
                <a href="/tasks/edit?id=<?= $t['id'] ?>"
                   class="calendar-task <?= $t['status'] ?> pr-<?= $t['priority'] ?>"
                   title="<?= htmlspecialchars($t['title']) ?>">
                    <?= htmlspecialchars($t['title']) ?>
                </a>
            <?php endforeach; ?>
        </div>
    <?php endfor; ?>
</div>

<?php $content = ob_get_clean(); ?>
<?php require_once __DIR__ . '/../layout.php'; ?>
