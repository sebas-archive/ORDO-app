<?php ob_start(); ?>

<section class="page-header">
    <h2>Nuevo hábito</h2>
    <a href="/habits" class="btn-sm">← Volver</a>
</section>

<form method="POST" action="/habits/create" class="form-card">
    <div class="note-head-input">
        <div class="emoji-picker-wrap">
            <button type="button" class="emoji-btn" id="emojiBtn">✅</button>
            <input type="hidden" name="emoji" id="emojiInput" value="✅">
            <div class="emoji-picker" id="emojiPicker" hidden>
                <?php
                $emojis = ['✅','💪','🏃','🧘','📚','💧','🥗','😴','🧠','✍️','🎯','🚿','🦷','🧹','🍎','☕','🚶','🎨','🎵','📵','💻','🛏️'];
                foreach ($emojis as $e): ?>
                    <button type="button" class="emoji-cell" data-emoji="<?= $e ?>"><?= $e ?></button>
                <?php endforeach; ?>
            </div>
        </div>
        <input type="text" name="name" required autofocus
               class="note-title-input" placeholder="Ej. Leer 30 min">
    </div>

    <div class="form-row">
        <div class="form-group">
            <label for="frequency">Frecuencia</label>
            <select name="frequency" id="frequency">
                <option value="daily">Diaria</option>
                <option value="weekly">Semanal</option>
            </select>
        </div>
        <div class="form-group">
            <label for="target_per_week">Meta por semana</label>
            <input type="number" name="target_per_week" id="target_per_week" value="7" min="1" max="7">
        </div>
    </div>

    <label>Color</label>
    <div class="color-picker">
        <?php
        $palette = ['#10b981','#3b82f6','#8b5cf6','#ef4444','#f59e0b','#ec4899','#06b6d4','#f97316'];
        foreach ($palette as $i => $hex): ?>
            <label class="color-option">
                <input type="radio" name="color" value="<?= $hex ?>" <?= $i===0?'checked':'' ?>>
                <span style="background-color: <?= $hex ?>"></span>
            </label>
        <?php endforeach; ?>
    </div>

    <button type="submit" class="btn">Crear hábito</button>
</form>

<?php $content = ob_get_clean(); ?>
<?php require_once __DIR__ . '/../layout.php'; ?>
