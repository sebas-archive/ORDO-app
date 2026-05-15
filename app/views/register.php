<?php ob_start(); ?>

<div class="auth-split">
    <aside class="auth-hero">
        <div class="auth-hero-logo">
            <span class="brand-mark">O</span>
            <h1>ORDO</h1>
        </div>

        <h2 class="auth-hero-title">Empieza a <em>ordenar</em> hoy.</h2>

        <p class="auth-hero-sub">
            Únete y centraliza tus tareas, notas y recordatorios.
            Gratis para siempre.
        </p>

        <ul class="auth-hero-features">
            <li><span class="auth-feat-icon">🎯</span><div><strong>Sin instalación</strong><small>Funciona en cualquier navegador.</small></div></li>
            <li><span class="auth-feat-icon">🔒</span><div><strong>Tus datos son tuyos</strong><small>Contraseñas hasheadas, sesiones seguras.</small></div></li>
            <li><span class="auth-feat-icon">🌙</span><div><strong>Modo oscuro</strong><small>Para los que codean de noche.</small></div></li>
        </ul>
    </aside>

    <section class="auth-container">
        <h2>Crea tu cuenta</h2>
        <p class="auth-subtle">Tu workspace estará listo en segundos</p>

        <?php if (isset($error)): ?>
            <p class="error"><?= htmlspecialchars($error) ?></p>
        <?php endif; ?>

        <form method="POST" action="/register" class="auth-form">
            <input type="text"     name="name"     id="name"     placeholder="Nombre completo" required>
            <input type="email"    name="email"    id="email"    placeholder="Correo electrónico" required>
            <input type="password" name="password" id="password" placeholder="Contraseña (mín. 6 caracteres)" required minlength="6">
            <button type="submit">Crear cuenta</button>
        </form>

        <p class="auth-link">¿Ya tienes cuenta? <a href="/login">Inicia sesión</a></p>
    </section>
</div>

<?php $content = ob_get_clean(); ?>
<?php require_once __DIR__ . '/layout.php'; ?>
