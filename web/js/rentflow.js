const RentFlow = {
    openModal(id) {
        const el = document.getElementById(id);
        if (el && typeof bootstrap !== 'undefined') {
            bootstrap.Modal.getOrCreateInstance(el).show();
        }
    },

    destroyCharts() {
        if (typeof Chart === 'undefined') return;
        document.querySelectorAll('#rf-pjax-container canvas').forEach(function (canvas) {
            const chart = Chart.getChart(canvas);
            if (chart) chart.destroy();
        });
    },

    syncNavActiveState() {
        const path = window.location.pathname + window.location.search;

        document.querySelectorAll('#rfNavList .rf-nav-link.active, #rfNavList .rf-nav-sublink.active').forEach(function (el) {
            el.classList.remove('active');
        });
        document.querySelectorAll('#rfNavList [data-nav-group].is-active').forEach(function (group) {
            group.classList.remove('is-active');
        });

        let best = null;
        let bestLen = 0;

        document.querySelectorAll('#rfNavList a[href]').forEach(function (link) {
            const href = link.getAttribute('href');
            if (!href || href.charAt(0) === '#' || href.indexOf('mailto:') === 0) return;

            let linkPath;
            try {
                linkPath = new URL(link.href, window.location.origin).pathname
                    + new URL(link.href, window.location.origin).search;
            } catch (e) {
                return;
            }

            if (path === linkPath || (path.indexOf(linkPath) === 0 && linkPath.length > bestLen)) {
                best = link;
                bestLen = linkPath.length;
            }
        });

        if (!best) return;

        best.classList.add('active');
        const group = best.closest('[data-nav-group]');
        if (group) {
            group.classList.add('open', 'is-active');
            const toggle = group.querySelector('[data-nav-toggle]');
            if (toggle) toggle.setAttribute('aria-expanded', 'true');
        }
    },

    bindPjax() {
        if (typeof jQuery === 'undefined' || !jQuery.support.pjax) return;

        const container = '#rf-pjax-container';

        jQuery(document)
            .off('pjax:send.rf', container)
            .on('pjax:send.rf', container, function () {
                const el = document.getElementById('rf-pjax-container');
                if (el) el.classList.add('rf-pjax-loading');
                RentFlow.destroyCharts();
            })
            .off('pjax:complete.rf', container)
            .on('pjax:complete.rf', container, function () {
                const el = document.getElementById('rf-pjax-container');
                if (el) el.classList.remove('rf-pjax-loading');
            })
            .off('pjax:success.rf', container)
            .on('pjax:success.rf', container, function () {
                RentFlow.syncNavActiveState();
                const sidebar = document.querySelector('.rf-sidebar');
                if (sidebar) sidebar.classList.remove('open');
                window.scrollTo(0, 0);
            });
    },
};

document.addEventListener('DOMContentLoaded', function () {
    document.addEventListener('click', function (e) {
        const btn = e.target.closest('.rf-auth-password-toggle');
        if (!btn) return;
        const input = document.getElementById(btn.dataset.target);
        if (!input) return;
        const show = input.type === 'password';
        input.type = show ? 'text' : 'password';
        const icon = btn.querySelector('i');
        if (icon) icon.className = show ? 'typcn typcn-eye-outline' : 'typcn typcn-eye';
        btn.setAttribute('aria-label', show ? 'Hide password' : 'Show password');
    });

    const sidebar = document.querySelector('.rf-sidebar');
    const toggle = document.querySelector('.rf-sidebar-toggle');
    const mobileToggle = document.querySelector('.rf-mobile-menu');

    if (toggle && sidebar) {
        toggle.addEventListener('click', function () {
            sidebar.classList.toggle('open');
        });
    }

    if (mobileToggle && sidebar) {
        mobileToggle.addEventListener('click', function () {
            sidebar.classList.toggle('open');
        });
    }

    document.addEventListener('click', function (e) {
        if (window.innerWidth <= 991 && sidebar && sidebar.classList.contains('open')) {
            if (!sidebar.contains(e.target) && !e.target.closest('.rf-mobile-menu')) {
                sidebar.classList.remove('open');
            }
        }
    });

    document.addEventListener('input', function (e) {
        if (!e.target.matches('.rf-table-search')) return;
        const q = e.target.value.toLowerCase();
        const table = e.target.closest('.rf-card')?.querySelector('.rf-table');
        if (!table) return;
        table.querySelectorAll('tbody tr').forEach(function (row) {
            row.style.display = row.textContent.toLowerCase().includes(q) ? '' : 'none';
        });
    });

    document.addEventListener('click', function (e) {
        const btn = e.target.closest('[data-nav-toggle]');
        if (!btn) return;
        e.preventDefault();
        const group = btn.closest('[data-nav-group]');
        if (!group) return;

        const isOpen = group.classList.contains('open');
        document.querySelectorAll('#rfNavList [data-nav-group].open').forEach(function (other) {
            if (other !== group) {
                other.classList.remove('open');
                const otherBtn = other.querySelector('[data-nav-toggle]');
                if (otherBtn) otherBtn.setAttribute('aria-expanded', 'false');
            }
        });

        group.classList.toggle('open', !isOpen);
        btn.setAttribute('aria-expanded', !isOpen ? 'true' : 'false');
    });

    document.addEventListener('input', function (e) {
        if (e.target.id !== 'rfSidebarSearch') return;
        const q = e.target.value.toLowerCase();
        document.querySelectorAll('#rfNavList [data-nav-link]').forEach(function (link) {
            const label = link.getAttribute('data-label') || link.textContent.toLowerCase();
            link.style.display = label.includes(q) ? '' : 'none';
        });
        document.querySelectorAll('#rfNavList [data-nav-group]').forEach(function (group) {
            const visible = Array.from(group.querySelectorAll('.rf-nav-sublink')).some(function (link) {
                return link.style.display !== 'none';
            });
            const toggleBtn = group.querySelector('.rf-nav-toggle');
            if (toggleBtn) toggleBtn.style.display = visible || !q ? '' : 'none';
            group.style.display = visible || !q ? '' : 'none';
            if (q && visible) group.classList.add('open');
        });
    });

    RentFlow.bindPjax();
    RentFlow.syncNavActiveState();
});
