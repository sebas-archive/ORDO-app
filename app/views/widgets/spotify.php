<?php
/** @var array $widget */
$cfg = json_decode($widget['config'] ?? 'null', true) ?: [];
$embedId = $cfg['embed'] ?? '37i9dQZF1DXcBWIGoYBM5M'; // playlist Today's Top Hits por defecto
$embedType = $cfg['type'] ?? 'playlist';
?>
<div class="widget-spotify" data-spotify-widget>
    <?php if ($embedId): ?>
        <iframe
            src="https://open.spotify.com/embed/<?= htmlspecialchars($embedType) ?>/<?= htmlspecialchars($embedId) ?>?theme=0"
            width="100%" height="152" frameborder="0"
            allow="autoplay; clipboard-write; encrypted-media; picture-in-picture"
            loading="lazy"></iframe>
    <?php else: ?>
        <p class="widget-empty">Configura tu playlist</p>
    <?php endif; ?>
    <button type="button" class="ws-settings" data-spotify-settings title="Cambiar playlist">⚙ Cambiar</button>
</div>
