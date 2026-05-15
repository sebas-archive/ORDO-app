<?php
/** @var array $data */
$f = $data['finance'] ?? ['income'=>0,'expense'=>0,'balance'=>0];
$fmt = fn($n) => number_format($n, 0, ',', '.');
?>
<div class="widget-finance">
    <div class="wf-row">
        <span class="wf-label">💰 Ingresos</span>
        <strong style="color: var(--success);">$<?= $fmt($f['income']) ?> <small class="wf-cop">COP</small></strong>
    </div>
    <div class="wf-row">
        <span class="wf-label">💸 Gastos</span>
        <strong style="color: var(--danger);">$<?= $fmt($f['expense']) ?> <small class="wf-cop">COP</small></strong>
    </div>
    <div class="wf-row wf-balance">
        <span class="wf-label"><strong>Balance</strong></span>
        <strong style="color: <?= $f['balance']>=0?'var(--success)':'var(--danger)' ?>;">
            <?= $f['balance']>=0?'+':'-' ?>$<?= $fmt(abs($f['balance'])) ?> <small class="wf-cop">COP</small>
        </strong>
    </div>
</div>
<a href="/finance" class="widget-footer-link">Ver detalle →</a>
