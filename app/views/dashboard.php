<?php ob_start();
$hour = (int) date('G');
$greeting = $hour < 12 ? 'Buenos días' : ($hour < 19 ? 'Buenas tardes' : 'Buenas noches');
$fmt = fn($n) => number_format($n, 0, ',', '.');
?>

<section class="dashboard">
    <header class="dashboard-greeting">
        <div>
            <h2><?= $greeting ?>, <?= htmlspecialchars($_SESSION['user_name']) ?></h2>
            <p><?= ucfirst(strftime('%A')) ?? date('l') ?> · <?= date('d/m/Y') ?></p>
        </div>
        <div class="quick-actions">
            <a href="/tasks/create" class="btn-sm">+ Tarea</a>
            <a href="/notes/create" class="btn-sm">+ Nota</a>
            <a href="/habits/create" class="btn-sm">+ Hábito</a>
            <a href="/finance/create" class="btn-sm">+ Gasto</a>
        </div>
    </header>

    <!-- Stats globales -->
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
            <span class="stat-number"><?= $projectCount ?></span>
            <span class="stat-label">Proyectos</span>
        </div>
    </div>

    <div class="dashboard-grid">
        <!-- Hábitos del día -->
        <article class="card">
            <h3>Hábitos de hoy</h3>
            <?php if (empty($habits)): ?>
                <p class="empty">No tienes hábitos. <a href="/habits/create">Crea uno</a>.</p>
            <?php else: ?>
                <ul class="dash-habit-list">
                    <?php foreach (array_slice($habits, 0, 5) as $h): ?>
                        <li class="<?= $h['logged_today']?'is-done':'' ?>">
                            <form method="POST" action="/habits/toggle?id=<?= $h['id'] ?>" class="inline-form">
                                <input type="hidden" name="date" value="<?= date('Y-m-d') ?>">
                                <button class="habit-toggle-btn <?= $h['logged_today']?'is-done':'' ?>" type="submit" style="width:24px;height:24px;border-width:1.5px;">
                                    <?php if ($h['logged_today']): ?>
                                        <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><polyline points="20 6 9 17 4 12"/></svg>
                                    <?php endif; ?>
                                </button>
                            </form>
                            <span class="dash-habit-emoji"><?= $h['emoji'] ?></span>
                            <span class="dash-habit-name"><?= htmlspecialchars($h['name']) ?></span>
                            <span class="dash-habit-streak">🔥 <?= $h['streak'] ?></span>
                        </li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>
        </article>

        <!-- Recordatorios -->
        <article class="card">
            <h3>Próximos recordatorios</h3>
            <?php if (empty($reminders)): ?>
                <p class="empty">No hay. <a href="/reminders/create">Programa uno</a>.</p>
            <?php else: ?>
                <ul class="reminder-list">
                    <?php foreach ($reminders as $r): ?>
                        <li>
                            <a href="/reminders/edit?id=<?= $r['id'] ?>"><strong><?= htmlspecialchars($r['title']) ?></strong></a>
                            <span>🔔 <?= date('d/m H:i', strtotime($r['remind_at'])) ?></span>
                        </li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>
        </article>

        <!-- Resumen finanzas -->
        <article class="card">
            <h3>Finanzas del mes</h3>
            <div class="dash-finance">
                <div class="dash-finance-row">
                    <span class="cat-name">💰 Ingresos</span>
                    <strong style="color: var(--success);">$<?= $fmt($finance['income']) ?></strong>
                </div>
                <div class="dash-finance-row">
                    <span class="cat-name">💸 Gastos</span>
                    <strong style="color: var(--danger);">$<?= $fmt($finance['expense']) ?></strong>
                </div>
                <hr style="border:none; border-top:1px solid var(--border); margin:.5rem 0;">
                <div class="dash-finance-row">
                    <span class="cat-name"><strong>Balance</strong></span>
                    <strong style="color: <?= $finance['balance']>=0?'var(--success)':'var(--danger)' ?>; font-size:1.05rem;">
                        <?= $finance['balance']>=0?'+':'-' ?>$<?= $fmt(abs($finance['balance'])) ?>
                    </strong>
                </div>
            </div>
        </article>

        <!-- Tareas recientes -->
        <article class="card">
            <h3>Tareas recientes</h3>
            <?php if (empty($recentTasks)): ?>
                <p class="empty">No tienes tareas. <a href="/tasks/create">Crea una</a>.</p>
            <?php else: ?>
                <ul class="task-list">
                    <?php foreach ($recentTasks as $t): ?>
                        <li class="<?= $t['status'] ?>">
                            <a href="/tasks/edit?id=<?= $t['id'] ?>" style="text-decoration:none;color:inherit;flex:1;">
                                <?= htmlspecialchars($t['title']) ?>
                            </a>
                            <span class="badge <?= $t['priority'] ?>"><?= $t['priority'] ?></span>
                        </li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>
        </article>
    </div>

    <!-- Actividad reciente -->
    <article class="card" style="margin-top: 1.25rem;">
        <h3>Actividad reciente</h3>
        <?php if (empty($activities)): ?>
            <p class="empty">Sin actividad aún.</p>
        <?php else: ?>
            <ul class="activity-list">
                <?php
                $icons = ['created'=>'➕','updated'=>'✏️','deleted'=>'🗑️','status_changed'=>'🔁','commented'=>'💬'];
                foreach ($activities as $a): ?>
                    <li>
                        <span class="activity-icon"><?= $icons[$a['action']] ?? '•' ?></span>
                        <span class="activity-text">
                            <strong><?= ucfirst(str_replace('_',' ', $a['action'])) ?></strong>
                            <em><?= htmlspecialchars($a['entity_type']) ?></em>
                            <?php if ($a['detail']): ?>— <?= htmlspecialchars($a['detail']) ?><?php endif; ?>
                        </span>
                        <small><?= date('d/m H:i', strtotime($a['created_at'])) ?></small>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
    </article>
</section>

<?php $content = ob_get_clean(); ?>
<?php require_once __DIR__ . '/layout.php'; ?>
