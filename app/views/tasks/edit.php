<?php ob_start(); ?>

<section class="page-header">
    <h2>Editar Tarea</h2>
</section>

<form method="POST" action="/tasks/edit?id=<?= $task['id'] ?>" class="card form-card">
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

    <button type="submit" class="btn">Actualizar tarea</button>
</form>

<?php $content = ob_get_clean(); ?>
<?php require_once __DIR__ . '/../layout.php'; ?>
