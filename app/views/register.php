<?php ob_start(); ?>

<section class="auth-container">
    <h2>Crear Cuenta</h2>

    <?php if (isset($error)): ?>
        <p class="error"><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>

    <form method="POST" action="/register" class="auth-form">
        <input type="text" name="name" id="name" placeholder="Nombre completo" required>
        <input type="email" name="email" id="email" placeholder="Correo electrónico" required>
        <input type="password" name="password" id="password" placeholder="Contraseña (mín. 6 caracteres)" required minlength="6">

        <button type="submit">Registrarse</button>
    </form>

    <p class="auth-link">¿Ya tienes cuenta? <a href="/login">Inicia sesión</a></p>
</section>

<?php $content = ob_get_clean(); ?>
<?php require_once __DIR__ . '/layout.php'; ?>
