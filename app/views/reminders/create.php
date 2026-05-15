<?php ob_start(); ?>

<section class="page-header">
    <h2>Nuevo recordatorio</h2>
    <a href="/reminders" class="btn-sm">← Volver</a>
</section>

<form method="POST" action="/reminders/create" class="form-card">
    <label for="title">Título</label>
    <input type="text" name="title" id="title" required autofocus
           placeholder="Ej. Llamar al cliente">

    <label for="description">Descripción (opcional)</label>
    <textarea name="description" id="description" rows="3"
              placeholder="Detalles del recordatorio..."></textarea>

    <label for="remind_at">Fecha y hora del aviso</label>
    <input type="datetime-local" name="remind_at" id="remind_at" required
           value="<?= date('Y-m-d\TH:i', time() + 600) ?>">

    <label for="sound">Sonido del aviso</label>
    <div class="sound-picker">
        <?php
        $sounds = [
            'bell'    => '🔔 Campana',
            'chime'   => '🎵 Chime',
            'ding'    => '🔉 Ding',
            'pop'     => '💧 Pop',
            'beep'    => '📟 Beep',
        ];
        foreach ($sounds as $key => $label): ?>
            <label class="sound-option">
                <input type="radio" name="sound" value="<?= $key ?>"
                       <?= $key === 'bell' ? 'checked' : '' ?>>
                <span class="sound-card">
                    <span><?= $label ?></span>
                    <button type="button" class="btn-sm sound-test" data-sound="<?= $key ?>">▶</button>
                </span>
            </label>
        <?php endforeach; ?>
    </div>

    <button type="submit" class="btn">Crear recordatorio</button>
</form>

<?php $content = ob_get_clean(); ?>
<?php require_once __DIR__ . '/../layout.php'; ?>
