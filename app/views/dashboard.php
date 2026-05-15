<?php
require_once __DIR__ . '/../models/WidgetRegistry.php';
require_once __DIR__ . '/../models/UserWidget.php';
ob_start();
$hour = (int) date('G');
$greeting = $hour < 12 ? 'Buenos días' : ($hour < 19 ? 'Buenas tardes' : 'Buenas noches');
$dias = ['Lunes','Martes','Miércoles','Jueves','Viernes','Sábado','Domingo'];
$today = $dias[(int) date('N') - 1];
$registry = WidgetRegistry::all();
?>

<header class="dashboard-greeting">
    <div>
        <h2><?= $greeting ?>, <?= htmlspecialchars($_SESSION['user_name']) ?></h2>
        <p><?= $today ?> · <?= date('d \d\e F') ?></p>
    </div>
    <div class="dashboard-tools">
        <button type="button" class="btn-sm" id="addWidgetBtn">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
            Añadir widget
        </button>
        <button type="button" class="btn-sm" id="editLayoutBtn" data-editing="0">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
            <span>Editar layout</span>
        </button>
    </div>
</header>

<div class="widget-grid" id="widgetGrid">
    <?php foreach ($widgets as $w):
        $key = $w['widget_key'];
        $meta = $registry[$key] ?? null;
        if (!$meta) continue;
        $data = $widgetsData[$key] ?? [];
        $partial = __DIR__ . '/widgets/' . $key . '.php';
        $col = (int)($w['grid_col'] ?? 0) ?: 1;
        $row = (int)($w['grid_row'] ?? 0) ?: 1;
        [$cspan, $rspan] = UserWidget::sizeToSpan($w['size']);
        // Auto-clamp para evitar overflow horizontal
        if ($col + $cspan - 1 > 4) $col = max(1, 5 - $cspan);
        $style = "grid-column: $col / span $cspan; grid-row: $row / span $rspan;";
    ?>
        <article class="widget widget-<?= htmlspecialchars($w['size']) ?>"
                 data-key="<?= htmlspecialchars($key) ?>"
                 data-size="<?= htmlspecialchars($w['size']) ?>"
                 data-col="<?= $col ?>"
                 data-row="<?= $row ?>"
                 style="<?= $style ?>"
                 draggable="false">
            <header class="widget-head">
                <span class="widget-title">
                    <span class="widget-icon"><?= $meta['icon'] ?></span>
                    <span><?= htmlspecialchars($meta['title']) ?></span>
                </span>
                <div class="widget-actions">
                    <button type="button" class="widget-action" data-resize title="Cambiar tamaño">
                        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="15 3 21 3 21 9"/><polyline points="9 21 3 21 3 15"/><line x1="21" y1="3" x2="14" y2="10"/><line x1="3" y1="21" x2="10" y2="14"/></svg>
                    </button>
                    <button type="button" class="widget-action" data-remove title="Quitar">
                        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
                    </button>
                </div>
            </header>
            <div class="widget-body">
                <?php
                if (file_exists($partial)) {
                    $widget = $w;
                    include $partial;
                } else {
                    echo '<p class="widget-empty">Widget no encontrado.</p>';
                }
                ?>
            </div>
        </article>
    <?php endforeach; ?>
</div>

<!-- Modal: añadir widget -->
<div class="widget-modal" id="widgetModal" hidden>
    <div class="widget-modal-box">
        <header class="widget-modal-head">
            <h3>Añadir widget</h3>
            <button type="button" class="btn-icon" id="closeWidgetModal" aria-label="Cerrar">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
            </button>
        </header>
        <div class="widget-modal-body" id="widgetCatalog">
            <p class="widget-empty">Cargando…</p>
        </div>
    </div>
</div>

<?php $content = ob_get_clean(); ?>
<?php require_once __DIR__ . '/layout.php'; ?>
