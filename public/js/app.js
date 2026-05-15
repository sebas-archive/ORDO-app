// NotionApp - Interacciones cliente
(() => {
    'use strict';

    const html = document.documentElement;

    // ── Cookie helpers ───────────────────────────
    const setCookie = (name, value, days = 365) => {
        const expires = new Date(Date.now() + days * 864e5).toUTCString();
        document.cookie = `${name}=${value}; expires=${expires}; path=/; SameSite=Lax`;
    };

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
            const routes = { d: '/dashboard', t: '/tasks', n: '/notes', k: '/tasks/board', c: '/tasks/calendar', l: '/labels', p: '/templates' };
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

    // ── Flash auto-dismiss ───────────────────────
    const flash = document.querySelector('.flash');
    if (flash) {
        setTimeout(() => {
            flash.style.opacity = '0';
            flash.style.transition = 'opacity .3s';
            setTimeout(() => flash.remove(), 300);
        }, 3000);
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
