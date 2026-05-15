<?php ob_start(); ?>

<section class="page-header">
    <h2>Editar recordatorio</h2>
    <a href="/reminders" class="btn-sm">← Volver</a>
</section>

<form method="POST" action="/reminders/edit?id=<?= $reminder['id'] ?>" class="form-card">
    <label for="title">Título</label>
    <input type="text" name="title" id="title" required
           value="<?= htmlspecialchars($reminder['title']) ?>">

    <label for="description">Descripción</label>
    <textarea name="description" id="description" rows="3"><?= htmlspecialchars($reminder['description'] ?? '') ?></textarea>

    <label for="remind_at">Fecha y hora</label>
    <input type="datetime-local" name="remind_at" id="remind_at" required
           value="<?= date('Y-m-d\TH:i', strtotime($reminder['remind_at'])) ?>">

    <label for="sound">Sonido</label>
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
                       <?= $reminder['sound'] === $key ? 'checked' : '' ?>>
                <span class="sound-card">
                    <span><?= $label ?></span>
                    <button type="button" class="btn-sm sound-test" data-sound="<?= $key ?>">▶</button>
                </span>
            </label>
        <?php endforeach; ?>
    </div>

    <button type="submit" class="btn">Actualizar</button>
</form>

<?php $content = ob_get_clean(); ?>
<?php require_once __DIR__ . '/../layout.php'; ?>
