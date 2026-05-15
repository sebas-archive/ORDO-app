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

    document.addEventListener('keydown', (e) => {
        const isMac = navigator.platform.toUpperCase().includes('MAC');
        const ctrlKey = isMac ? e.metaKey : e.ctrlKey;

        // Ctrl/Cmd + K → abrir búsqueda
        if (ctrlKey && e.key.toLowerCase() === 'k') {
            e.preventDefault();
            if (modal?.hidden) openSearch(); else closeSearch();
        }

        // Esc → cerrar modal
        if (e.key === 'Escape' && modal && !modal.hidden) {
            closeSearch();
        }

        // Ctrl/Cmd + N → nueva tarea
        if (ctrlKey && e.key.toLowerCase() === 'n') {
            e.preventDefault();
            window.location.href = '/tasks/create';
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
})();
