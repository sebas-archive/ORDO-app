<?php ob_start(); ?>

<section class="page-header">
    <div>
        <h2>Mi perfil</h2>
        <p class="page-subtitle">Edita tu información personal</p>
    </div>
</section>

<?php if (!empty($error)): ?>
    <div class="error"><?= htmlspecialchars($error) ?></div>
<?php endif; ?>

<form method="POST" action="/profile/update" class="form-card" enctype="multipart/form-data">
    <div class="profile-avatar-block">
        <div class="profile-avatar-preview" id="avatarPreview">
            <?php if (!empty($user['avatar'])): ?>
                <img src="<?= htmlspecialchars($user['avatar']) ?>" alt="Avatar">
            <?php else: ?>
                <span><?= strtoupper(substr($user['name'], 0, 1)) ?></span>
            <?php endif; ?>
        </div>
        <div class="profile-avatar-actions">
            <label for="avatar_file" class="btn-sm">Subir foto</label>
            <input type="file" name="avatar_file" id="avatar_file" accept="image/*" hidden>
            <span class="profile-avatar-hint">O pega una URL abajo (JPG, PNG, WEBP — máx 2MB)</span>
        </div>
    </div>

    <label for="avatar_url">URL del avatar (opcional)</label>
    <input type="url" name="avatar_url" id="avatar_url"
           value="<?= htmlspecialchars($user['avatar'] ?? '') ?>"
           placeholder="https://...">

    <label for="name">Nombre</label>
    <input type="text" name="name" id="name" required
           value="<?= htmlspecialchars($user['name']) ?>">

    <label for="email">Email</label>
    <input type="email" name="email" id="email" required
           value="<?= htmlspecialchars($user['email']) ?>">

    <label for="bio">Bio (opcional)</label>
    <textarea name="bio" id="bio" rows="2" maxlength="255"
              placeholder="Cuéntanos algo sobre ti..."><?= htmlspecialchars($user['bio'] ?? '') ?></textarea>

    <hr class="form-divider">

    <p class="form-section-title">Cambiar contraseña <span>(opcional)</span></p>

    <label for="current_password">Contraseña actual</label>
    <input type="password" name="current_password" id="current_password" autocomplete="current-password">

    <label for="new_password">Nueva contraseña</label>
    <input type="password" name="new_password" id="new_password" autocomplete="new-password" minlength="6">

    <button type="submit" class="btn">Guardar cambios</button>
</form>

<script>
// Preview de avatar al subir archivo
document.getElementById('avatar_file').addEventListener('change', (e) => {
    const file = e.target.files[0];
    if (!file) return;
    const reader = new FileReader();
    reader.onload = (evt) => {
        const preview = document.getElementById('avatarPreview');
        preview.innerHTML = `<img src="${evt.target.result}" alt="Avatar">`;
    };
    reader.readAsDataURL(file);
});

// Preview al pegar URL
document.getElementById('avatar_url').addEventListener('input', (e) => {
    const url = e.target.value.trim();
    if (!url) return;
    const preview = document.getElementById('avatarPreview');
    preview.innerHTML = `<img src="${url}" alt="Avatar" onerror="this.parentElement.innerHTML='<span>?</span>'">`;
});
</script>

<?php $content = ob_get_clean(); ?>
<?php require_once __DIR__ . '/layout.php'; ?>
