
</main>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const sidebar = document.getElementById('sidebar');
    const overlay = document.getElementById('overlay');
    const menuToggle = document.getElementById('menuToggle');

    if (menuToggle && sidebar) {
        menuToggle.addEventListener('click', function () {
            sidebar.classList.toggle('open');
            if (overlay) overlay.classList.toggle('active');
        });
    }

    if (overlay && sidebar) {
        overlay.addEventListener('click', function () {
            sidebar.classList.remove('open');
            overlay.classList.remove('active');
        });
    }

    document.querySelectorAll('.menu-dropdown > .dropdown-toggle').forEach(function (toggle) {
        toggle.addEventListener('click', function () {
            const parent = this.closest('.menu-dropdown');
            const isOpen = parent.classList.contains('open');

            document.querySelectorAll('.menu-dropdown').forEach(function (item) {
                item.classList.remove('open');
                const itemToggle = item.querySelector(':scope > .dropdown-toggle');
                if (itemToggle) itemToggle.classList.remove('active');
            });

            if (!isOpen) {
                parent.classList.add('open');
                this.classList.add('active');
            }
        });
    });

    const alertMessage = document.getElementById('alertMessage');
    if (alertMessage) {
        setTimeout(function () {
            alertMessage.style.transition = 'opacity .5s ease';
            alertMessage.style.opacity = '0';
            setTimeout(function () {
                alertMessage.remove();
            }, 500);
        }, 3000);
    }

    function initAdminFeatures() {
        document.querySelectorAll('.stat-value[data-count]').forEach(function (el) {
            if (el.getAttribute('data-counted')) return;
            el.setAttribute('data-counted', '1');
            const target = parseInt(el.getAttribute('data-count'), 10);
            if (isNaN(target) || target <= 0) return;
            const duration = 650;
            const start = performance.now();
            function step(now) {
                const p = Math.min((now - start) / duration, 1);
                const eased = 1 - Math.pow(1 - p, 3);
                el.textContent = Math.round(target * eased);
                if (p < 1) requestAnimationFrame(step);
            }
            requestAnimationFrame(step);
        });

        document.querySelectorAll('.main-content table').forEach(function (table) {
            if (table.getAttribute('data-paged')) return;
            table.setAttribute('data-paged', '1');
            const tbody = table.querySelector('tbody');
            if (!tbody) return;
            const rows = Array.prototype.slice.call(tbody.querySelectorAll('tr'));
            if (rows.length <= 5) return;

            let perPage = 5;
            let currentPage = 1;

            const bar = document.createElement('div');
            bar.style.cssText = 'display:flex;align-items:center;justify-content:space-between;gap:12px;flex-wrap:wrap;padding:14px 16px;margin-top:12px;background:#fff;border:1px solid #e2e8f0;border-radius:12px;font-size:12px;color:#475569;';
            const parentWrap = table.closest('.table-responsive, .table-wrap') || table;
            parentWrap.insertAdjacentElement('afterend', bar);

            function renderAdminTable() {
                const total = rows.length;
                const totalPages = Math.max(1, Math.ceil(total / perPage));
                if (currentPage > totalPages) currentPage = totalPages;
                const start = (currentPage - 1) * perPage;
                const end = start + perPage;

                rows.forEach(function (tr, i) {
                    tr.style.display = (i >= start && i < end) ? '' : 'none';
                });

                const fromNum = start + 1;
                const toNum = Math.min(end, total);

                let btns = '<button type="button" data-p="' + (currentPage - 1) + '" ' + (currentPage <= 1 ? 'disabled' : '') + ' style="padding:6px 11px;border:1px solid #cbd5e1;border-radius:8px;background:#fff;color:#0a2f6c;font-weight:700;cursor:pointer;">&laquo; Sebelumnya</button>';
                for (let p = 1; p <= totalPages; p++) {
                    const active = p === currentPage;
                    btns += '<button type="button" data-p="' + p + '" style="min-width:32px;height:32px;padding:0 9px;border:1px solid ' + (active ? '#0a2f6c' : '#cbd5e1') + ';border-radius:8px;background:' + (active ? '#0a2f6c' : '#fff') + ';color:' + (active ? '#fff' : '#0a2f6c') + ';font-weight:700;cursor:pointer;">' + p + '</button>';
                }
                btns += '<button type="button" data-p="' + (currentPage + 1) + '" ' + (currentPage >= totalPages ? 'disabled' : '') + ' style="padding:6px 11px;border:1px solid #cbd5e1;border-radius:8px;background:#fff;color:#0a2f6c;font-weight:700;cursor:pointer;">Selanjutnya &raquo;</button>';

                bar.innerHTML =
                    '<div style="display:flex;align-items:center;gap:8px;flex-wrap:wrap;">' +
                        '<span>Tampilkan</span>' +
                        '<select class="cab-admin-perpage" style="padding:4px 8px;border:1px solid #cbd5e1;border-radius:7px;font-weight:700;color:#0a2f6c;">' +
                            '<option value="5"' + (perPage === 5 ? ' selected' : '') + '>5</option>' +
                            '<option value="10"' + (perPage === 10 ? ' selected' : '') + '>10</option>' +
                            '<option value="25"' + (perPage === 25 ? ' selected' : '') + '>25</option>' +
                            '<option value="50"' + (perPage === 50 ? ' selected' : '') + '>50</option>' +
                        '</select>' +
                        '<span>| Menampilkan <strong>' + fromNum + '&ndash;' + toNum + '</strong> dari <strong>' + total + '</strong> data</span>' +
                    '</div>' +
                    '<div style="display:flex;align-items:center;gap:5px;flex-wrap:wrap;">' + btns + '</div>';
            }

            bar.addEventListener('change', function (e) {
                if (e.target.classList.contains('cab-admin-perpage')) {
                    perPage = parseInt(e.target.value, 10) || 5;
                    currentPage = 1;
                    renderAdminTable();
                }
            });

            bar.addEventListener('click', function (e) {
                const btn = e.target.closest('button[data-p]');
                if (!btn || btn.disabled) return;
                const p = parseInt(btn.getAttribute('data-p'), 10);
                if (!isNaN(p)) {
                    currentPage = p;
                    renderAdminTable();
                }
            });

            renderAdminTable();
        });

        document.querySelectorAll('.main-content input[type="file"]').forEach(function (input) {
            if (input.getAttribute('data-previewed')) return;
            input.setAttribute('data-previewed', '1');
            input.addEventListener('change', function () {
                const file = this.files && this.files[0];
                if (!file || !file.type.startsWith('image/')) return;
                let preview = this.parentElement.querySelector('.cab-live-preview');
                if (!preview) {
                    preview = document.createElement('img');
                    preview.className = 'cab-live-preview';
                    preview.style.cssText = 'display:block;margin-top:10px;max-width:180px;max-height:140px;object-fit:cover;border-radius:10px;border:1px solid #cbd5e1;box-shadow:0 4px 12px rgba(10,47,108,.08);';
                    this.parentElement.appendChild(preview);
                }
                preview.src = URL.createObjectURL(file);
            });
        });
    }

    initAdminFeatures();

    // Global Admin DOM Search (Topbar)
    const topSearch = document.querySelector('.top-bar .search-container input');
    if (topSearch) {
        topSearch.addEventListener('input', function () {
            const q = this.value.trim().toLowerCase();
            document.querySelectorAll('.sidebar-menu a').forEach(function (a) {
                const txt = (a.textContent || '').toLowerCase();
                a.style.opacity = (!q || txt.includes(q)) ? '1' : '0.35';
            });
            document.querySelectorAll('.main-content tbody tr').forEach(function (tr) {
                const txt = (tr.textContent || '').toLowerCase();
                tr.style.display = (!q || txt.includes(q)) ? '' : 'none';
            });
        });
    }

    // ADMIN SPA ROUTER + TOP PROGRESS BAR
    const adminMain = document.querySelector('main.main-content');
    const adminBar = document.getElementById('cabAdminProgress');
    let adminNavSeq = 0;

    function setAdminProgress(pct, show) {
        if (!adminBar) return;
        adminBar.style.opacity = show ? '1' : '0';
        adminBar.style.width = pct + '%';
    }

    function runAdminScripts(container) {
        const origAdd = document.addEventListener.bind(document);
        const readyCbs = [];
        document.addEventListener = function (type, fn, opts) {
            if (type === 'DOMContentLoaded') { readyCbs.push(fn); return; }
            return origAdd(type, fn, opts);
        };
        try {
            container.querySelectorAll('script').forEach(function (oldScript) {
                const s = document.createElement('script');
                if (oldScript.src) s.src = oldScript.src;
                else s.textContent = oldScript.textContent;
                oldScript.parentNode.replaceChild(s, oldScript);
            });
            readyCbs.forEach(function (fn) { try { fn(); } catch (e) {} });
        } finally {
            document.addEventListener = origAdd;
        }
    }

    function adminNavigate(url, push) {
        if (!adminMain || !window.fetch) { window.location.href = url; return; }
        const seq = ++adminNavSeq;
        setAdminProgress(35, true);
        adminMain.style.transition = 'opacity .15s ease';
        adminMain.style.opacity = '0.65';

        const t = setTimeout(function () { if (seq === adminNavSeq) setAdminProgress(78, true); }, 150);

        fetch(url, { credentials: 'same-origin' })
            .then(function (r) { if (!r.ok) throw new Error('HTTP ' + r.status); return r.text(); })
            .then(function (html) {
                if (seq !== adminNavSeq) return;
                clearTimeout(t);
                const doc = new DOMParser().parseFromString(html, 'text/html');
                const nextMain = doc.querySelector('main.main-content');
                if (!nextMain) { window.location.href = url; return; }

                document.title = doc.title || document.title;
                adminMain.innerHTML = nextMain.innerHTML;
                adminMain.style.opacity = '1';

                if (push) window.history.pushState({ cabAdminSpa: true }, '', url);

                const targetPath = new URL(url, window.location.origin).pathname.replace(/\/+$/, '');
                document.querySelectorAll('.sidebar-menu a:not(.dropdown-toggle)').forEach(function (a) {
                    try {
                        const ap = new URL(a.href, window.location.origin).pathname.replace(/\/+$/, '');
                        a.classList.toggle('active', ap === targetPath);
                    } catch (e) {}
                });

                // Tutup semua dropdown lain yang bukan induk dari menu aktif
                document.querySelectorAll('.menu-dropdown').forEach(function (dd) {
                    const hasActiveSub = !!dd.querySelector('.submenu a.active');
                    dd.classList.toggle('open', hasActiveSub);
                    const toggleBtn = dd.querySelector(':scope > .dropdown-toggle');
                    if (toggleBtn) toggleBtn.classList.toggle('active', hasActiveSub);
                });

                if (sidebar) sidebar.classList.remove('open');
                if (overlay) overlay.classList.remove('active');

                runAdminScripts(adminMain);
                initAdminFeatures();
                window.scrollTo({ top: 0, behavior: 'smooth' });
                setAdminProgress(100, true);
                setTimeout(function () { if (seq === adminNavSeq) setAdminProgress(0, false); }, 250);
            })
            .catch(function () {
                clearTimeout(t);
                window.location.href = url;
            });
    }

    document.addEventListener('click', function (e) {
        const a = e.target.closest('.sidebar-menu a[href], .main-content a[href]');
        if (!a) return;
        if (e.metaKey || e.ctrlKey || e.shiftKey || e.altKey) return;
        if (a.classList.contains('dropdown-toggle') || a.target === '_blank' || a.hasAttribute('onclick')) return;
        const raw = a.getAttribute('href') || '';
        if (!raw || raw.startsWith('#') || raw.startsWith('javascript:')) return;
        let dest;
        try { dest = new URL(a.href, window.location.origin); } catch (err) { return; }
        if (dest.origin !== window.location.origin) return;
        if (dest.pathname.toLowerCase().indexOf('/admin/') === -1) return;

        e.preventDefault();
        adminNavigate(dest.href, true);
    });

    window.addEventListener('popstate', function () {
        if (window.location.pathname.toLowerCase().indexOf('/admin/') !== -1) {
            adminNavigate(window.location.href, false);
        }
    });

    window.CABAdminStore = {
        get: function (k, fallback) {
            try {
                const v = localStorage.getItem('cab_admin_' + k);
                return v !== null ? JSON.parse(v) : fallback;
            } catch (e) { return fallback; }
        },
        set: function (k, val) {
            try { localStorage.setItem('cab_admin_' + k, JSON.stringify(val)); } catch (e) {}
        }
    };
});
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>
