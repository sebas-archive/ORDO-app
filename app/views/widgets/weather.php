<?php
/** @var array $widget */
$cfg = json_decode($widget['config'] ?? 'null', true) ?: [];
$lat = $cfg['lat'] ?? 4.71;   // Bogotá por defecto
$lon = $cfg['lon'] ?? -74.07;
$cityName = $cfg['city'] ?? 'Bogotá';
?>
<div class="widget-weather"
     data-weather
     data-lat="<?= htmlspecialchars($lat) ?>"
     data-lon="<?= htmlspecialchars($lon) ?>">
    <div class="ww-loading">Cargando…</div>
    <div class="ww-body" hidden>
        <div class="ww-icon" data-weather-icon>🌤️</div>
        <div class="ww-info">
            <strong class="ww-temp" data-weather-temp>—</strong>
            <span class="ww-desc" data-weather-desc>—</span>
            <small class="ww-city"><?= htmlspecialchars($cityName) ?></small>
        </div>
    </div>
    <button type="button" class="ww-settings" data-weather-settings title="Cambiar ubicación">⚙</button>
</div>
