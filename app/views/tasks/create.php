<?php ob_start(); ?>

<section class="page-header">
    <h2>Nueva Tarea</h2>
    <a href="/tasks" class="btn-sm">← Volver</a>
</section>

<form method="POST" action="/tasks/create" class="form-card">
    <label for="title">Título</label>
    <input type="text" name="title" id="title" required autofocus>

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

    <?php if (!empty($labels)): ?>
        <label>Etiquetas</label>
        <div class="label-selector">
            <?php foreach ($labels as $l): ?>
                <label class="label-checkbox">
                    <input type="checkbox" name="labels[]" value="<?= $l['id'] ?>">
                    <span class="label-chip" style="background-color: <?= $l['color'] ?>20; color: <?= $l['color'] ?>; border-color: <?= $l['color'] ?>40;">
                        <span class="label-dot" style="background-color: <?= $l['color'] ?>"></span>
                        <?= htmlspecialchars($l['name']) ?>
                    </span>
                </label>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <button type="submit" class="btn">Guardar tarea</button>
</form>

<?php $content = ob_get_clean(); ?>
<?php require_once __DIR__ . '/../layout.php'; ?>
