<?php ob_start(); ?>

<section class="page-header">
    <div>
        <h2>Hábitos</h2>
        <p class="page-subtitle">Construye constancia día a día</p>
    </div>
    <a href="/habits/create" class="btn">+ Nuevo hábito</a>
</section>

<?php if (empty($habits)): ?>
    <div class="empty-state">
        <p>Aún no tienes hábitos.</p>
        <a href="/habits/create">Crea tu primer hábito</a>
    </div>
<?php else: ?>
    <div class="habits-list">
        <?php foreach ($habits as $h):
            $logSet = array_flip($h['logs']);
            $today  = date('Y-m-d');
        ?>
            <article class="habit-card" data-id="<?= $h['id'] ?>">
                <header class="habit-head">
                    <div class="habit-info">
                        <span class="habit-emoji" style="background: <?= $h['color'] ?>20"><?= $h['emoji'] ?: '✅' ?></span>
                        <div>
                            <h3><?= htmlspecialchars($h['name']) ?></h3>
                            <div class="habit-meta">
                                <span class="streak">🔥 <strong><?= $h['streak'] ?></strong> días</span>
                                <span class="dot-sep"></span>
                                <span><?= $h['week_count'] ?>/<?= $h['target_per_week'] ?> esta semana</span>
                            </div>
                        </div>
                    </div>
                    <div class="habit-actions">
                        <form method="POST" action="/habits/toggle?id=<?= $h['id'] ?>" class="inline-form habit-toggle-form">
                            <input type="hidden" name="date" value="<?= $today ?>">
                            <button type="submit" class="habit-toggle-btn <?= $h['logged_today'] ? 'is-done' : '' ?>"
                                    title="<?= $h['logged_today'] ? 'Marcado hoy ✓' : 'Marcar hoy' ?>">
                                <?php if ($h['logged_today']): ?>
                                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><polyline points="20 6 9 17 4 12"/></svg>
                                <?php else: ?>
                                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                                <?php endif; ?>
                            </button>
                        </form>
                        <a href="/habits/delete?id=<?= $h['id'] ?>" class="btn-icon"
                           onclick="return confirm('¿Eliminar hábito?')" title="Eliminar">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-2 14a2 2 0 0 1-2 2H9a2 2 0 0 1-2-2L5 6"/></svg>
                        </a>
                    </div>
                </header>

                <!-- Heatmap: 12 semanas (84 días) -->
                <div class="heatmap" style="--habit-color: <?= $h['color'] ?>">
                    <?php
                    $start = (new DateTime('-83 days'))->format('Y-m-d');
                    for ($i = 0; $i < 84; $i++):
                        $d = (new DateTime($start))->modify("+$i day")->format('Y-m-d');
                        $isLogged = isset($logSet[$d]);
                        $isToday  = ($d === $today);
                    ?>
                        <span class="heatmap-cell <?= $isLogged ? 'is-on' : '' ?> <?= $isToday ? 'is-today' : '' ?>"
                              title="<?= $d ?><?= $isLogged ? ' ✓' : '' ?>"></span>
                    <?php endfor; ?>
                </div>
            </article>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<?php $content = ob_get_clean(); ?>
<?php require_once __DIR__ . '/../layout.php'; ?>
