<?php ob_start(); ?>

<section class="page-header">
    <h2>Editar Nota</h2>
</section>

<form method="POST" action="/notes/edit?id=<?= $note['id'] ?>" class="card form-card">
    <label for="title">Título</label>
    <input type="text" name="title" id="title" required
           value="<?= htmlspecialchars($note['title']) ?>">

    <label for="content">Contenido</label>
    <textarea name="content" id="content" rows="8"><?= htmlspecialchars($note['content'] ?? '') ?></textarea>

    <label for="color">Color</label>
    <div class="color-picker">
        <?php
        $colors = [
            '#fef9c3' => 'Amarillo',
            '#dbeafe' => 'Azul',
            '#dcfce7' => 'Verde',
            '#fce7f3' => 'Rosa',
            '#f3e8ff' => 'Morado',
            '#ffedd5' => 'Naranja',
            '#e5e7eb' => 'Gris',
        ];
        foreach ($colors as $hex => $name): ?>
            <label class="color-option" title="<?= $name ?>">
                <input type="radio" name="color" value="<?= $hex ?>"
                       <?= $note['color'] === $hex ? 'checked' : '' ?>>
                <span style="background-color: <?= $hex ?>"></span>
            </label>
        <?php endforeach; ?>
    </div>

    <button type="submit" class="btn">Actualizar nota</button>
</form>

<?php $content = ob_get_clean(); ?>
<?php require_once __DIR__ . '/../layout.php'; ?>
