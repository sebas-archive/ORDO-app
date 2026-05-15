<?php ob_start(); ?>

<section class="page-header">
    <h2>Editar Nota</h2>
    <a href="/notes" class="btn-sm">← Volver</a>
</section>

<form method="POST" action="/notes/edit?id=<?= $note['id'] ?>" class="form-card">
    <label for="title">Título</label>
    <input type="text" name="title" id="title" required
           value="<?= htmlspecialchars($note['title']) ?>">

    <label for="content">Contenido</label>

    <div class="editor-toolbar" data-target="content">
        <button type="button" data-md="h1"        title="Título 1"><strong>H1</strong></button>
        <button type="button" data-md="h2"        title="Título 2"><strong>H2</strong></button>
        <button type="button" data-md="h3"        title="Título 3"><strong>H3</strong></button>
        <span class="toolbar-sep"></span>
        <button type="button" data-md="bold"      title="Negrita"><b>B</b></button>
        <button type="button" data-md="italic"    title="Cursiva"><i>I</i></button>
        <button type="button" data-md="strike"    title="Tachado"><s>S</s></button>
        <button type="button" data-md="code"      title="Código">{ }</button>
        <span class="toolbar-sep"></span>
        <button type="button" data-md="ul"        title="Lista">•</button>
        <button type="button" data-md="ol"        title="Numerada">1.</button>
        <button type="button" data-md="check"     title="Checklist">☑</button>
        <span class="toolbar-sep"></span>
        <button type="button" data-md="quote"     title="Cita">"</button>
        <button type="button" data-md="codeblock" title="Bloque código">⌗</button>
        <button type="button" data-md="hr"        title="Divisor">―</button>
        <button type="button" data-md="link"      title="Enlace">🔗</button>
    </div>

    <textarea name="content" id="content" rows="14"><?= htmlspecialchars($note['content'] ?? '') ?></textarea>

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
