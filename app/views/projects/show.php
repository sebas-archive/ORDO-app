<?php ob_start(); ?>

<section class="page-header">
    <div class="project-header-info">
        <span class="project-header-emoji" style="background: <?= $project['color'] ?>20"><?= $project['emoji'] ?></span>
        <div>
            <h2><?= htmlspecialchars($project['name']) ?></h2>
            <p class="page-subtitle"><?= htmlspecialchars($project['description'] ?? '') ?></p>
        </div>
    </div>
    <div class="quick-actions">
        <a href="/projects/edit?id=<?= $project['id'] ?>" class="btn-sm">Editar</a>
        <a href="/projects/delete?id=<?= $project['id'] ?>" class="btn-sm btn-danger"
           onclick="return confirm('¿Eliminar proyecto?')">Eliminar</a>
    </div>
</section>

<div class="project-meta-row">
    <div class="project-stat">
        <span class="stat-mini-label">Estado</span>
        <span class="status <?= $project['status'] ?>"><?= $project['status'] ?></span>
    </div>
    <?php if ($project['deadline']): ?>
        <div class="project-stat">
            <span class="stat-mini-label">Deadline</span>
            <span>📅 <?= date('d/m/Y', strtotime($project['deadline'])) ?></span>
        </div>
    <?php endif; ?>
    <div class="project-stat">
        <span class="stat-mini-label">Progreso</span>
        <span><?= $progress ?>%</span>
    </div>
    <div class="project-stat">
        <span class="stat-mini-label">Tareas</span>
        <span><?= count($tasks) ?> total</span>
    </div>
</div>

<div class="progress-bar progress-bar-lg">
    <div class="progress-fill" style="width: <?= $progress ?>%; background: <?= $project['color'] ?>"></div>
</div>

<section class="project-tasks-section">
    <div class="page-header" style="margin-top: 1.5rem;">
        <h3>Tareas del proyecto</h3>
        <a href="/tasks/create?project_id=<?= $project['id'] ?>" class="btn-sm">+ Añadir tarea</a>
    </div>

    <?php if (empty($tasks)): ?>
        <p class="empty">No hay tareas vinculadas a este proyecto.</p>
    <?php else: ?>
        <ul class="project-task-list">
            <?php foreach ($tasks as $t): ?>
                <li class="project-task-item <?= $t['status'] === 'completed' ? 'is-done' : '' ?>">
                    <form method="POST" action="/tasks/toggle?id=<?= $t['id'] ?>" class="inline-form">
                        <input type="checkbox" onchange="this.form.submit()"
                               <?= $t['status'] === 'completed' ? 'checked' : '' ?>>
                    </form>
                    <a href="/tasks/edit?id=<?= $t['id'] ?>" class="project-task-title"><?= htmlspecialchars($t['title']) ?></a>
                    <span class="badge <?= $t['priority'] ?>"><?= $t['priority'] ?></span>
                    <?php if ($t['due_date']): ?>
                        <span class="project-task-date"><?= date('d/m', strtotime($t['due_date'])) ?></span>
                    <?php endif; ?>
                </li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>
</section>

<?php $content = ob_get_clean(); ?>
<?php require_once __DIR__ . '/../layout.php'; ?>
