<?php ob_start(); ?>

<section class="page-header">
    <h2>Tareas</h2>
    <a href="/tasks/create" class="btn">+ Nueva tarea</a>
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
                    <th>Prioridad</th>
                    <th>Estado</th>
                    <th>Vence</th>
                    <th>Recordatorio</th>
                    <th>Acciones</th>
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
                    <td><?= htmlspecialchars($task['title']) ?></td>
                    <td><span class="badge <?= $task['priority'] ?>"><?= $task['priority'] ?></span></td>
                    <td><span class="status <?= $task['status'] ?>"><?= $task['status'] ?></span></td>
                    <td><?= $task['due_date'] ? date('d/m/Y', strtotime($task['due_date'])) : '—' ?></td>
                    <td><?= $task['reminder_at'] ? date('d/m/Y H:i', strtotime($task['reminder_at'])) : '—' ?></td>
                    <td class="actions">
                        <a href="/tasks/edit?id=<?= $task['id'] ?>" class="btn-sm">Editar</a>
                        <a href="/tasks/delete?id=<?= $task['id'] ?>"
                           class="btn-sm btn-danger"
                           onclick="return confirm('¿Eliminar esta tarea?')">Eliminar</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>

<?php $content = ob_get_clean(); ?>
<?php require_once __DIR__ . '/../layout.php'; ?>
