<?php /** @var array $widget */ ?>
<div class="widget-pomodoro" data-pomodoro>
    <div class="wp-circle">
        <svg viewBox="0 0 120 120" class="wp-ring">
            <circle cx="60" cy="60" r="52" stroke="var(--surface-3)" stroke-width="8" fill="none"></circle>
            <circle cx="60" cy="60" r="52" stroke="var(--accent)" stroke-width="8" fill="none"
                    stroke-linecap="round"
                    stroke-dasharray="326.7"
                    stroke-dashoffset="0"
                    transform="rotate(-90 60 60)"
                    class="wp-progress"></circle>
        </svg>
        <div class="wp-time" data-pomodoro-time>25:00</div>
    </div>
    <div class="wp-controls">
        <button type="button" class="btn-sm" data-pomodoro-toggle>▶ Iniciar</button>
        <button type="button" class="btn-sm" data-pomodoro-reset>↻</button>
    </div>
    <div class="wp-mode">
        <button type="button" class="wp-mode-btn is-active" data-pomodoro-set="25">25m foco</button>
        <button type="button" class="wp-mode-btn" data-pomodoro-set="5">5m descanso</button>
        <button type="button" class="wp-mode-btn" data-pomodoro-set="15">15m largo</button>
    </div>
</div>
