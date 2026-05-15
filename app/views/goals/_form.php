<?php ob_start(); ?>

<section class="page-header">
    <h2><?= $title ?></h2>
    <a href="/goals" class="btn-sm">← Volver</a>
</section>

<form method="POST" action="<?= $action ?>" class="form-card">
    <div class="note-head-input">
        <div class="emoji-picker-wrap">
            <button type="button" class="emoji-btn" id="emojiBtn"><?= $goal['emoji'] ?: '🎯' ?></button>
            <input type="hidden" name="emoji" id="emojiInput" value="<?= $goal['emoji'] ?: '🎯' ?>">
            <div class="emoji-picker" id="emojiPicker" hidden>
                <?php
                $emojis = ['🎯','🌟','🚀','📈','💪','🏆','💎','🔥','⚡','🌱','🎨','📚','💼','💰','🏃','🧘','✈️','🌍','🎓','🥇'];
                foreach ($emojis as $e): ?>
                    <button type="button" class="emoji-cell" data-emoji="<?= $e ?>"><?= $e ?></button>
                <?php endforeach; ?>
            </div>
        </div>
        <input type="text" name="title" required autofocus
               value="<?= htmlspecialchars($goal['title']) ?>"
               class="note-title-input" placeholder="Objetivo">
    </div>

    <label for="description">Descripción / por qué</label>
    <textarea name="description" id="description" rows="3"><?= htmlspecialchars($goal['description'] ?? '') ?></textarea>

    <div class="form-row">
        <div class="form-group">
            <label for="level">Nivel</label>
            <select name="level" id="level">
                <option value="yearly"    <?= $goal['level']==='yearly'?'selected':'' ?>>🌟 Anual</option>
                <option value="quarterly" <?= $goal['level']==='quarterly'?'selected':'' ?>>🚀 Trimestral</option>
                <option value="monthly"   <?= $goal['level']==='monthly'?'selected':'' ?>>📅 Mensual</option>
                <option value="weekly"    <?= $goal['level']==='weekly'?'selected':'' ?>>⚡ Semanal</option>
            </select>
        </div>
        <div class="form-group">
            <label for="deadline">Deadline</label>
            <input type="date" name="deadline" id="deadline" value="<?= $goal['deadline'] ?? '' ?>">
        </div>
    </div>

    <div class="form-row">
        <div class="form-group">
            <label for="progress">Progreso (%)</label>
            <input type="number" name="progress" id="progress" min="0" max="100"
                   value="<?= $goal['progress'] ?>">
        </div>
        <div class="form-group">
            <label for="status">Estado</label>
            <select name="status" id="status">
                <option value="active"  <?= ($goal['status']??'active')==='active'?'selected':'' ?>>Activa</option>
                <option value="done"    <?= ($goal['status']??'')==='done'?'selected':'' ?>>Completada</option>
                <option value="dropped" <?= ($goal['status']??'')==='dropped'?'selected':'' ?>>Abandonada</option>
            </select>
        </div>
    </div>

    <?php if (!empty($habits)): ?>
    <label for="linked_habit_id">Hábito vinculado (opcional)</label>
    <select name="linked_habit_id" id="linked_habit_id">
        <option value="">Ninguno</option>
        <?php foreach ($habits as $h): ?>
            <option value="<?= $h['id'] ?>" <?= ($goal['linked_habit_id']??null)==$h['id']?'selected':'' ?>>
                <?= $h['emoji'] ?> <?= htmlspecialchars($h['name']) ?>
            </option>
        <?php endforeach; ?>
    </select>
    <?php endif; ?>

    <?php if (!empty($projects)): ?>
    <label for="linked_project_id">Proyecto vinculado (opcional)</label>
    <select name="linked_project_id" id="linked_project_id">
        <option value="">Ninguno</option>
        <?php foreach ($projects as $p): ?>
            <option value="<?= $p['id'] ?>" <?= ($goal['linked_project_id']??null)==$p['id']?'selected':'' ?>>
                <?= $p['emoji'] ?> <?= htmlspecialchars($p['name']) ?>
            </option>
        <?php endforeach; ?>
    </select>
    <?php endif; ?>

    <label>Color</label>
    <div class="color-picker">
        <?php
        $palette = ['#8b5cf6','#3b82f6','#10b981','#ef4444','#f59e0b','#ec4899','#06b6d4','#f97316'];
        foreach ($palette as $i => $hex): ?>
            <label class="color-option">
                <input type="radio" name="color" value="<?= $hex ?>"
                       <?= $goal['color']===$hex || (!isset($goal['color']) && $i===0) ? 'checked' : '' ?>>
                <span style="background-color: <?= $hex ?>"></span>
            </label>
        <?php endforeach; ?>
    </div>

    <button type="submit" class="btn">Guardar meta</button>
</form>

<?php $content = ob_get_clean(); ?>
<?php require_once __DIR__ . '/../layout.php'; ?>
