<?php ob_start(); ?>

<section class="page-header">
    <h2>Nuevo movimiento</h2>
    <a href="/finance" class="btn-sm">← Volver</a>
</section>

<form method="POST" action="/finance/create" class="form-card">
    <div class="form-row">
        <div class="form-group">
            <label for="type">Tipo</label>
            <select name="type" id="typeSelect">
                <option value="expense">💸 Gasto</option>
                <option value="income">💰 Ingreso</option>
            </select>
        </div>
        <div class="form-group">
            <label for="amount">Monto</label>
            <input type="number" name="amount" id="amount" step="0.01" min="0" required autofocus
                   placeholder="0.00">
        </div>
    </div>

    <label for="category_id">Categoría</label>
    <select name="category_id" id="category_id">
        <option value="">Sin categoría</option>
        <?php foreach ($categories as $c): ?>
            <option value="<?= $c['id'] ?>" data-type="<?= $c['type'] ?>">
                <?= $c['emoji'] ?> <?= htmlspecialchars($c['name']) ?>
            </option>
        <?php endforeach; ?>
    </select>

    <label for="description">Descripción (opcional)</label>
    <input type="text" name="description" id="description" maxlength="255"
           placeholder="Ej. Almuerzo con cliente">

    <label for="entry_date">Fecha</label>
    <input type="date" name="entry_date" id="entry_date" value="<?= date('Y-m-d') ?>" required>

    <button type="submit" class="btn">Guardar movimiento</button>
</form>

<script>
// Filtrar categorías según tipo
const typeSelect = document.getElementById('typeSelect');
const catSelect  = document.getElementById('category_id');
const allOpts    = Array.from(catSelect.options);

const filterCats = () => {
    const t = typeSelect.value;
    catSelect.innerHTML = '<option value="">Sin categoría</option>';
    allOpts.forEach(o => {
        if (!o.value) return;
        if (o.dataset.type === t) catSelect.appendChild(o.cloneNode(true));
    });
};
typeSelect.addEventListener('change', filterCats);
filterCats();
</script>

<?php $content = ob_get_clean(); ?>
<?php require_once __DIR__ . '/../layout.php'; ?>
