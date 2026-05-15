<?php ob_start(); ?>

<div class="auth-bg-shapes" aria-hidden="true">
    <div class="blob blob-1"></div>
    <div class="blob blob-2"></div>
    <div class="blob blob-3"></div>
    <div class="grid-pattern"></div>
</div>

<div class="auth-split">
    <aside class="auth-hero">
        <div class="auth-hero-logo">
            <span class="brand-mark">O<span class="brand-glow"></span></span>
            <h1>ORDO</h1>
        </div>

        <h2 class="auth-hero-title">Empieza a <em>ordenar</em> hoy.</h2>

        <p class="auth-hero-sub">
            Únete y centraliza tus tareas, notas y recordatorios.
            Gratis para siempre.
        </p>

        <div class="auth-preview" aria-hidden="true">
            <div class="preview-window">
                <div class="preview-dots"><span></span><span></span><span></span></div>
                <div class="preview-body">
                    <div class="preview-row">
                        <span class="preview-check is-done"></span>
                        <span class="preview-text" style="width: 60%;"></span>
                        <span class="preview-badge" style="background: #fee2e2; color: #dc2626;">Alta</span>
                    </div>
                    <div class="preview-row">
                        <span class="preview-check"></span>
                        <span class="preview-text" style="width: 80%;"></span>
                        <span class="preview-badge" style="background: #fef3c7; color: #b45309;">Media</span>
                    </div>
                    <div class="preview-row">
                        <span class="preview-check"></span>
                        <span class="preview-text" style="width: 70%;"></span>
                    </div>
                </div>
            </div>
            <div class="preview-card preview-card-note">
                <span class="preview-emoji">📝</span>
                <div><strong>Mi primera nota</strong><small>Recién creada</small></div>
            </div>
        </div>

        <ul class="auth-hero-features">
            <li><span class="auth-feat-icon">🎯</span><div><strong>Sin instalación</strong><small>Funciona en cualquier navegador.</small></div></li>
            <li><span class="auth-feat-icon">🔒</span><div><strong>Tus datos son tuyos</strong><small>Contraseñas hasheadas y sesiones seguras.</small></div></li>
            <li><span class="auth-feat-icon">🌙</span><div><strong>Modo oscuro</strong><small>Para los que codean de noche.</small></div></li>
        </ul>

        <p class="auth-hero-foot">
            <span>Hecho con PHP + MySQL</span>
            <span class="dot"></span>
            <span>Ingeniería Web II — 2025</span>
        </p>
    </aside>

    <section class="auth-container">
        <div class="auth-mobile-brand">
            <span class="brand-mark">O</span>
            <h1>ORDO</h1>
        </div>

        <h2>Crea tu cuenta</h2>
        <p class="auth-subtle">Tu workspace estará listo en segundos</p>

        <?php if (isset($error)): ?>
            <p class="error"><?= htmlspecialchars($error) ?></p>
        <?php endif; ?>

        <form method="POST" action="/register" class="auth-form">
            <input type="text"     name="name"     id="name"     placeholder="Nombre completo" required>
            <input type="email"    name="email"    id="email"    placeholder="Correo electrónico" required>
            <input type="password" name="password" id="password" placeholder="Contraseña (mín. 6 caracteres)" required minlength="6">
            <button type="submit">
                <span>Crear cuenta</span>
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
            </button>
        </form>

        <p class="auth-link">¿Ya tienes cuenta? <a href="/login">Inicia sesión</a></p>
    </section>
</div>

<?php $content = ob_get_clean(); ?>
<?php require_once __DIR__ . '/layout.php'; ?>
