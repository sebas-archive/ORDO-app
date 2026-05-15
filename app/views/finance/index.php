<?php
ob_start();
$fmt = fn($n) => number_format($n, 0, ',', '.');

// Calcula max para el gráfico
$maxVal = 0;
foreach ($months6 as $m) {
    $maxVal = max($maxVal, $m['income'], $m['expense']);
}
$maxVal = $maxVal ?: 1;

$monthLabels = ['01'=>'Ene','02'=>'Feb','03'=>'Mar','04'=>'Abr','05'=>'May','06'=>'Jun','07'=>'Jul','08'=>'Ago','09'=>'Sep','10'=>'Oct','11'=>'Nov','12'=>'Dic'];
?>

<section class="page-header">
    <div>
        <h2>Finanzas</h2>
        <p class="page-subtitle">Tu balance del mes <?= date('F Y', strtotime($month . '-01')) ?></p>
    </div>
    <a href="/finance/create" class="btn">+ Nuevo movimiento</a>
</section>

<!-- Resumen del mes -->
<div class="finance-summary">
    <div class="finance-card income">
        <span class="finance-card-label">Ingresos</span>
        <span class="finance-card-amount">$<?= $fmt($summary['income']) ?> <small>COP</small></span>
    </div>
    <div class="finance-card expense">
        <span class="finance-card-label">Gastos</span>
        <span class="finance-card-amount">$<?= $fmt($summary['expense']) ?> <small>COP</small></span>
    </div>
    <div class="finance-card balance <?= $summary['balance']>=0?'positive':'negative' ?>">
        <span class="finance-card-label">Balance</span>
        <span class="finance-card-amount"><?= $summary['balance']>=0?'+':'-' ?>$<?= $fmt(abs($summary['balance'])) ?> <small>COP</small></span>
    </div>
</div>

<!-- Gráfico últimos 6 meses (SVG puro) -->
<article class="card">
    <h3>Últimos 6 meses</h3>
    <div class="chart-wrap">
        <svg viewBox="0 0 600 200" class="finance-chart" preserveAspectRatio="none">
            <?php
            $w = 600; $h = 200; $padX = 30; $padY = 20;
            $count = count($months6);
            $colW  = ($w - $padX*2) / $count;
            $barW  = max(8, $colW / 3);

            $i = 0;
            foreach ($months6 as $ym => $vals):
                $cx = $padX + $colW * $i + $colW/2;
                $incH = ($vals['income']  / $maxVal) * ($h - $padY*2);
                $expH = ($vals['expense'] / $maxVal) * ($h - $padY*2);
                $incY = $h - $padY - $incH;
                $expY = $h - $padY - $expH;
                $monthLabel = $monthLabels[substr($ym, 5, 2)] ?? substr($ym, 5);
            ?>
                <rect x="<?= $cx - $barW - 2 ?>" y="<?= $incY ?>" width="<?= $barW ?>" height="<?= $incH ?>" fill="#10b981" rx="3" />
                <rect x="<?= $cx + 2 ?>"          y="<?= $expY ?>" width="<?= $barW ?>" height="<?= $expH ?>" fill="#ef4444" rx="3" />
                <text x="<?= $cx ?>" y="<?= $h - 5 ?>" text-anchor="middle"
                      font-size="10" fill="currentColor" opacity=".6"><?= $monthLabel ?></text>
            <?php $i++; endforeach; ?>
        </svg>
        <div class="chart-legend">
            <span><i style="background:#10b981"></i> Ingresos</span>
            <span><i style="background:#ef4444"></i> Gastos</span>
        </div>
    </div>
</article>

<div class="finance-grid">
    <!-- Gastos por categoría -->
    <article class="card">
        <h3>Gastos por categoría</h3>
        <?php if (empty($byCategory)): ?>
            <p class="empty">No hay gastos este mes.</p>
        <?php else: ?>
            <ul class="finance-cat-list">
                <?php foreach ($byCategory as $c):
                    $pct = $summary['expense']>0 ? ($c['total']/$summary['expense'])*100 : 0;
                ?>
                    <li>
                        <div class="cat-head">
                            <span class="cat-name"><?= $c['emoji'] ?> <?= htmlspecialchars($c['name'] ?? 'Sin categoría') ?></span>
                            <span class="cat-amount">$<?= $fmt($c['total']) ?></span>
                        </div>
                        <div class="progress-bar">
                            <div class="progress-fill" style="width: <?= $pct ?>%; background: <?= $c['color'] ?: '#6b7280' ?>"></div>
                        </div>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
    </article>

    <!-- Movimientos recientes -->
    <article class="card">
        <h3>Movimientos del mes</h3>
        <?php if (empty($entries)): ?>
            <p class="empty">No hay movimientos.</p>
        <?php else: ?>
            <ul class="finance-entry-list">
                <?php foreach (array_slice($entries, 0, 12) as $e): ?>
                    <li class="entry-<?= $e['type'] ?>">
                        <span class="entry-icon" style="background: <?= $e['category_color'] ?? '#6b7280' ?>20">
                            <?= $e['category_emoji'] ?? ($e['type']==='income' ? '➕' : '➖') ?>
                        </span>
                        <div class="entry-body">
                            <strong><?= htmlspecialchars($e['description'] ?: $e['category_name'] ?? 'Sin descripción') ?></strong>
                            <small><?= date('d/m/Y', strtotime($e['entry_date'])) ?> · <?= htmlspecialchars($e['category_name'] ?? '—') ?></small>
                        </div>
                        <span class="entry-amount"><?= $e['type']==='income'?'+':'−' ?>$<?= $fmt($e['amount']) ?></span>
                        <a href="/finance/delete?id=<?= $e['id'] ?>" class="btn-icon"
                           onclick="return confirm('¿Eliminar?')" title="Eliminar">
                            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
                        </a>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
    </article>
</div>

<?php $content = ob_get_clean(); ?>
<?php require_once __DIR__ . '/../layout.php'; ?>
