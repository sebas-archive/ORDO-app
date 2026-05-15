<?php ob_start(); ?>

<section class="page-header">
    <h2>Nueva Tarea</h2>
</section>

<form method="POST" action="/tasks/create" class="card form-card">
    <label for="title">Título</label>
    <input type="text" name="title" id="title" required>

    <label for="description">Descripción</label>
    <textarea name="description" id="description" rows="4"></textarea>

    <div class="form-row">
        <div class="form-group">
            <label for="priority">Prioridad</label>
            <select name="priority" id="priority">
                <option value="low">Baja</option>
                <option value="medium" selected>Media</option>
                <option value="high">Alta</option>
            </select>
        </div>
        <div class="form-group">
            <label for="due_date">Fecha límite</label>
            <input type="date" name="due_date" id="due_date">
        </div>
    </div>

    <label for="reminder_at">Recordatorio</label>
    <input type="datetime-local" name="reminder_at" id="reminder_at">

    <button type="submit" class="btn">Guardar tarea</button>
</form>

<?php $content = ob_get_clean(); ?>
<?php require_once __DIR__ . '/../layout.php'; ?>
