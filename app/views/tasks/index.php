<?php ob_start(); ?>

<section class="page-header">
    <h2>Tareas</h2>
    <div class="view-switcher">
        <a href="/tasks" class="view-btn is-active" title="Lista">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="8" y1="6" x2="21" y2="6"/><line x1="8" y1="12" x2="21" y2="12"/><line x1="8" y1="18" x2="21" y2="18"/><line x1="3" y1="6" x2="3.01" y2="6"/><line x1="3" y1="12" x2="3.01" y2="12"/><line x1="3" y1="18" x2="3.01" y2="18"/></svg>
            <span>Lista</span>
        </a>
        <a href="/tasks/board" class="view-btn" title="Kanban">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="6" height="18"/><rect x="10" y="3" width="6" height="12"/><rect x="17" y="3" width="4" height="8"/></svg>
            <span>Kanban</span>
        </a>
        <a href="/tasks/calendar" class="view-btn" title="Calendario">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
            <span>Calendario</span>
        </a>
        <a href="/tasks/create" class="btn">+ Nueva</a>
    </div>
</section>

<?php if (empty($tasks)): ?>
    <div class="empty-state">
        <p>No tienes tareas todavía.</p>
        <a href="/tasks/create">Crea tu primera tarea</a>
    </div>
<?php else: ?>
    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th></th>
                    <th>Título</th>
                    <th>Etiquetas</th>
                    <th>Prioridad</th>
                    <th>Estado</th>
                    <th>Vence</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($tasks as $task): ?>
                <tr class="<?= $task['status'] === 'completed' ? 'row-completed' : '' ?>">
                    <td>
                        <form method="POST" action="/tasks/toggle?id=<?= $task['id'] ?>" class="inline-form">
                            <input type="checkbox"
                                   onchange="this.form.submit()"
                                   <?= $task['status'] === 'completed' ? 'checked' : '' ?>>
                        </form>
                    </td>
                    <td>
                        <div class="task-title-cell">
                            <span><?= htmlspecialchars($task['title']) ?></span>
                            <?php if (!empty($task['subtasks_count'])): ?>
                                <span class="subtask-pill"><?= $task['subtasks_count'] ?> sub</span>
                            <?php endif; ?>
                        </div>
                    </td>
                    <td>
                        <?php if (!empty($task['labels'])): ?>
                            <div class="label-chips">
                                <?php foreach ($task['labels'] as $l): ?>
                                    <span class="label-chip" style="background-color: <?= $l['color'] ?>20; color: <?= $l['color'] ?>;">
                                        <?= htmlspecialchars($l['name']) ?>
                                    </span>
                                <?php endforeach; ?>
                            </div>
                        <?php else: ?>
                            <span class="empty">—</span>
                        <?php endif; ?>
                    </td>
                    <td><span class="badge <?= $task['priority'] ?>"><?= $task['priority'] ?></span></td>
                    <td><span class="status <?= $task['status'] ?>"><?= str_replace('_', ' ', $task['status']) ?></span></td>
                    <td><?= $task['due_date'] ? date('d/m', strtotime($task['due_date'])) : '—' ?></td>
                    <td class="actions">
                        <a href="/tasks/edit?id=<?= $task['id'] ?>" class="btn-sm">Editar</a>
                        <a href="/tasks/delete?id=<?= $task['id'] ?>"
                           class="btn-sm btn-danger"
                           onclick="return confirm('¿Eliminar?')">×</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>

<?php $content = ob_get_clean(); ?>
<?php require_once __DIR__ . '/../layout.php'; ?>
