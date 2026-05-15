<?php ob_start(); ?>

<section class="page-header">
    <h2><?= $title ?></h2>
    <a href="/projects" class="btn-sm">← Volver</a>
</section>

<form method="POST" action="<?= $action ?>" class="form-card">
    <div class="note-head-input">
        <div class="emoji-picker-wrap">
            <button type="button" class="emoji-btn" id="emojiBtn"><?= $project['emoji'] ?: '📁' ?></button>
            <input type="hidden" name="emoji" id="emojiInput" value="<?= $project['emoji'] ?: '📁' ?>">
            <div class="emoji-picker" id="emojiPicker" hidden>
                <?php
                $emojis = ['📁','🚀','🎯','💡','📊','💼','🏗️','🎨','🛠️','📚','🔬','🌱','🏆','⚡','🔥','💻','📱','🎮','🍕','🌍'];
                foreach ($emojis as $e): ?>
                    <button type="button" class="emoji-cell" data-emoji="<?= $e ?>"><?= $e ?></button>
                <?php endforeach; ?>
            </div>
        </div>
        <input type="text" name="name" required autofocus
               value="<?= htmlspecialchars($project['name']) ?>"
               class="note-title-input" placeholder="Nombre del proyecto">
    </div>

    <label for="description">Descripción</label>
    <textarea name="description" id="description" rows="3"><?= htmlspecialchars($project['description'] ?? '') ?></textarea>

    <div class="form-row">
        <div class="form-group">
            <label for="status">Estado</label>
            <select name="status" id="status">
                <option value="active"   <?= $project['status']==='active'?'selected':'' ?>>Activo</option>
                <option value="paused"   <?= $project['status']==='paused'?'selected':'' ?>>Pausado</option>
                <option value="done"     <?= $project['status']==='done'?'selected':'' ?>>Completado</option>
                <option value="archived" <?= $project['status']==='archived'?'selected':'' ?>>Archivado</option>
            </select>
        </div>
        <div class="form-group">
            <label for="deadline">Deadline</label>
            <input type="date" name="deadline" id="deadline" value="<?= $project['deadline'] ?? '' ?>">
        </div>
    </div>

    <label>Color</label>
    <div class="color-picker">
        <?php
        $palette = ['#3b82f6','#8b5cf6','#ef4444','#f59e0b','#10b981','#ec4899','#06b6d4','#6b7280','#f97316'];
        foreach ($palette as $i => $hex): ?>
            <label class="color-option">
                <input type="radio" name="color" value="<?= $hex ?>"
                       <?= $project['color'] === $hex || (!isset($project['color']) && $i===0) ? 'checked' : '' ?>>
                <span style="background-color: <?= $hex ?>"></span>
            </label>
        <?php endforeach; ?>
    </div>

    <button type="submit" class="btn"><?= $mode==='edit' ? 'Actualizar' : 'Crear' ?> proyecto</button>
</form>

<?php $content = ob_get_clean(); ?>
<?php require_once __DIR__ . '/../layout.php'; ?>
