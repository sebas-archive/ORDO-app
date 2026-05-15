<?php ob_start(); ?>

<section class="page-header">
    <h2>Editar Tarea</h2>
    <a href="/tasks" class="btn-sm">← Volver</a>
</section>

<form method="POST" action="/tasks/edit?id=<?= $task['id'] ?>" class="form-card">
    <label for="title">Título</label>
    <input type="text" name="title" id="title" required
           value="<?= htmlspecialchars($task['title']) ?>">

    <label for="description">Descripción</label>
    <textarea name="description" id="description" rows="4"><?= htmlspecialchars($task['description'] ?? '') ?></textarea>

    <div class="form-row">
        <div class="form-group">
            <label for="priority">Prioridad</label>
            <select name="priority" id="priority">
                <option value="low"     <?= $task['priority'] === 'low' ? 'selected' : '' ?>>Baja</option>
                <option value="medium"  <?= $task['priority'] === 'medium' ? 'selected' : '' ?>>Media</option>
                <option value="high"    <?= $task['priority'] === 'high' ? 'selected' : '' ?>>Alta</option>
            </select>
        </div>
        <div class="form-group">
            <label for="due_date">Fecha límite</label>
            <input type="date" name="due_date" id="due_date"
                   value="<?= $task['due_date'] ?? '' ?>">
        </div>
    </div>

    <label for="reminder_at">Recordatorio</label>
    <input type="datetime-local" name="reminder_at" id="reminder_at"
           value="<?= $task['reminder_at'] ? date('Y-m-d\TH:i', strtotime($task['reminder_at'])) : '' ?>">

    <?php if (!empty($labels)): ?>
        <label>Etiquetas</label>
        <div class="label-selector">
            <?php foreach ($labels as $l): ?>
                <label class="label-checkbox">
                    <input type="checkbox" name="labels[]" value="<?= $l['id'] ?>"
                           <?= in_array($l['id'], $taskLabels) ? 'checked' : '' ?>>
                    <span class="label-chip" style="background-color: <?= $l['color'] ?>20; color: <?= $l['color'] ?>; border-color: <?= $l['color'] ?>40;">
                        <span class="label-dot" style="background-color: <?= $l['color'] ?>"></span>
                        <?= htmlspecialchars($l['name']) ?>
                    </span>
                </label>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <button type="submit" class="btn">Actualizar</button>
</form>

<!-- Sub-tareas -->
<section class="subtasks-section">
    <h3>Sub-tareas</h3>

    <?php if (empty($subtasks)): ?>
        <p class="empty">Sin sub-tareas.</p>
    <?php else: ?>
        <ul class="subtask-list">
            <?php foreach ($subtasks as $sub): ?>
                <li class="<?= $sub['status'] === 'completed' ? 'is-completed' : '' ?>">
                    <form method="POST" action="/tasks/toggle?id=<?= $sub['id'] ?>" class="inline-form">
                        <input type="checkbox"
                               class="subtask-check"
                               onchange="this.form.submit()"
                               <?= $sub['status'] === 'completed' ? 'checked' : '' ?>>
                    </form>
                    <span><?= htmlspecialchars($sub['title']) ?></span>
                    <a href="/tasks/delete?id=<?= $sub['id'] ?>"
                       class="btn-icon"
                       onclick="return confirm('¿Eliminar sub-tarea?')"
                       title="Eliminar">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
                    </a>
                </li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>

    <form method="POST" action="/tasks/create" class="subtask-add">
        <input type="hidden" name="parent_id" value="<?= $task['id'] ?>">
        <input type="text" name="title" placeholder="+ Añadir sub-tarea..." required>
        <button type="submit" class="btn-sm">Añadir</button>
    </form>
</section>

<!-- Comentarios -->
<section class="comments-section">
    <h3>Comentarios</h3>

    <?php if (empty($comments)): ?>
        <p class="empty">Sin comentarios.</p>
    <?php else: ?>
        <ul class="comment-list">
            <?php foreach ($comments as $c): ?>
                <li>
                    <div class="comment-head">
                        <span class="avatar"><?= strtoupper(substr($c['user_name'] ?? '?', 0, 1)) ?></span>
                        <strong><?= htmlspecialchars($c['user_name'] ?? 'Anónimo') ?></strong>
                        <small><?= date('d/m/Y H:i', strtotime($c['created_at'])) ?></small>
                        <?php if ($c['user_id'] == $_SESSION['user_id']): ?>
                            <a href="/tasks/comment/delete?id=<?= $c['id'] ?>&task_id=<?= $task['id'] ?>"
                               class="btn-icon"
                               title="Eliminar"
                               onclick="return confirm('¿Eliminar comentario?')">
                                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
                            </a>
                        <?php endif; ?>
                    </div>
                    <p class="comment-body"><?= nl2br(htmlspecialchars($c['body'])) ?></p>
                </li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>

    <form method="POST" action="/tasks/comment" class="comment-add">
        <input type="hidden" name="task_id" value="<?= $task['id'] ?>">
        <textarea name="body" placeholder="Escribe un comentario..." rows="2" required></textarea>
        <button type="submit" class="btn-sm">Comentar</button>
    </form>
</section>

<?php $content = ob_get_clean(); ?>
<?php require_once __DIR__ . '/../layout.php'; ?>
