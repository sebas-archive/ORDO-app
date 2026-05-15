<?php ob_start(); ?>

<section class="page-header">
    <div>
        <h2>Recordatorios</h2>
        <p class="page-subtitle">ORDO te avisará con un sonido cuando llegue la hora</p>
    </div>
    <a href="/reminders/create" class="btn">+ Nuevo recordatorio</a>
</section>

<?php if (empty($reminders)): ?>
    <div class="empty-state">
        <p>No tienes recordatorios programados.</p>
        <a href="/reminders/create">Crea tu primer recordatorio</a>
    </div>
<?php else: ?>
    <div class="reminders-list">
        <?php foreach ($reminders as $r):
            $ts        = strtotime($r['remind_at']);
            $isPast    = $ts < time();
            $isAcked   = (int)$r['acknowledged'] === 1;
            $diff      = $ts - time();
        ?>
            <article class="reminder-item <?= $isAcked ? 'is-acked' : ($isPast ? 'is-past' : '') ?>">
                <div class="reminder-time">
                    <strong><?= date('d/m', $ts) ?></strong>
                    <span><?= date('H:i', $ts) ?></span>
                </div>
                <div class="reminder-body">
                    <h3><?= htmlspecialchars($r['title']) ?></h3>
                    <?php if (!empty($r['description'])): ?>
                        <p><?= nl2br(htmlspecialchars($r['description'])) ?></p>
                    <?php endif; ?>
                    <div class="reminder-meta">
                        <?php if ($isAcked): ?>
                            <span class="badge low">✓ Visto</span>
                        <?php elseif ($isPast): ?>
                            <span class="badge high">⏰ Pendiente</span>
                        <?php else: ?>
                            <?php
                            if ($diff < 3600)        $rel = floor($diff/60) . ' min';
                            elseif ($diff < 86400)   $rel = floor($diff/3600) . ' h';
                            else                     $rel = floor($diff/86400) . ' d';
                            ?>
                            <span class="badge medium">en <?= $rel ?></span>
                        <?php endif; ?>
                        <span class="reminder-sound">🔔 <?= htmlspecialchars($r['sound']) ?></span>
                    </div>
                </div>
                <div class="reminder-actions">
                    <a href="/reminders/edit?id=<?= $r['id'] ?>" class="btn-sm">Editar</a>
                    <a href="/reminders/delete?id=<?= $r['id'] ?>" class="btn-sm btn-danger"
                       onclick="return confirm('¿Eliminar recordatorio?')">×</a>
                </div>
            </article>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<?php $content = ob_get_clean(); ?>
<?php require_once __DIR__ . '/../layout.php'; ?>
