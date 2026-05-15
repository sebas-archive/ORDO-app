<?php ob_start(); ?>

<section class="page-header">
    <h2>Nueva Etiqueta</h2>
</section>

<form method="POST" action="/labels/create" class="form-card">
    <label for="name">Nombre</label>
    <input type="text" name="name" id="name" required maxlength="50">

    <label for="color">Color</label>
    <div class="color-picker">
        <?php
        $palette = ['#3b82f6','#8b5cf6','#ef4444','#f59e0b','#10b981','#ec4899','#06b6d4','#6b7280'];
        foreach ($palette as $i => $hex): ?>
            <label class="color-option">
                <input type="radio" name="color" value="<?= $hex ?>" <?= $i === 0 ? 'checked' : '' ?>>
                <span style="background-color: <?= $hex ?>"></span>
            </label>
        <?php endforeach; ?>
    </div>

    <button type="submit" class="btn">Crear etiqueta</button>
</form>

<?php $content = ob_get_clean(); ?>
<?php require_once __DIR__ . '/../layout.php'; ?>
