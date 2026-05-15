<?php ob_start(); ?>

<section class="auth-container">
    <h2>Iniciar Sesión</h2>

    <?php if (isset($error)): ?>
        <p class="error"><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>

    <form method="POST" action="/login" class="auth-form">
        <input type="email" name="email" id="email" placeholder="Correo electrónico" required>
        <input type="password" name="password" id="password" placeholder="Contraseña" required>

        <button type="submit">Ingresar</button>
    </form>

    <p class="auth-link">¿No tienes cuenta? <a href="/register">Regístrate</a></p>
</section>

<?php $content = ob_get_clean(); ?>
<?php require_once __DIR__ . '/layout.php'; ?>
