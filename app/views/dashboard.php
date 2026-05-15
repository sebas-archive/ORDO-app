<?php ob_start(); ?>

<section class="dashboard">
    <h2>Hola, <?= htmlspecialchars($_SESSION['user_name']) ?></h2>
    <p>Tu espacio de trabajo</p>

    <div class="stats">
        <div class="stat-card pending">
            <span class="stat-number"><?= $taskCounts['pending'] ?></span>
            <span class="stat-label">Pendientes</span>
        </div>
        <div class="stat-card progress">
            <span class="stat-number"><?= $taskCounts['in_progress'] ?></span>
            <span class="stat-label">En progreso</span>
        </div>
        <div class="stat-card completed">
            <span class="stat-number"><?= $taskCounts['completed'] ?></span>
            <span class="stat-label">Completadas</span>
        </div>
        <div class="stat-card notes">
            <span class="stat-number"><?= $noteCount ?></span>
            <span class="stat-label">Notas</span>
        </div>
    </div>

    <div class="dashboard-grid">
        <article class="card">
            <h3>Recordatorios próximos</h3>
            <?php if (empty($reminders)): ?>
                <p class="empty">No hay recordatorios.</p>
            <?php else: ?>
                <ul class="reminder-list">
                    <?php foreach ($reminders as $r): ?>
                        <li>
                            <strong><?= htmlspecialchars($r['title']) ?></strong>
                            <span><?= date('d/m/Y H:i', strtotime($r['reminder_at'])) ?></span>
                        </li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>
        </article>

        <article class="card">
            <h3>Tareas recientes</h3>
            <?php if (empty($recentTasks)): ?>
                <p class="empty">No hay tareas aún. <a href="/tasks/create">Crea una</a>.</p>
            <?php else: ?>
                <ul class="task-list">
                    <?php foreach ($recentTasks as $t): ?>
                        <li class="<?= $t['status'] ?>">
                            <?= htmlspecialchars($t['title']) ?>
                            <span class="badge <?= $t['priority'] ?>"><?= $t['priority'] ?></span>
                        </li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>
        </article>
    </div>

    <div class="quick-actions">
        <a href="/tasks/create" class="btn">+ Nueva tarea</a>
        <a href="/notes/create" class="btn">+ Nueva nota</a>
    </div>
</section>

<?php $content = ob_get_clean(); ?>
<?php require_once __DIR__ . '/layout.php'; ?>
