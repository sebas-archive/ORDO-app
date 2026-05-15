<?php
/** @var array $widget */
/** @var array $data */
$counts  = $data['task_counts']  ?? ['pending'=>0,'in_progress'=>0,'completed'=>0];
$notes   = $data['note_count']   ?? 0;
$projs   = $data['project_count']?? 0;
$habits  = $data['habits_today_done'] ?? [0,0];
?>
<div class="widget-stat-row">
    <div class="widget-stat">
        <span class="widget-stat-num"><?= $counts['pending'] ?></span>
        <span class="widget-stat-label">Pendientes</span>
    </div>
    <div class="widget-stat">
        <span class="widget-stat-num" style="color: var(--info);"><?= $counts['in_progress'] ?></span>
        <span class="widget-stat-label">En progreso</span>
    </div>
    <div class="widget-stat">
        <span class="widget-stat-num" style="color: var(--success);"><?= $counts['completed'] ?></span>
        <span class="widget-stat-label">Completadas</span>
    </div>
    <div class="widget-stat">
        <span class="widget-stat-num" style="color: var(--purple);"><?= $projs ?></span>
        <span class="widget-stat-label">Proyectos</span>
    </div>
    <div class="widget-stat">
        <span class="widget-stat-num" style="color: var(--warning);"><?= $notes ?></span>
        <span class="widget-stat-label">Notas</span>
    </div>
    <div class="widget-stat">
        <span class="widget-stat-num" style="color: var(--accent);"><?= $habits[0] ?>/<?= $habits[1] ?></span>
        <span class="widget-stat-label">Hábitos hoy</span>
    </div>
</div>
