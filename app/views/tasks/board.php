<?php ob_start(); ?>

<section class="page-header">
    <h2>Tareas</h2>
    <div class="view-switcher">
        <a href="/tasks" class="view-btn">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="8" y1="6" x2="21" y2="6"/><line x1="8" y1="12" x2="21" y2="12"/><line x1="8" y1="18" x2="21" y2="18"/></svg>
            <span>Lista</span>
        </a>
        <a href="/tasks/board" class="view-btn is-active">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="6" height="18"/><rect x="10" y="3" width="6" height="12"/><rect x="17" y="3" width="4" height="8"/></svg>
            <span>Kanban</span>
        </a>
        <a href="/tasks/calendar" class="view-btn">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
            <span>Calendario</span>
        </a>
        <a href="/tasks/create" class="btn">+ Nueva</a>
    </div>
</section>

<div class="kanban" id="kanban">
    <?php
    $statusLabels = [
        'pending'     => ['title' => 'Por hacer',  'color' => '#f59e0b'],
        'in_progress' => ['title' => 'En progreso','color' => '#3b82f6'],
        'completed'   => ['title' => 'Completadas','color' => '#10b981'],
    ];
    ?>

    <?php foreach ($statusLabels as $status => $info): ?>
    <div class="kanban-column" data-status="<?= $status ?>">
        <header class="kanban-col-header">
            <span class="kanban-col-dot" style="background-color: <?= $info['color'] ?>"></span>
            <h3><?= $info['title'] ?></h3>
            <span class="kanban-count"><?= count($groups[$status] ?? []) ?></span>
        </header>

        <div class="kanban-list" data-status="<?= $status ?>">
            <?php foreach ($groups[$status] ?? [] as $task): ?>
                <article class="kanban-card" draggable="true" data-id="<?= $task['id'] ?>">
                    <div class="kanban-card-priority pr-<?= $task['priority'] ?>"></div>
                    <a href="/tasks/edit?id=<?= $task['id'] ?>" class="kanban-card-link">
                        <h4><?= htmlspecialchars($task['title']) ?></h4>
                        <?php if (!empty($task['labels'])): ?>
                            <div class="label-chips">
                                <?php foreach ($task['labels'] as $l): ?>
                                    <span class="label-chip" style="background-color: <?= $l['color'] ?>20; color: <?= $l['color'] ?>;">
                                        <?= htmlspecialchars($l['name']) ?>
                                    </span>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                        <footer class="kanban-card-foot">
                            <span class="badge <?= $task['priority'] ?>"><?= $task['priority'] ?></span>
                            <?php if ($task['due_date']): ?>
                                <span class="kanban-card-date">📅 <?= date('d M', strtotime($task['due_date'])) ?></span>
                            <?php endif; ?>
                        </footer>
                    </a>
                </article>
            <?php endforeach; ?>

            <?php if (empty($groups[$status])): ?>
                <p class="kanban-empty">Arrastra tareas aquí</p>
            <?php endif; ?>
        </div>
    </div>
    <?php endforeach; ?>
</div>

<?php $content = ob_get_clean(); ?>
<?php require_once __DIR__ . '/../layout.php'; ?>
