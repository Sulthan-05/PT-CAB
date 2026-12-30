
<?php
defined('BASEPATH') OR exit('No direct script access allowed');
?>
</div><!-- /#cabSpaRoot -->
<?php

$cabGetFooter = function ($data, $key, $default = '') {
    if (is_array($data)) {
        return isset($data[$key]) ? $data[$key] : $default;
    }

    if (is_object($data)) {
        return isset($data->$key) ? $data->$key : $default;
    }

    return $default;
};

$cabFooterName = $cabGetFooter(
    $header ?? null,
    'nama_perusahaan',
    'PT Citra Abadi Bermartabat'
);

$cabFooterLogo = $cabGetFooter(
    $header ?? null,
    'logo',
    'assets/images/logo-cab.webp'
);

$cabFooterLogoUrl = $cabFooterLogo;

if (!empty($cabFooterLogoUrl) && !preg_match('/^https?:\/\//i', $cabFooterLogoUrl)) {
    $cabFooterLogoUrl = base_url(ltrim($cabFooterLogoUrl, '/'));
}

$cabFooterDescription = $cabGetFooter(
    $footer ?? null,
    'deskripsi',
    'PT Citra Abadi Bermartabat merupakan perusahaan yang bergerak di bidang pengolahan dan distribusi beras.'
);

$cabFooterAddress = $cabGetFooter($footer ?? null, 'alamat', '');
$cabFooterPhone = $cabGetFooter($footer ?? null, 'telepon', '+62 812-2908-0618');
$cabFooterEmail = $cabGetFooter($footer ?? null, 'email', '');
$cabFooterCopyright = $cabGetFooter($footer ?? null, 'copyright', 'PT Citra Abadi Bermartabat');

$cabFooterInstagram = $cabGetFooter($footer ?? null, 'instagram_url', '');
$cabFooterFacebook = $cabGetFooter($footer ?? null, 'facebook_url', '');
$cabFooterYoutube = $cabGetFooter($footer ?? null, 'youtube_url', '');

$cabFooterMapQuery = !empty($cabFooterAddress)
    ? urlencode($cabFooterAddress)
    : urlencode('PT Citra Abadi Bermartabat Indonesia');

$cabFooterMapEmbed = trim((string) $cabGetFooter($footer ?? null, 'lokasi_map', ''));
$cabFooterMapSrc = $cabFooterMapEmbed !== ''
    ? $cabFooterMapEmbed
    : 'https://www.google.com/maps?q=' . $cabFooterMapQuery . '&output=embed';
?>

<style>
    .cab-footer {
        position: relative;
        overflow: hidden;
        padding: 58px 0 0;
        color: #fff;
        background: linear-gradient(135deg, #082653 0%, #0A2F6C 55%, #0D47A1 100%);
        border-top: 5px solid #fbbf24;
    }

    .cab-footer-container {
        width: min(1200px, calc(100% - 48px));
        margin: 0 auto;
    }

    .cab-footer-grid {
        display: grid;
        grid-template-columns: 1.35fr 1fr 1fr 1.2fr;
        gap: 38px;
        padding-bottom: 45px;
    }

    .cab-footer-brand {
        display: flex;
        align-items: center;
        gap: 12px;
        margin-bottom: 19px;
    }

    .cab-footer-brand img {
        width: 53px;
        height: 53px;
        object-fit: contain;
        padding: 4px;
        border-radius: 10px;
        background: #fff;
        flex-shrink: 0;
    }

    .cab-footer-brand strong {
        display: block;
        color: #fff;
        font-size: 14px;
        font-weight: 800;
        line-height: 1.5;
    }

    .cab-footer-brand small {
        display: block;
        margin-top: 3px;
        color: #fcd34d;
        font-size: 9px;
        font-weight: 700;
        letter-spacing: 1px;
    }

    .cab-footer-description {
        max-width: 310px;
        margin: 0;
        color: rgba(255,255,255,.72);
        font-size: 11px;
        line-height: 1.9;
    }

    .cab-footer-heading {
        margin: 3px 0 21px;
        padding-bottom: 12px;
        color: #fcd34d;
        font-size: 13px;
        font-weight: 800;
        position: relative;
    }

    .cab-footer-heading::after {
        content: "";
        position: absolute;
        left: 0;
        bottom: 0;
        width: 35px;
        height: 2px;
        border-radius: 5px;
        background: #fbbf24;
    }

    .cab-footer-list {
        display: flex;
        flex-direction: column;
        gap: 13px;
        margin: 0;
        padding: 0;
        list-style: none;
    }

    .cab-footer-list li {
        display: flex;
        align-items: flex-start;
        gap: 10px;
        color: rgba(255,255,255,.76);
        font-size: 11px;
        line-height: 1.8;
    }

    .cab-footer-list i {
        width: 14px;
        margin-top: 3px;
        color: #fbbf24;
        text-align: center;
        flex-shrink: 0;
    }

    .cab-footer-list a {
        color: rgba(255,255,255,.76);
        text-decoration: none;
        transition: color .2s ease;
        overflow-wrap: anywhere;
    }

    .cab-footer-list a:hover {
        color: #fcd34d;
    }

    .cab-footer-social {
        display: flex;
        align-items: center;
        gap: 9px;
        margin-top: 21px;
    }

    .cab-footer-social a {
        width: 34px;
        height: 34px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border: 1px solid rgba(255,255,255,.22);
        border-radius: 8px;
        color: #fff;
        text-decoration: none;
        font-size: 13px;
        transition: all .2s ease;
    }

    .cab-footer-social a:hover {
        border-color: #fbbf24;
        color: #082653;
        background: #fbbf24;
        transform: translateY(-2px);
    }

    .cab-footer-map {
        width: 100%;
        height: 165px;
        overflow: hidden;
        border: 1px solid rgba(255,255,255,.2);
        border-radius: 10px;
        background: rgba(255,255,255,.08);
    }

    .cab-footer-map iframe {
        width: 100%;
        height: 100%;
        display: block;
        border: 0;
    }

    .cab-footer-bottom {
        min-height: 62px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 15px;
        border-top: 1px solid rgba(255,255,255,.14);
    }

    .cab-footer-bottom p {
        margin: 0;
        color: rgba(255,255,255,.62);
        font-size: 10px;
        line-height: 1.7;
    }

    .cab-footer-bottom-links {
        display: flex;
        align-items: center;
        gap: 18px;
    }

    .cab-footer-bottom-links a {
        color: rgba(255,255,255,.7);
        font-size: 10px;
        text-decoration: none;
    }

    .cab-footer-bottom-links a:hover {
        color: #fcd34d;
    }

    @media (max-width: 992px) {
        .cab-footer-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 35px;
        }
    }

    @media (max-width: 576px) {
        .cab-footer {
            padding-top: 42px;
        }

        .cab-footer-container {
            width: calc(100% - 34px);
        }

        .cab-footer-grid {
            grid-template-columns: 1fr;
            gap: 30px;
            padding-bottom: 35px;
        }

        .cab-footer-bottom {
            padding: 17px 0;
            align-items: flex-start;
            flex-direction: column;
        }

        .cab-footer-bottom-links {
            flex-wrap: wrap;
            gap: 13px;
        }
    }
</style>

<footer class="cab-footer">
    <div class="cab-footer-container">

        <div class="cab-footer-grid">

            <!-- PROFIL PERUSAHAAN -->
            <div>
                <div class="cab-footer-brand">
                    <img src="<?= html_escape($cabFooterLogoUrl) ?>"
                         alt="Logo PT CAB"
                         onerror="this.src='<?= base_url('assets/images/logo-cab.webp') ?>'">

                    <div>
                        <strong><?= html_escape($cabFooterName) ?></strong>
                        <small>RICE MILLING & DISTRIBUTION</small>
                    </div>
                </div>

                <p class="cab-footer-description">
                    <?= nl2br(html_escape($cabFooterDescription)) ?>
                </p>
            </div>

            <!-- LOKASI -->
            <div>
                <h3 class="cab-footer-heading">Lokasi Perusahaan</h3>

                <ul class="cab-footer-list">
                    <li>
                        <i class="fa-solid fa-location-dot"></i>
                        <span>
                            <?= !empty($cabFooterAddress)
                                ? nl2br(html_escape($cabFooterAddress))
                                : 'Alamat perusahaan belum diatur.' ?>
                        </span>
                    </li>
                </ul>
            </div>

            <!-- KONTAK -->
            <div>
                <h3 class="cab-footer-heading">Hubungi Kami</h3>

                <ul class="cab-footer-list">
                    <?php if (!empty($cabFooterPhone)) : ?>
                        <li>
                            <i class="fa-brands fa-whatsapp"></i>
                            <a href="https://wa.me/<?= preg_replace('/[^0-9]/', '', $cabFooterPhone) ?>"
                               target="_blank" rel="noopener">
                                <?= html_escape($cabFooterPhone) ?>
                            </a>
                        </li>
                    <?php endif; ?>

                    <?php if (!empty($cabFooterEmail)) : ?>
                        <li>
                            <i class="fa-regular fa-envelope"></i>
                            <a href="mailto:<?= html_escape($cabFooterEmail) ?>">
                                <?= html_escape($cabFooterEmail) ?>
                            </a>
                        </li>
                    <?php endif; ?>
                </ul>

                <div class="cab-footer-social">
                    <?php if (!empty($cabFooterFacebook)) : ?>
                        <a href="<?= html_escape($cabFooterFacebook) ?>"
                           target="_blank" rel="noopener" aria-label="Facebook">
                            <i class="fa-brands fa-facebook-f"></i>
                        </a>
                    <?php endif; ?>

                    <?php if (!empty($cabFooterInstagram)) : ?>
                        <a href="<?= html_escape($cabFooterInstagram) ?>"
                           target="_blank" rel="noopener" aria-label="Instagram">
                            <i class="fa-brands fa-instagram"></i>
                        </a>
                    <?php endif; ?>

                    <?php if (!empty($cabFooterYoutube)) : ?>
                        <a href="<?= html_escape($cabFooterYoutube) ?>"
                           target="_blank" rel="noopener" aria-label="Youtube">
                            <i class="fa-brands fa-youtube"></i>
                        </a>
                    <?php endif; ?>
                </div>
            </div>

            <!-- PETA -->
            <div>
                <h3 class="cab-footer-heading">Temukan Lokasi Kami</h3>

                <div class="cab-footer-map">
                    <iframe
                        src="<?= html_escape($cabFooterMapSrc) ?>"
                        loading="lazy"
                        referrerpolicy="no-referrer-when-downgrade"
                        allowfullscreen>
                    </iframe>
                </div>
            </div>

        </div>

        <!-- COPYRIGHT -->
        <div class="cab-footer-bottom">
            <p>
                &copy; <?= preg_match('/^\s*(?:©|\d{4})/', (string) $cabFooterCopyright) ? '' : date('Y') . ' ' ?><?= html_escape($cabFooterCopyright) ?>.
                All Rights Reserved.
            </p>

            <div class="cab-footer-bottom-links">
                <a href="<?= base_url() ?>">Beranda</a>
                <a href="<?= base_url('tentang') ?>">Tentang Kami</a>
                <a href="<?= base_url('kontak') ?>">Kontak</a>
            </div>
        </div>

    </div>
</footer>

<div id="cabWelcomeSplash" class="cab-welcome-splash" aria-hidden="true">
    <div class="cab-welcome-card">
        <img src="<?= base_url('assets/images/logo-cab.webp') ?>"
             alt="Logo PT CAB"
             class="cab-welcome-logo">
        <span class="cab-welcome-eyebrow">Selamat Datang di</span>
        <h2 class="cab-welcome-title">PT Citra Abadi Bermartabat</h2>
        <p class="cab-welcome-sub">PT CAB &bull; Rice Milling &amp; Distribution</p>
        <span class="cab-welcome-hint">
            <i class="fa-regular fa-hand-pointer"></i>
            Klik di area luar untuk masuk
        </span>
    </div>
</div>

<div id="cabToastWrap" class="cab-toast-wrap" aria-live="polite"></div>

<div id="cabQuickModal" class="cab-modal-backdrop" role="dialog" aria-modal="true" aria-hidden="true">
    <div class="cab-modal-dialog">
        <button type="button" class="cab-modal-close" id="cabModalClose" aria-label="Tutup">
            <i class="fa-solid fa-xmark"></i>
        </button>
        <div id="cabModalContent"></div>
    </div>
</div>

<button type="button" id="cabScrollTop" class="cab-scroll-top" aria-label="Kembali ke atas">
    <i class="fa-solid fa-arrow-up"></i>
</button>

<script>
(function () {
    // GLOBAL REACTIVE STATE MANAGEMENT (PUBLIC)
    var STORAGE_KEY = 'cab_public_state_v1';
    var listeners = [];
    var state = (function () {
        try {
            var raw = localStorage.getItem(STORAGE_KEY);
            return raw ? JSON.parse(raw) : { viewedStories: [], visits: 0 };
        } catch (e) {
            return { viewedStories: [], visits: 0 };
        }
    })();

    state.visits = (state.visits || 0) + 1;
    try { localStorage.setItem(STORAGE_KEY, JSON.stringify(state)); } catch (e) {}

    var CABStore = {
        getState: function () { return state; },
        setState: function (patch) {
            state = Object.assign({}, state, patch || {});
            try { localStorage.setItem(STORAGE_KEY, JSON.stringify(state)); } catch (e) {}
            listeners.forEach(function (fn) { try { fn(state); } catch (err) {} });
        },
        subscribe: function (fn) {
            if (typeof fn === 'function') listeners.push(fn);
        },
        markStoryViewed: function (key) {
            var arr = Array.isArray(state.viewedStories) ? state.viewedStories.slice() : [];
            if (arr.indexOf(key) === -1) {
                arr.push(key);
                this.setState({ viewedStories: arr });
            }
        }
    };

    function syncViewedStories(st) {
        var viewed = st.viewedStories || [];
        document.querySelectorAll('.cab-story-item').forEach(function (btn) {
            var title = (btn.querySelector('.cab-story-title') || {}).textContent || '';
            var ring = btn.querySelector('.cab-story-ring');
            if (ring && viewed.indexOf(title) !== -1) {
                ring.classList.add('viewed');
            }
        });
    }

    function animateStatCounters() {
        document.querySelectorAll('.cab-stat-card strong').forEach(function (el) {
            if (el.getAttribute('data-counted')) return;
            var txt = (el.textContent || '').trim();
            var match = txt.match(/^(\d+)(.*)$/);
            if (!match) return;
            el.setAttribute('data-counted', '1');
            var target = parseInt(match[1], 10);
            var suffix = match[2] || '';
            var start = performance.now();
            var dur = 900;
            function tick(now) {
                var p = Math.min((now - start) / dur, 1);
                var ease = 1 - Math.pow(1 - p, 3);
                el.textContent = Math.round(target * ease) + suffix;
                if (p < 1) requestAnimationFrame(tick);
            }
            requestAnimationFrame(tick);
        });
    }

    function revealAll() {
        var autoTargets = document.querySelectorAll(
            '.cab-about-card, .cab-vision-card, .cab-product-card, .cab-info-card, ' +
            '.cab-fasilitas-card, .cab-org-node, .cab-member-card, .cab-step-card, ' +
            '.cab-platform-card, .cab-kontak-box, .cab-stat-card'
        );
        autoTargets.forEach(function (el, idx) {
            if (!el.hasAttribute('data-reveal')) {
                el.setAttribute('data-reveal', '');
                el.setAttribute('data-delay', String((idx % 4) * 80));
            }
        });

        var nodes = document.querySelectorAll('[data-reveal]');
        if (!nodes.length) return;

        if (!('IntersectionObserver' in window)) {
            nodes.forEach(function (el) { el.classList.add('cab-revealed'); });
            animateStatCounters();
            return;
        }

        var obs = new IntersectionObserver(function (entries) {
            entries.forEach(function (entry) {
                if (entry.isIntersecting) {
                    var el = entry.target;
                    var delay = parseInt(el.getAttribute('data-delay') || '0', 10);
                    if (delay > 0) {
                        el.style.transitionDelay = delay + 'ms';
                    }
                    el.classList.add('cab-revealed');
                    if (el.classList.contains('cab-stat-card')) {
                        animateStatCounters();
                    }
                    obs.unobserve(el);
                }
            });
        }, { threshold: 0.06, rootMargin: '0px 0px -20px 0px' });

        nodes.forEach(function (el) { obs.observe(el); });
    }

    function showToast(message, type) {
        var wrap = document.getElementById('cabToastWrap');
        if (!wrap) return;
        var el = document.createElement('div');
        el.className = 'cab-toast ' + (type || 'info');
        var icon = type === 'success' ? 'fa-circle-check' : (type === 'error' ? 'fa-circle-exclamation' : 'fa-circle-info');
        el.innerHTML = '<i class="fa-solid ' + icon + '"></i><span></span>';
        el.querySelector('span').textContent = message;
        wrap.appendChild(el);
        setTimeout(function () {
            el.style.transition = 'opacity .25s ease, transform .25s ease';
            el.style.opacity = '0';
            el.style.transform = 'translateY(8px)';
            setTimeout(function () { el.remove(); }, 260);
        }, 2800);
    }

    function openModal(html) {
        var backdrop = document.getElementById('cabQuickModal');
        var content = document.getElementById('cabModalContent');
        if (!backdrop || !content) return;
        content.innerHTML = html;
        backdrop.classList.add('open');
        backdrop.setAttribute('aria-hidden', 'false');
        document.body.style.overflow = 'hidden';
    }

    function closeModal() {
        var backdrop = document.getElementById('cabQuickModal');
        if (!backdrop) return;
        backdrop.classList.remove('open');
        backdrop.setAttribute('aria-hidden', 'true');
        document.body.style.overflow = '';
    }

    document.addEventListener('DOMContentLoaded', function () {
        revealAll();
        syncViewedStories(state);
        CABStore.subscribe(syncViewedStories);

        document.addEventListener('click', function (e) {
            var storyBtn = e.target.closest('.cab-story-item');
            if (storyBtn) {
                var title = (storyBtn.querySelector('.cab-story-title') || {}).textContent || '';
                if (title) CABStore.markStoryViewed(title);
            }
        });

        var splash = document.getElementById('cabWelcomeSplash');
        if (splash && !sessionStorage.getItem('cab_welcomed')) {
            sessionStorage.setItem('cab_welcomed', '1');
            splash.classList.add('show');
            splash.setAttribute('aria-hidden', 'false');

            function dismissSplash() {
                if (!splash.classList.contains('show')) return;
                splash.classList.add('hiding');
                setTimeout(function () {
                    splash.classList.remove('show', 'hiding');
                    splash.setAttribute('aria-hidden', 'true');
                }, 420);
            }

            var autoTimer = setTimeout(dismissSplash, 3600);
            splash.addEventListener('click', function (e) {
                if (!e.target.closest('.cab-welcome-card')) {
                    clearTimeout(autoTimer);
                    dismissSplash();
                }
            });
        }

        var backdrop = document.getElementById('cabQuickModal');
        var closeBtn = document.getElementById('cabModalClose');
        if (closeBtn) closeBtn.addEventListener('click', closeModal);
        if (backdrop) {
            backdrop.addEventListener('click', function (e) {
                if (e.target === backdrop) closeModal();
            });
        }
        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape') closeModal();
        });

        var scrollBtn = document.getElementById('cabScrollTop');
        if (scrollBtn) {
            window.addEventListener('scroll', function () {
                if (window.scrollY > 320) {
                    scrollBtn.classList.add('visible');
                } else {
                    scrollBtn.classList.remove('visible');
                }
            }, { passive: true });
            scrollBtn.addEventListener('click', function () {
                window.scrollTo({ top: 0, behavior: 'smooth' });
            });
        }
    });

    function createPager(gridEl, itemSelector, options) {
        if (!gridEl) return { refresh: function () {} };
        var opts = options || {};
        var perPage = opts.perPage || 6;
        var currentPage = 1;

        var bar = document.createElement('div');
        bar.className = 'cab-pagination-bar';
        bar.style.display = 'none';
        gridEl.insertAdjacentElement('afterend', bar);

        function render(resetPage) {
            if (resetPage) currentPage = 1;
            var allItems = Array.prototype.slice.call(gridEl.querySelectorAll(itemSelector));
            var matched = allItems.filter(function (el) {
                return el.getAttribute('data-filter-hidden') !== '1';
            });

            var total = matched.length;
            var totalPages = Math.max(1, Math.ceil(total / perPage));
            if (currentPage > totalPages) currentPage = totalPages;

            var startIdx = (currentPage - 1) * perPage;
            var endIdx = startIdx + perPage;

            allItems.forEach(function (el) {
                el.style.display = 'none';
            });

            matched.forEach(function (el, idx) {
                if (idx >= startIdx && idx < endIdx) {
                    el.style.display = '';
                    el.classList.add('cab-revealed');
                }
            });

            if (total <= perPage) {
                bar.style.display = 'none';
                return;
            }

            bar.style.display = 'flex';
            var fromNum = startIdx + 1;
            var toNum = Math.min(endIdx, total);

            var html = '<span class="cab-pagination-info">Menampilkan <strong>' + fromNum + '–' + toNum + '</strong> dari <strong>' + total + '</strong> data</span>';
            html += '<div class="cab-pagination-controls">';
            html += '<button type="button" class="cab-page-btn" data-page="' + (currentPage - 1) + '" ' + (currentPage <= 1 ? 'disabled' : '') + '><i class="fa-solid fa-chevron-left"></i> Sebelumnya</button>';
            for (var p = 1; p <= totalPages; p++) {
                html += '<button type="button" class="cab-page-btn ' + (p === currentPage ? 'active' : '') + '" data-page="' + p + '">' + p + '</button>';
            }
            html += '<button type="button" class="cab-page-btn" data-page="' + (currentPage + 1) + '" ' + (currentPage >= totalPages ? 'disabled' : '') + '>Selanjutnya <i class="fa-solid fa-chevron-right"></i></button>';
            html += '</div>';
            bar.innerHTML = html;
        }

        bar.addEventListener('click', function (e) {
            var btn = e.target.closest('.cab-page-btn');
            if (!btn || btn.disabled) return;
            var target = parseInt(btn.getAttribute('data-page'), 10);
            if (!isNaN(target)) {
                currentPage = target;
                render(false);
                var top = gridEl.getBoundingClientRect().top + window.scrollY - 110;
                window.scrollTo({ top: Math.max(0, top), behavior: 'smooth' });
            }
        });

        render(true);
        return {
            refresh: function (reset) { render(reset !== false); }
        };
    }

    window.CABStore = CABStore;
    window.CABUI = {
        revealAll: revealAll,
        toast: showToast,
        openModal: openModal,
        closeModal: closeModal,
        createPager: createPager
    };

    // SPA DOM ROUTER + TOP PROGRESS BAR (TANPA HARD REFRESH)
    var spaRoot = document.getElementById('cabSpaRoot');
    var topBar = document.getElementById('cabTopProgress');
    var navSeq = 0;

    function setProgress(pct, show) {
        if (!topBar) return;
        topBar.style.opacity = show ? '1' : '0';
        topBar.style.width = pct + '%';
    }

    function updateNavActive(targetUrl) {
        var targetPath = new URL(targetUrl, window.location.origin).pathname.replace(/\/+$/, '');
        document.querySelectorAll('.cab-nav-menu a:not(.cab-login-button)').forEach(function (a) {
            var aPath = new URL(a.href, window.location.origin).pathname.replace(/\/+$/, '');
            a.classList.toggle('active', aPath === targetPath);
        });
        var menu = document.getElementById('cabNavMenu');
        if (menu) menu.classList.remove('show');
    }

    function runInlineScripts(container) {
        var origAdd = document.addEventListener.bind(document);
        var domReadyCallbacks = [];
        document.addEventListener = function (type, fn, opts) {
            if (type === 'DOMContentLoaded') {
                domReadyCallbacks.push(fn);
                return;
            }
            return origAdd(type, fn, opts);
        };

        try {
            container.querySelectorAll('script').forEach(function (oldScript) {
                var s = document.createElement('script');
                if (oldScript.src) {
                    s.src = oldScript.src;
                } else {
                    s.textContent = oldScript.textContent;
                }
                oldScript.parentNode.replaceChild(s, oldScript);
            });
            domReadyCallbacks.forEach(function (fn) {
                try { fn(); } catch (e) {}
            });
        } finally {
            document.addEventListener = origAdd;
        }
    }

    function cabNavigate(url, push) {
        if (!spaRoot || !window.fetch) {
            window.location.href = url;
            return;
        }
        var mySeq = ++navSeq;
        setProgress(35, true);
        spaRoot.style.transition = 'opacity .15s ease';
        spaRoot.style.opacity = '0.65';

        var progTimer = setTimeout(function () {
            if (mySeq === navSeq) setProgress(78, true);
        }, 160);

        fetch(url, { credentials: 'same-origin' })
            .then(function (res) {
                if (!res.ok) throw new Error('HTTP ' + res.status);
                return res.text();
            })
            .then(function (html) {
                if (mySeq !== navSeq) return;
                clearTimeout(progTimer);
                var doc = new DOMParser().parseFromString(html, 'text/html');
                var nextRoot = doc.getElementById('cabSpaRoot');
                if (!nextRoot) {
                    window.location.href = url;
                    return;
                }
                document.title = doc.title || document.title;
                spaRoot.innerHTML = nextRoot.innerHTML;
                spaRoot.style.opacity = '1';

                if (push) {
                    window.history.pushState({ cabSpa: true }, '', url);
                }
                updateNavActive(url);
                runInlineScripts(spaRoot);
                revealAll();
                syncViewedStories(state);

                if (window.bootstrap && window.bootstrap.Carousel) {
                    spaRoot.querySelectorAll('.carousel').forEach(function (el) {
                        new window.bootstrap.Carousel(el);
                    });
                }

                window.scrollTo({ top: 0, behavior: 'smooth' });
                setProgress(100, true);
                setTimeout(function () {
                    if (mySeq === navSeq) setProgress(0, false);
                }, 260);
            })
            .catch(function () {
                clearTimeout(progTimer);
                window.location.href = url;
            });
    }

    document.addEventListener('click', function (e) {
        var a = e.target.closest('a[href]');
        if (!a) return;
        if (e.metaKey || e.ctrlKey || e.shiftKey || e.altKey) return;
        if (a.target === '_blank' || a.hasAttribute('download')) return;
        var raw = a.getAttribute('href') || '';
        if (!raw || raw.startsWith('#') || raw.startsWith('javascript:') || raw.startsWith('mailto:') || raw.startsWith('tel:')) return;

        var dest;
        try { dest = new URL(a.href, window.location.origin); } catch (err) { return; }
        if (dest.origin !== window.location.origin) return;
        var p = dest.pathname.toLowerCase();
        if (p.indexOf('/auth') !== -1 || p.indexOf('/admin') !== -1) return;

        e.preventDefault();
        cabNavigate(dest.href, true);
    });

    window.addEventListener('popstate', function () {
        cabNavigate(window.location.href, false);
    });
})();
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
