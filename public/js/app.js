// NotionApp - Interacciones cliente
(() => {
    'use strict';

    const html = document.documentElement;

    // ── Cookie helpers ───────────────────────────
    const setCookie = (name, value, days = 365) => {
        const expires = new Date(Date.now() + days * 864e5).toUTCString();
        document.cookie = `${name}=${value}; expires=${expires}; path=/; SameSite=Lax`;
    };

    // ── Eye toggle (mostrar/ocultar contraseña en login/register) ──
    document.querySelectorAll('[data-toggle-password]').forEach(btn => {
        btn.addEventListener('click', () => {
            const inputId = btn.dataset.togglePassword;
            const input = document.getElementById(inputId);
            if (!input) return;
            const isPwd = input.type === 'password';
            input.type = isPwd ? 'text' : 'password';
            const open  = btn.querySelector('.eye-open');
            const close = btn.querySelector('.eye-closed');
            if (open && close) {
                open.hidden  = isPwd;
                close.hidden = !isPwd;
            }
        });
    });

    // ── Sidebar toggle ───────────────────────────
    const sidebarToggle = document.getElementById('sidebarToggle');
    if (sidebarToggle) {
        sidebarToggle.addEventListener('click', () => {
            const current = html.dataset.sidebar;
            const next = current === 'expanded' ? 'collapsed' : 'expanded';
            html.dataset.sidebar = next;
            setCookie('sidebar', next);
        });
    }

    // ── Theme toggle ─────────────────────────────
    const themeToggle = document.getElementById('themeToggle');
    if (themeToggle) {
        themeToggle.addEventListener('click', () => {
            const current = html.dataset.theme;
            const next = current === 'light' ? 'dark' : 'light';
            html.dataset.theme = next;
            setCookie('theme', next);
        });
    }

    // ── Search Modal ─────────────────────────────
    const modal = document.getElementById('searchModal');
    const trigger = document.getElementById('searchTrigger');
    const input = document.getElementById('searchInput');
    const results = document.getElementById('searchResults');

    const openSearch = () => {
        if (!modal) return;
        modal.hidden = false;
        setTimeout(() => input?.focus(), 50);
    };

    const closeSearch = () => {
        if (!modal) return;
        modal.hidden = true;
        if (input) input.value = '';
        if (results) results.innerHTML = '<p class="search-empty">Escribe para buscar.</p>';
    };

    trigger?.addEventListener('click', openSearch);

    modal?.addEventListener('click', (e) => {
        if (e.target === modal) closeSearch();
    });

    // ── Shortcuts modal ──────────────────────────
    const shortcutsModal = document.getElementById('shortcutsModal');
    const shortcutsClose = document.getElementById('shortcutsClose');

    const openShortcuts  = () => { if (shortcutsModal) shortcutsModal.hidden = false; };
    const closeShortcuts = () => { if (shortcutsModal) shortcutsModal.hidden = true; };

    shortcutsClose?.addEventListener('click', closeShortcuts);
    shortcutsModal?.addEventListener('click', (e) => {
        if (e.target === shortcutsModal) closeShortcuts();
    });

    // ── Keyboard shortcuts ───────────────────────
    let lastKey = '';
    let lastKeyTime = 0;

    const isTyping = () => {
        const el = document.activeElement;
        return el && (el.tagName === 'INPUT' || el.tagName === 'TEXTAREA' || el.isContentEditable);
    };

    document.addEventListener('keydown', (e) => {
        const isMac = navigator.platform.toUpperCase().includes('MAC');
        const ctrlKey = isMac ? e.metaKey : e.ctrlKey;
        const k = e.key.toLowerCase();

        // Ctrl/Cmd + K → búsqueda
        if (ctrlKey && k === 'k') {
            e.preventDefault();
            if (modal?.hidden) openSearch(); else closeSearch();
            return;
        }

        // Ctrl/Cmd + N → nueva tarea
        if (ctrlKey && k === 'n') {
            e.preventDefault();
            window.location.href = '/tasks/create';
            return;
        }

        // Esc → cerrar cualquier modal
        if (e.key === 'Escape') {
            if (modal && !modal.hidden) closeSearch();
            if (shortcutsModal && !shortcutsModal.hidden) closeShortcuts();
            return;
        }

        // El resto sólo si no estamos escribiendo
        if (isTyping() || ctrlKey || e.altKey) return;

        // ? → ayuda
        if (e.key === '?') {
            e.preventDefault();
            openShortcuts();
            return;
        }

        // [ → toggle sidebar
        if (e.key === '[' || e.key === ']') {
            e.preventDefault();
            sidebarToggle?.click();
            return;
        }

        // t → tema
        if (k === 't' && lastKey !== 'g') {
            e.preventDefault();
            themeToggle?.click();
            return;
        }

        // Combo "g + letra" → navegación rápida
        const now = Date.now();
        if (k === 'g') {
            lastKey = 'g';
            lastKeyTime = now;
            return;
        }
        if (lastKey === 'g' && (now - lastKeyTime) < 1200) {
            const routes = { d: '/dashboard', t: '/tasks', n: '/notes', k: '/tasks/board', c: '/tasks/calendar', l: '/labels' };
            if (routes[k]) {
                e.preventDefault();
                window.location.href = routes[k];
            }
            lastKey = '';
        }
    });

    // Búsqueda con debounce vía endpoint
    let searchTimer;
    input?.addEventListener('input', (e) => {
        clearTimeout(searchTimer);
        const q = e.target.value.trim();
        if (!q) {
            results.innerHTML = '<p class="search-empty">Escribe para buscar.</p>';
            return;
        }
        searchTimer = setTimeout(() => doSearch(q), 200);
    });

    const doSearch = async (q) => {
        try {
            const res = await fetch(`/search?q=${encodeURIComponent(q)}`, {
                headers: { 'Accept': 'application/json' }
            });
            const data = await res.json();
            renderResults(data);
        } catch (err) {
            results.innerHTML = '<p class="search-empty">Error al buscar.</p>';
        }
    };

    const renderResults = (data) => {
        const items = [...(data.tasks || []).map(t => ({...t, type: 'tarea', url: `/tasks/edit?id=${t.id}`})),
                       ...(data.notes || []).map(n => ({...n, type: 'nota', url: `/notes/edit?id=${n.id}`}))];

        if (items.length === 0) {
            results.innerHTML = '<p class="search-empty">Sin resultados.</p>';
            return;
        }

        results.innerHTML = items.map(item => `
            <a href="${item.url}" class="search-result">
                <span class="search-result-type">${item.type}</span>
                <span>${escapeHtml(item.title)}</span>
            </a>
        `).join('');
    };

    const escapeHtml = (str) => {
        const div = document.createElement('div');
        div.textContent = str;
        return div.innerHTML;
    };

    // ── Sonidos generados con Web Audio API ──────
    let audioCtx = null;
    const getAudioCtx = () => {
        if (!audioCtx) {
            audioCtx = new (window.AudioContext || window.webkitAudioContext)();
        }
        if (audioCtx.state === 'suspended') audioCtx.resume();
        return audioCtx;
    };

    const playTone = (freq, duration = 0.2, type = 'sine', volume = 0.3) => {
        try {
            const ctx = getAudioCtx();
            const osc = ctx.createOscillator();
            const gain = ctx.createGain();
            osc.type = type;
            osc.frequency.value = freq;
            gain.gain.value = volume;
            osc.connect(gain);
            gain.connect(ctx.destination);
            gain.gain.exponentialRampToValueAtTime(0.001, ctx.currentTime + duration);
            osc.start(ctx.currentTime);
            osc.stop(ctx.currentTime + duration);
        } catch (e) { /* sin permisos de audio */ }
    };

    const SOUNDS = {
        bell:  () => { playTone(880, 0.4, 'sine'); setTimeout(() => playTone(660, 0.5, 'sine'), 150); },
        chime: () => { [523, 659, 784].forEach((f, i) => setTimeout(() => playTone(f, 0.3, 'sine'), i * 130)); },
        ding:  () => { playTone(1568, 0.18, 'sine', 0.35); setTimeout(() => playTone(1318, 0.32, 'sine', 0.28), 100); },
        pop:   () => { playTone(440, 0.06, 'sine', 0.4); setTimeout(() => playTone(880, 0.08, 'sine', 0.35), 60); },
        beep:  () => { playTone(1000, 0.12, 'square', 0.2); setTimeout(() => playTone(1000, 0.12, 'square', 0.2), 180); },
    };

    const play = (name) => (SOUNDS[name] || SOUNDS.bell)();

    // Preview de sonidos en formulario
    document.querySelectorAll('.sound-test').forEach(btn => {
        btn.addEventListener('click', (e) => {
            e.preventDefault();
            play(btn.dataset.sound);
        });
    });

    // ── Toast de recordatorio ────────────────────
    const showToast = (reminder) => {
        const toast = document.createElement('div');
        toast.className = 'reminder-toast';
        toast.innerHTML = `
            <span class="reminder-toast-icon">🔔</span>
            <div class="reminder-toast-body">
                <div class="reminder-toast-title">Recordatorio</div>
                <div class="reminder-toast-text">${reminder.title.replace(/[<>]/g, '')}</div>
            </div>
            <button class="reminder-toast-close" title="Cerrar">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
            </button>
        `;
        document.body.appendChild(toast);

        const dismiss = () => {
            toast.style.opacity = '0';
            toast.style.transform = 'translateX(10px)';
            toast.style.transition = 'all .3s';
            setTimeout(() => toast.remove(), 300);
        };

        toast.querySelector('.reminder-toast-close').addEventListener('click', dismiss);
        setTimeout(dismiss, 8000);

        // Notificación nativa
        if ('Notification' in window && Notification.permission === 'granted') {
            new Notification('ORDO · Recordatorio', {
                body: reminder.title,
                icon: '/uploads/.gitkeep' // placeholder, opcional
            });
        }
    };

    // ── Polling de recordatorios vencidos ────────
    const firedIds = new Set();

    const checkReminders = async () => {
        try {
            const res = await fetch('/reminders/api/due', {
                headers: { 'Accept': 'application/json' }
            });
            if (!res.ok) return;
            const data = await res.json();
            for (const r of (data.reminders || [])) {
                if (firedIds.has(r.id)) continue;
                firedIds.add(r.id);
                showToast(r);
                play(r.sound || 'bell');
                // Marca como visto en el server
                fetch('/reminders/api/ack?id=' + r.id);
            }
        } catch (e) { /* silencioso */ }
    };

    // Solo si estamos logueados (existe el sidebar)
    if (document.querySelector('.sidebar')) {
        // Pedir permiso de notificaciones (una vez por sesión)
        if ('Notification' in window && Notification.permission === 'default') {
            // Pedir tras una interacción del usuario para evitar bloqueo
            document.addEventListener('click', function once() {
                Notification.requestPermission();
                document.removeEventListener('click', once);
            }, { once: true });
        }
        // Primer chequeo y luego cada 20s
        checkReminders();
        setInterval(checkReminders, 20000);
    }

    // ── Dashboard Widget System ──────────────────
    const grid          = document.getElementById('widgetGrid');
    const addBtn        = document.getElementById('addWidgetBtn');
    const editBtn       = document.getElementById('editLayoutBtn');
    const widgetModal   = document.getElementById('widgetModal');
    const widgetCatalog = document.getElementById('widgetCatalog');
    const closeModal    = document.getElementById('closeWidgetModal');

    if (grid) {
        const SIZE_CYCLE = ['small', 'medium', 'large', 'wide'];
        const SIZE_SPAN  = { small:[1,1], medium:[2,1], large:[2,2], wide:[4,1] };
        let editing = false;

        // Aplica el layout que devuelve el server tras cualquier mutación.
        // Esto garantiza que no haya solapamientos: si el server movió widgets
        // para resolver una colisión, aquí refleja esos cambios visualmente.
        const applyLayout = (layout) => {
            if (!layout || typeof layout !== 'object') return;
            for (const key in layout) {
                const w = grid.querySelector(`.widget[data-key="${key}"]`);
                if (!w) continue;
                const [cs, rs] = SIZE_SPAN[w.dataset.size] || [1, 1];
                const col = layout[key].col;
                const row = layout[key].row;
                w.dataset.col = col;
                w.dataset.row = row;
                w.style.gridColumn = `${col} / span ${cs}`;
                w.style.gridRow    = `${row} / span ${rs}`;
            }
        };

        const setEditingMode = (on) => {
            editing = on;
            grid.classList.toggle('is-editing', on);
            grid.querySelectorAll('.widget').forEach(w => {
                w.setAttribute('draggable', on ? 'true' : 'false');
            });
            editBtn.dataset.editing = on ? '1' : '0';
            editBtn.querySelector('span').textContent = on ? '✓ Listo' : 'Editar layout';
        };

        editBtn?.addEventListener('click', () => setEditingMode(!editing));

        // ─── Resize ciclar tamaño (solo en modo edición) ──────
        grid.addEventListener('click', async (e) => {
            const resizeBtn = e.target.closest('[data-resize]');
            const removeBtn = e.target.closest('[data-remove]');
            const w = e.target.closest('.widget');
            if (!w) return;

            // Las acciones de edición solo funcionan en modo edición
            if ((resizeBtn || removeBtn) && !editing) {
                e.preventDefault();
                return;
            }

            if (resizeBtn) {
                const idx = SIZE_CYCLE.indexOf(w.dataset.size);
                const next = SIZE_CYCLE[(idx + 1) % SIZE_CYCLE.length];
                w.dataset.size = next;
                w.classList.remove('widget-small','widget-medium','widget-large','widget-wide');
                w.classList.add('widget-' + next);

                // Actualización optimista — el server puede reubicar si genera colisión
                const [cs, rs] = SIZE_SPAN[next] || [1,1];
                let col = +w.dataset.col;
                if (col + cs - 1 > 4) col = 5 - cs;
                w.dataset.col = col;
                w.style.gridColumn = `${col} / span ${cs}`;
                w.style.gridRow    = `${w.dataset.row} / span ${rs}`;

                const res = await fetch('/widgets/resize', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ key: w.dataset.key, size: next }),
                }).then(r => r.json()).catch(() => null);
                if (res?.layout) applyLayout(res.layout);
                return;
            }

            if (removeBtn) {
                if (!confirm('¿Quitar este widget del dashboard?')) return;
                const res = await fetch('/widgets/remove', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ key: w.dataset.key }),
                }).then(r => r.json()).catch(() => null);
                w.style.opacity = '0';
                w.style.transform = 'scale(.9)';
                setTimeout(() => {
                    w.remove();
                    // Tras eliminar, aplica el layout recompactado del server
                    if (res?.layout) applyLayout(res.layout);
                }, 200);
                return;
            }
        });

        // ─── Drag libre con snapping al grid ────
        let dragEl = null;
        let ghostEl = null;
        let dragStart = { col: 1, row: 1 };

        const cellFromMouse = (e) => {
            const rect = grid.getBoundingClientRect();
            const cols = 4;
            const cellW = rect.width / cols;
            // Altura típica de una fila + gap
            const sample = grid.querySelector('.widget');
            const rowH = sample ? sample.getBoundingClientRect().height + 16 : 200;
            const x = e.clientX - rect.left;
            const y = e.clientY - rect.top;
            const col = Math.max(1, Math.min(cols, Math.floor(x / cellW) + 1));
            const row = Math.max(1, Math.floor(y / rowH) + 1);
            return { col, row };
        };

        // Detecta widgets que colisionarían si el rect (col..col+cs-1, row..row+rs-1)
        // se colocara ahí. Devuelve TODOS los que se solapan, no solo uno.
        const widgetsInRect = (col, row, cs, rs, except = null) => {
            return Array.from(grid.querySelectorAll('.widget')).filter(w => {
                if (w === except) return false;
                const wc = +w.dataset.col;
                const wr = +w.dataset.row;
                const [wcs, wrs] = SIZE_SPAN[w.dataset.size] || [1,1];
                // Test de intersección de rectángulos
                return !(col + cs - 1 < wc || col > wc + wcs - 1 ||
                         row + rs - 1 < wr || row > wr + wrs - 1);
            });
        };

        grid.addEventListener('dragstart', (e) => {
            const w = e.target.closest('.widget');
            if (!w || !editing) { e.preventDefault(); return; }
            dragEl = w;
            dragStart = { col: +w.dataset.col, row: +w.dataset.row };
            w.classList.add('is-dragging');
            e.dataTransfer.effectAllowed = 'move';
            // crear ghost preview
            if (!ghostEl) {
                ghostEl = document.createElement('div');
                ghostEl.className = 'widget-ghost';
                grid.appendChild(ghostEl);
            }
            const [cs, rs] = SIZE_SPAN[w.dataset.size] || [1,1];
            ghostEl.style.gridColumn = w.style.gridColumn;
            ghostEl.style.gridRow    = w.style.gridRow;
            ghostEl.hidden = false;
        });

        grid.addEventListener('dragover', (e) => {
            if (!dragEl) return;
            e.preventDefault();
            const { col, row } = cellFromMouse(e);
            const [cs, rs] = SIZE_SPAN[dragEl.dataset.size] || [1,1];
            const clampedCol = col + cs - 1 > 4 ? 5 - cs : col;
            ghostEl.style.gridColumn = `${clampedCol} / span ${cs}`;
            ghostEl.style.gridRow    = `${row} / span ${rs}`;
        });

        grid.addEventListener('drop', async (e) => {
            if (!dragEl) return;
            e.preventDefault();
            const { col, row } = cellFromMouse(e);
            const [cs, rs] = SIZE_SPAN[dragEl.dataset.size] || [1, 1];
            // Clamp horizontal: el widget no puede salirse del grid de 4 columnas
            const clampedCol = col + cs - 1 > 4 ? 5 - cs : col;

            // Detecta colisiones del RECT completo, no de una sola celda
            const overlaps = widgetsInRect(clampedCol, row, cs, rs, dragEl);

            // Swap solo si hay un único conflicto y tamaños iguales (encaja perfecto)
            if (overlaps.length === 1 && overlaps[0].dataset.size === dragEl.dataset.size) {
                const target = overlaps[0];
                const res = await fetch('/widgets/swap', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ a: dragEl.dataset.key, b: target.dataset.key }),
                }).then(r => r.json()).catch(() => null);
                if (res?.layout) applyLayout(res.layout);
            } else {
                // Manda la intención al server; éste resolverá colisiones vía relayout
                const res = await fetch('/widgets/position', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({
                        key: dragEl.dataset.key,
                        col: clampedCol,
                        row: row,
                    }),
                }).then(r => r.json()).catch(() => null);
                if (res?.layout) applyLayout(res.layout);
            }
        });

        grid.addEventListener('dragend', () => {
            dragEl?.classList.remove('is-dragging');
            dragEl = null;
            if (ghostEl) ghostEl.hidden = true;
        });

        // ─── Add widget modal ──────────────────
        const openModal = async () => {
            widgetModal.hidden = false;
            const res = await fetch('/widgets/available');
            const data = await res.json();
            widgetCatalog.innerHTML = data.widgets.map(w => `
                <button type="button" class="widget-cat-item ${w.visible ? 'is-added' : ''}" data-add-key="${w.key}" ${w.visible ? 'disabled' : ''}>
                    <span class="wc-icon">${w.icon}</span>
                    <div class="wc-info">
                        <strong>${w.title}</strong>
                        <small>${w.description}</small>
                    </div>
                    <span class="wc-status">${w.visible ? '✓ Añadido' : '+'}</span>
                </button>
            `).join('');
        };

        addBtn?.addEventListener('click', openModal);
        closeModal?.addEventListener('click', () => widgetModal.hidden = true);
        widgetModal?.addEventListener('click', (e) => {
            if (e.target === widgetModal) widgetModal.hidden = true;
        });

        widgetCatalog?.addEventListener('click', async (e) => {
            const btn = e.target.closest('[data-add-key]');
            if (!btn || btn.disabled) return;
            const key = btn.dataset.addKey;
            await fetch('/widgets/add', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ key }),
            });
            // Recargar dashboard para que aparezca el widget renderizado
            location.reload();
        });

        // ─── Clock widget ──────────────────────
        const updateClock = () => {
            grid.querySelectorAll('[data-clock]').forEach(c => {
                const now = new Date();
                const t = c.querySelector('[data-clock-time]');
                const d = c.querySelector('[data-clock-date]');
                if (t) t.textContent = now.toLocaleTimeString('es', { hour: '2-digit', minute: '2-digit' });
                if (d) d.textContent = now.toLocaleDateString('es', { weekday: 'long', day: 'numeric', month: 'long' });
            });
        };
        updateClock();
        setInterval(updateClock, 1000);

        // ─── Pomodoro widget ───────────────────
        grid.querySelectorAll('[data-pomodoro]').forEach(pom => {
            const display = pom.querySelector('[data-pomodoro-time]');
            const toggleBtn = pom.querySelector('[data-pomodoro-toggle]');
            const resetBtn  = pom.querySelector('[data-pomodoro-reset]');
            const modeBtns  = pom.querySelectorAll('[data-pomodoro-set]');
            const ring      = pom.querySelector('.wp-progress');
            const DASH = 326.7;

            let totalSec = 25 * 60;
            let remaining = totalSec;
            let timer = null;
            let running = false;

            const render = () => {
                const m = Math.floor(remaining / 60);
                const s = remaining % 60;
                display.textContent = `${String(m).padStart(2,'0')}:${String(s).padStart(2,'0')}`;
                if (ring) {
                    const pct = remaining / totalSec;
                    ring.style.strokeDashoffset = (DASH * (1 - pct)).toFixed(2);
                }
            };

            const setMode = (mins) => {
                stop();
                totalSec = mins * 60;
                remaining = totalSec;
                modeBtns.forEach(b => b.classList.toggle('is-active', parseInt(b.dataset.pomodoroSet) === mins));
                render();
            };

            const start = () => {
                running = true;
                toggleBtn.textContent = '⏸ Pausar';
                timer = setInterval(() => {
                    remaining--;
                    if (remaining <= 0) {
                        stop();
                        remaining = 0;
                        playPomodoroBeep();
                    }
                    render();
                }, 1000);
            };

            const stop = () => {
                running = false;
                toggleBtn.textContent = '▶ Iniciar';
                clearInterval(timer);
            };

            const playPomodoroBeep = () => {
                try {
                    const ctx = new (window.AudioContext || window.webkitAudioContext)();
                    [880, 660, 880].forEach((f, i) => setTimeout(() => {
                        const o = ctx.createOscillator();
                        const g = ctx.createGain();
                        o.frequency.value = f;
                        g.gain.value = 0.25;
                        o.connect(g); g.connect(ctx.destination);
                        g.gain.exponentialRampToValueAtTime(0.001, ctx.currentTime + 0.4);
                        o.start();
                        o.stop(ctx.currentTime + 0.4);
                    }, i * 250));
                } catch (e) { /* sin audio */ }
            };

            toggleBtn?.addEventListener('click', () => running ? stop() : start());
            resetBtn?.addEventListener('click', () => { stop(); remaining = totalSec; render(); });
            modeBtns.forEach(b => b.addEventListener('click', () => setMode(parseInt(b.dataset.pomodoroSet))));

            render();
        });

        // ─── Weather widget (Open-Meteo, sin API key) ──
        grid.querySelectorAll('[data-weather]').forEach(async (w) => {
            const lat = w.dataset.lat;
            const lon = w.dataset.lon;
            const loading = w.querySelector('.ww-loading');
            const body    = w.querySelector('.ww-body');
            const icon    = w.querySelector('[data-weather-icon]');
            const temp    = w.querySelector('[data-weather-temp]');
            const desc    = w.querySelector('[data-weather-desc]');

            const iconMap = {
                0:['☀️','Despejado'], 1:['🌤️','Mayormente despejado'], 2:['⛅','Parcialmente nublado'], 3:['☁️','Nublado'],
                45:['🌫️','Niebla'], 48:['🌫️','Niebla'], 51:['🌦️','Lluvia ligera'], 53:['🌦️','Lluvia'], 55:['🌧️','Lluvia fuerte'],
                61:['🌧️','Lluvia'], 63:['🌧️','Lluvia'], 65:['🌧️','Lluvia intensa'],
                71:['🌨️','Nieve'], 73:['🌨️','Nieve'], 75:['❄️','Nieve fuerte'],
                80:['🌦️','Chubascos'], 81:['🌦️','Chubascos'], 82:['⛈️','Tormenta'],
                95:['⛈️','Tormenta'], 96:['⛈️','Tormenta granizo'], 99:['⛈️','Tormenta fuerte']
            };

            try {
                const res = await fetch(`https://api.open-meteo.com/v1/forecast?latitude=${lat}&longitude=${lon}&current_weather=true`);
                const d = await res.json();
                if (d.current_weather) {
                    const c = iconMap[d.current_weather.weathercode] || ['🌡️', 'Tiempo'];
                    icon.textContent = c[0];
                    temp.textContent = Math.round(d.current_weather.temperature) + '°';
                    desc.textContent = c[1];
                    loading.hidden = true;
                    body.hidden = false;
                }
            } catch (e) {
                loading.textContent = 'Sin conexión';
            }
        });

        grid.querySelectorAll('[data-weather-settings]').forEach(btn => {
            btn.addEventListener('click', async () => {
                const city = prompt('Nombre de tu ciudad:', 'Bogotá');
                if (!city) return;
                try {
                    const res  = await fetch(`https://geocoding-api.open-meteo.com/v1/search?name=${encodeURIComponent(city)}&count=1`);
                    const data = await res.json();
                    if (!data.results || !data.results[0]) {
                        alert('Ciudad no encontrada');
                        return;
                    }
                    const r = data.results[0];
                    await fetch('/widgets/config', {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json' },
                        body: JSON.stringify({ key: 'weather', config: { lat: r.latitude, lon: r.longitude, city: r.name } }),
                    });
                    location.reload();
                } catch (e) { alert('Error consultando geocoding'); }
            });
        });

        // ─── Spotify widget settings ──────────
        grid.querySelectorAll('[data-spotify-settings]').forEach(btn => {
            btn.addEventListener('click', async () => {
                const url = prompt('Pega un link de Spotify (playlist, álbum o track):', 'https://open.spotify.com/playlist/37i9dQZF1DXcBWIGoYBM5M');
                if (!url) return;
                const m = url.match(/spotify\.com\/(playlist|album|track|episode|show)\/([A-Za-z0-9]+)/);
                if (!m) { alert('Link no válido'); return; }
                await fetch('/widgets/config', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ key: 'spotify', config: { type: m[1], embed: m[2] } }),
                });
                location.reload();
            });
        });
    }

    // ── Flash auto-dismiss ───────────────────────
    const flash = document.querySelector('.flash');
    if (flash) {
        setTimeout(() => {
            flash.style.opacity = '0';
            flash.style.transition = 'opacity .3s';
            setTimeout(() => flash.remove(), 300);
        }, 3000);
    }

    // ── Notes WYSIWYG (edición directa estilo Notion) ────
    const notionPage = document.querySelector('.notion-page[data-id]');
    if (notionPage) {
        const noteId      = notionPage.dataset.id;
        const titleEl     = notionPage.querySelector('.notion-page-title');
        const emojiBtnEl  = notionPage.querySelector('#emojiBtn');
        const renderedEl  = notionPage.querySelector('#renderedContent');
        const saveStatus  = notionPage.querySelector('#saveStatus');
        const updatedAtEl = notionPage.querySelector('#updatedAt');
        const coverEl     = notionPage.querySelector('#coverEl');
        const changeColor = notionPage.querySelector('#changeColorBtn');
        const colorFloat  = notionPage.querySelector('#colorPickerFloat');
        const toolbar     = notionPage.querySelector('[data-wysiwyg-toolbar]');
        const sidebarItem = document.querySelector('.notes-list-item.is-active');

        let saveTimer = null;
        let saving = false;

        const setStatus = (txt, dim = false) => {
            if (!saveStatus) return;
            saveStatus.textContent = txt;
            saveStatus.classList.toggle('is-dim', dim);
        };

        const saveField = async (payload) => {
            if (saving) return;
            saving = true;
            setStatus('Guardando…', true);
            try {
                const res = await fetch(`/notes/api/update?id=${noteId}`, {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify(payload),
                });
                const data = await res.json();
                if (data.ok) {
                    setStatus('Guardado');
                    if (data.updated_at && updatedAtEl) {
                        const d = new Date(data.updated_at.replace(' ', 'T'));
                        updatedAtEl.textContent = 'Actualizado ' +
                            d.toLocaleDateString('es', { day:'2-digit', month:'2-digit', year:'numeric' }) +
                            ' ' + d.toLocaleTimeString('es', { hour:'2-digit', minute:'2-digit' });
                    }
                } else {
                    setStatus('Error al guardar');
                }
            } catch (e) {
                setStatus('Sin conexión');
            } finally {
                saving = false;
            }
        };

        const debounceSave = (payload, delay = 900) => {
            clearTimeout(saveTimer);
            setStatus('Escribiendo…', true);
            saveTimer = setTimeout(() => saveField(payload), delay);
        };

        // ─── HTML → Markdown ──────────
        const htmlToMd = (root) => {
            const walk = (n) => {
                if (n.nodeType === 3) return n.textContent; // text
                if (n.nodeType !== 1) return '';
                const tag = n.tagName.toLowerCase();
                const inner = () => Array.from(n.childNodes).map(walk).join('');

                switch (tag) {
                    case 'h1': return '# '   + inner().trim() + '\n\n';
                    case 'h2': return '## '  + inner().trim() + '\n\n';
                    case 'h3': return '### ' + inner().trim() + '\n\n';
                    case 'p':  return inner().trim() + '\n\n';
                    case 'br': return '\n';
                    case 'hr': return '---\n\n';
                    case 'blockquote': return '> ' + inner().trim().replace(/\n/g, '\n> ') + '\n\n';
                    case 'strong': case 'b': return '**' + inner() + '**';
                    case 'em':     case 'i': return '_'  + inner() + '_';
                    case 'del':    case 's': case 'strike': return '~~' + inner() + '~~';
                    case 'u': return '<u>' + inner() + '</u>';
                    case 'code':
                        if (n.parentElement?.tagName.toLowerCase() === 'pre') return inner();
                        return '`' + inner() + '`';
                    case 'pre': {
                        const code = n.querySelector('code');
                        return '```\n' + (code ? code.textContent : n.textContent) + '\n```\n\n';
                    }
                    case 'ul': {
                        const isCheck = n.classList.contains('md-check') ||
                                        n.querySelector(':scope > li > label > input[type=checkbox]') ||
                                        n.querySelector(':scope > li > input[type=checkbox]');
                        let s = '';
                        n.querySelectorAll(':scope > li').forEach(li => {
                            if (isCheck) {
                                const cb = li.querySelector('input[type="checkbox"]');
                                const ck = cb && cb.checked ? 'x' : ' ';
                                const txt = (li.querySelector('span') || li).textContent.trim();
                                s += `- [${ck}] ${txt}\n`;
                            } else {
                                s += '- ' + walkInline(li).trim() + '\n';
                            }
                        });
                        return s + '\n';
                    }
                    case 'ol': {
                        let s = ''; let i = 1;
                        n.querySelectorAll(':scope > li').forEach(li => {
                            s += `${i}. ${walkInline(li).trim()}\n`;
                            i++;
                        });
                        return s + '\n';
                    }
                    case 'a': return '[' + inner() + '](' + (n.getAttribute('href') || '') + ')';
                    case 'img': return '![' + (n.alt || '') + '](' + n.src + ')\n';
                    case 'figure': return inner();
                    case 'figcaption': return '';
                    case 'iframe': {
                        const src = n.src || '';
                        if (src.includes('youtube.com/embed/')) {
                            const id = src.split('/embed/')[1].split(/[?&]/)[0];
                            return `https://www.youtube.com/watch?v=${id}\n\n`;
                        }
                        if (src.includes('player.vimeo.com/video/')) {
                            const id = src.split('/video/')[1].split(/[?&]/)[0];
                            return `https://vimeo.com/${id}\n\n`;
                        }
                        return '';
                    }
                    case 'div':
                        if (n.classList.contains('md-embed')) return inner();
                        // div suelto del navegador (línea nueva)
                        return inner() + (n.nextSibling ? '\n' : '');
                    case 'label':
                    case 'span':
                        return inner();
                    default:
                        return inner();
                }
            };
            const walkInline = (el) => Array.from(el.childNodes)
                .filter(n => !(n.nodeType === 1 && n.tagName === 'INPUT'))
                .map(walk).join('');

            return Array.from(root.childNodes).map(walk).join('')
                .replace(/\n{3,}/g, '\n\n').trim();
        };

        const saveBody = () => {
            const md = htmlToMd(renderedEl);
            renderedEl.dataset.raw = md;
            debounceSave({ content: md });
        };

        // ─── Título ────────────────────
        titleEl?.addEventListener('input', () => {
            const t = titleEl.textContent.trim() || 'Sin título';
            debounceSave({ title: t });
            if (sidebarItem) sidebarItem.querySelector('.notes-list-title').textContent = t;
        });

        titleEl?.addEventListener('keydown', (e) => {
            if (e.key === 'Enter') {
                e.preventDefault();
                renderedEl?.focus();
            }
        });

        // ─── Body editable ─────────────
        renderedEl?.addEventListener('input', saveBody);

        // Checkboxes interactivos
        renderedEl?.addEventListener('change', (e) => {
            const cb = e.target.closest('input[type="checkbox"]');
            if (!cb) return;
            const li = cb.closest('li');
            if (li) li.classList.toggle('is-done', cb.checked);
            saveBody();
        });

        // Click en checkbox: que no entre en modo edición de texto
        renderedEl?.addEventListener('mousedown', (e) => {
            if (e.target.closest('input[type="checkbox"]')) {
                e.stopPropagation();
            }
        });

        // ─── Toolbar (execCommand) ─────
        toolbar?.addEventListener('click', (e) => {
            const btn = e.target.closest('button[data-cmd]');
            if (!btn) return;
            e.preventDefault();
            const cmd = btn.dataset.cmd;
            const arg = btn.dataset.arg;

            renderedEl.focus();

            if (cmd === 'insertChecklist') {
                // Inserta una checklist UL.md-check
                const html = '<ul class="md-check"><li><label><input type="checkbox"><span>Item</span></label></li></ul>';
                document.execCommand('insertHTML', false, html);
            } else if (cmd === 'insertLink') {
                const url = prompt('URL del enlace:');
                if (url) document.execCommand('createLink', false, url);
            } else if (cmd === 'insertImage') {
                const url = prompt('URL de la imagen:');
                if (url) document.execCommand('insertHTML', false,
                    `<figure class="md-figure"><img src="${url}" alt="" loading="lazy"></figure>`);
            } else if (cmd === 'insertEmbed') {
                const url = prompt('URL de YouTube o Vimeo:');
                if (url) {
                    let embed = null;
                    const yt = url.match(/(?:youtube\.com\/watch\?v=|youtu\.be\/|youtube\.com\/embed\/)([A-Za-z0-9_-]{6,})/);
                    const vm = url.match(/vimeo\.com\/(?:video\/)?(\d+)/);
                    if (yt) embed = `<div class="md-embed"><iframe src="https://www.youtube.com/embed/${yt[1]}" frameborder="0" allowfullscreen></iframe></div>`;
                    else if (vm) embed = `<div class="md-embed"><iframe src="https://player.vimeo.com/video/${vm[1]}" frameborder="0" allowfullscreen></iframe></div>`;
                    if (embed) document.execCommand('insertHTML', false, embed);
                }
            } else {
                document.execCommand(cmd, false, arg || null);
            }
            saveBody();
        });

        // ─── Atajos de teclado ──────────
        renderedEl?.addEventListener('keydown', (e) => {
            const isMac = navigator.platform.toUpperCase().includes('MAC');
            const ctrl = isMac ? e.metaKey : e.ctrlKey;
            if (!ctrl) return;
            const k = e.key.toLowerCase();
            if (k === 'b') { e.preventDefault(); document.execCommand('bold'); saveBody(); }
            else if (k === 'i') { e.preventDefault(); document.execCommand('italic'); saveBody(); }
            else if (k === 'u') { e.preventDefault(); document.execCommand('underline'); saveBody(); }
            else if (k === 's') { e.preventDefault(); clearTimeout(saveTimer); saveBody(); }
        });

        // ─── Emoji ──────────────────────
        if (emojiBtnEl) {
            const picker = document.getElementById('emojiPicker');

            emojiBtnEl.addEventListener('click', (e) => {
                e.stopPropagation();
                if (picker) picker.hidden = !picker.hidden;
            });

            picker?.addEventListener('click', (e) => {
                const cell = e.target.closest('.emoji-cell');
                if (!cell) return;
                const newEmoji = cell.dataset.emoji;
                emojiBtnEl.textContent = newEmoji;
                emojiBtnEl.dataset.emoji = newEmoji;
                picker.hidden = true;
                saveField({ emoji: newEmoji });
                if (sidebarItem) sidebarItem.querySelector('.notes-list-emoji').textContent = newEmoji;
            });

            document.addEventListener('click', (e) => {
                if (picker && !picker.hidden && !picker.contains(e.target) && e.target !== emojiBtnEl) {
                    picker.hidden = true;
                }
            });
        }

        // ─── Cover color ────────────────
        changeColor?.addEventListener('click', (e) => {
            e.stopPropagation();
            colorFloat.hidden = !colorFloat.hidden;
        });

        colorFloat?.addEventListener('click', (e) => {
            const dot = e.target.closest('.color-dot');
            if (!dot) return;
            const newColor = dot.dataset.color;
            coverEl.style.backgroundColor = newColor;
            colorFloat.querySelectorAll('.color-dot').forEach(d => d.removeAttribute('data-active'));
            dot.setAttribute('data-active', '1');
            colorFloat.hidden = true;
            saveField({ color: newColor });
        });

        document.addEventListener('click', (e) => {
            if (colorFloat && !colorFloat.hidden &&
                !colorFloat.contains(e.target) && e.target !== changeColor) {
                colorFloat.hidden = true;
            }
        });
    }

    // ── Emoji Picker (notas) ─────────────────────
    const emojiBtn    = document.getElementById('emojiBtn');
    const emojiPicker = document.getElementById('emojiPicker');
    const emojiInput  = document.getElementById('emojiInput');

    if (emojiBtn && emojiPicker && emojiInput) {
        emojiBtn.addEventListener('click', (e) => {
            e.stopPropagation();
            emojiPicker.hidden = !emojiPicker.hidden;
        });

        emojiPicker.addEventListener('click', (e) => {
            const cell = e.target.closest('.emoji-cell');
            if (!cell) return;
            const emoji = cell.dataset.emoji;
            emojiBtn.textContent = emoji;
            emojiInput.value     = emoji;
            emojiPicker.hidden   = true;
        });

        document.addEventListener('click', (e) => {
            if (!emojiPicker.contains(e.target) && e.target !== emojiBtn) {
                emojiPicker.hidden = true;
            }
        });
    }

    // ── Editor Toolbar (Markdown) ────────────────
    document.querySelectorAll('.editor-toolbar').forEach(bar => {
        const targetId = bar.dataset.target;
        const ta = document.getElementById(targetId);
        if (!ta) return;

        const wrap = (before, after = before) => {
            const { selectionStart: s, selectionEnd: e, value: v } = ta;
            const sel = v.slice(s, e) || 'texto';
            ta.value = v.slice(0, s) + before + sel + after + v.slice(e);
            ta.focus();
            ta.setSelectionRange(s + before.length, s + before.length + sel.length);
        };

        const prefixLine = (prefix) => {
            const { selectionStart: s, value: v } = ta;
            const lineStart = v.lastIndexOf('\n', s - 1) + 1;
            const lineEnd = v.indexOf('\n', s);
            const end = lineEnd === -1 ? v.length : lineEnd;
            const line = v.slice(lineStart, end);
            const newLine = prefix + line;
            ta.value = v.slice(0, lineStart) + newLine + v.slice(end);
            ta.focus();
            ta.setSelectionRange(lineStart + prefix.length, lineStart + newLine.length);
        };

        const insertAt = (txt) => {
            const { selectionStart: s, value: v } = ta;
            ta.value = v.slice(0, s) + txt + v.slice(s);
            ta.focus();
            ta.setSelectionRange(s + txt.length, s + txt.length);
        };

        bar.addEventListener('click', (e) => {
            const btn = e.target.closest('button[data-md]');
            if (!btn) return;
            e.preventDefault();
            const action = btn.dataset.md;

            switch (action) {
                case 'bold':      wrap('**'); break;
                case 'italic':    wrap('_');  break;
                case 'strike':    wrap('~~'); break;
                case 'code':      wrap('`');  break;
                case 'h1':        prefixLine('# ');  break;
                case 'h2':        prefixLine('## '); break;
                case 'h3':        prefixLine('### ');break;
                case 'ul':        prefixLine('- ');  break;
                case 'ol':        prefixLine('1. '); break;
                case 'check':     prefixLine('- [ ] '); break;
                case 'quote':     prefixLine('> ');  break;
                case 'codeblock': insertAt('\n```\ncódigo\n```\n'); break;
                case 'hr':        insertAt('\n---\n'); break;
                case 'link':      wrap('[', '](https://)'); break;
            }
        });
    });

    // ── Kanban Drag & Drop ───────────────────────
    const kanban = document.getElementById('kanban');
    if (kanban) {
        let dragId = null;
        let dragCard = null;

        kanban.addEventListener('dragstart', (e) => {
            const card = e.target.closest('.kanban-card');
            if (!card) return;
            dragId = card.dataset.id;
            dragCard = card;
            card.classList.add('is-dragging');
            e.dataTransfer.effectAllowed = 'move';
        });

        kanban.addEventListener('dragend', () => {
            dragCard?.classList.remove('is-dragging');
            document.querySelectorAll('.kanban-list').forEach(l => l.classList.remove('is-drag-over'));
            dragId = null;
            dragCard = null;
        });

        kanban.addEventListener('dragover', (e) => {
            const list = e.target.closest('.kanban-list');
            if (!list) return;
            e.preventDefault();
            list.classList.add('is-drag-over');
        });

        kanban.addEventListener('dragleave', (e) => {
            const list = e.target.closest('.kanban-list');
            if (list && !list.contains(e.relatedTarget)) {
                list.classList.remove('is-drag-over');
            }
        });

        kanban.addEventListener('drop', async (e) => {
            const list = e.target.closest('.kanban-list');
            if (!list || !dragId || !dragCard) return;
            e.preventDefault();

            const newStatus = list.dataset.status;
            const oldList = dragCard.parentElement;
            if (oldList === list) {
                list.classList.remove('is-drag-over');
                return;
            }

            // Mover en DOM
            const emptyMsg = list.querySelector('.kanban-empty');
            emptyMsg?.remove();
            list.appendChild(dragCard);
            list.classList.remove('is-drag-over');

            // Recontar
            const updateCount = (el) => {
                const col = el.closest('.kanban-column');
                if (!col) return;
                const count = col.querySelectorAll('.kanban-card').length;
                col.querySelector('.kanban-count').textContent = count;
                if (count === 0 && !col.querySelector('.kanban-empty')) {
                    const p = document.createElement('p');
                    p.className = 'kanban-empty';
                    p.textContent = 'Arrastra tareas aquí';
                    col.querySelector('.kanban-list').appendChild(p);
                }
            };
            updateCount(list);
            updateCount(oldList);

            // Persistir
            try {
                await fetch('/tasks/move', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ id: dragId, status: newStatus })
                });
            } catch (err) {
                console.error('Error moviendo tarea:', err);
            }
        });
    }
})();
