<?php ob_start(); ?>

<div class="auth-split">
    <aside class="auth-hero">
        <div class="auth-hero-logo">
            <span class="brand-mark">O</span>
            <h1>ORDO</h1>
        </div>

        <h2 class="auth-hero-title">Tu espacio para ordenar <em>todo</em>.</h2>

        <p class="auth-hero-sub">
            Tareas, notas, recordatorios y proyectos en un solo lugar.
            Diseñado para que pienses menos en organizarte y más en hacer.
        </p>

        <ul class="auth-hero-features">
            <li>
                <span class="auth-feat-icon">✓</span>
                <div>
                    <strong>Tareas con vistas</strong>
                    <small>Lista, Kanban y Calendario con drag-and-drop.</small>
                </div>
            </li>
            <li>
                <span class="auth-feat-icon">✎</span>
                <div>
                    <strong>Notas tipo Notion</strong>
                    <small>Editor Markdown, colores y plantillas listas.</small>
                </div>
            </li>
            <li>
                <span class="auth-feat-icon">⏰</span>
                <div>
                    <strong>Recordatorios con sonido</strong>
                    <small>Te avisa cuando se cumple la hora.</small>
                </div>
            </li>
            <li>
                <span class="auth-feat-icon">⌘</span>
                <div>
                    <strong>Atajos de teclado</strong>
                    <small>Búsqueda global con Ctrl+K y más.</small>
                </div>
            </li>
        </ul>

        <p class="auth-hero-foot">
            <span>Hecho con PHP + MySQL</span>
            <span>·</span>
            <span>Ingeniería Web II — 2025</span>
        </p>
    </aside>

    <section class="auth-container">
        <h2>Bienvenido de vuelta</h2>
        <p class="auth-subtle">Inicia sesión para continuar</p>

        <?php if (isset($error)): ?>
            <p class="error"><?= htmlspecialchars($error) ?></p>
        <?php endif; ?>

        <form method="POST" action="/login" class="auth-form">
            <input type="email" name="email" id="email" placeholder="Correo electrónico" required>
            <input type="password" name="password" id="password" placeholder="Contraseña" required>
            <button type="submit">Entrar</button>
        </form>

        <p class="auth-link">¿No tienes cuenta? <a href="/register">Crea una gratis</a></p>
    </section>
</div>

<?php $content = ob_get_clean(); ?>
<?php require_once __DIR__ . '/layout.php'; ?>
