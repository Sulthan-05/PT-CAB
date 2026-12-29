<?php
defined('BASEPATH') OR exit('No direct script access allowed');

$cabInfoImage = function ($path) {
    $path = trim((string) $path);
    if ($path === '') {
        return base_url('assets/images/pabrik-cab.webp');
    }
    if (preg_match('/^https?:\/\//i', $path)) {
        return $path;
    }
    return base_url('assets/uploads/informasi/' . ltrim($path, '/'));
};

$cabInfoDetailUrl = function ($row) {
    $slug = trim((string) ($row['slug'] ?? ''));
    if ($slug === '') {
        $slug = (string) $row['id_informasi'];
    }
    return base_url('informasi/' . rawurlencode($slug));
};

$cabFormatTanggal = function ($tgl) {
    $tgl = trim((string) $tgl);
    if ($tgl === '' || $tgl === '0000-00-00') {
        return '';
    }
    $bulan = [
        1 => 'Jan', 2 => 'Feb', 3 => 'Mar', 4 => 'Apr',
        5 => 'Mei', 6 => 'Jun', 7 => 'Jul', 8 => 'Agu',
        9 => 'Sep', 10 => 'Okt', 11 => 'Nov', 12 => 'Des'
    ];
    $ts = strtotime($tgl);
    if (!$ts) {
        return $tgl;
    }
    return date('d', $ts) . ' ' . ($bulan[(int) date('n', $ts)] ?? date('M', $ts)) . ' ' . date('Y', $ts);
};

$cabInfoKategoriUrl = function ($kat) use ($keyword) {
    $params = [];
    if ($kat !== '') {
        $params['kategori'] = $kat;
    }
    if (!empty($keyword)) {
        $params['q'] = $keyword;
    }
    return base_url('informasi') . (!empty($params) ? '?' . http_build_query($params) : '');
};
?>

<style>
    .cab-info-page {
        min-height: 100vh;
        padding-bottom: 84px;
    }

    .cab-info-hero {
        position: relative;
        overflow: hidden;
        padding: 76px 24px 82px;
        color: #fff;
        background-color: #0A2F6C;
        background-image:
            linear-gradient(110deg, rgba(10,47,108,.74), rgba(13,71,161,.68)),
            url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' xmlns:xlink='http://www.w3.org/1999/xlink' width='120' height='120' viewBox='0 0 120 120'%3E%3Cdefs%3E%3Cg id='f'%3E%3Cg fill='none' stroke='%2393C5FD' stroke-opacity='.55' stroke-width='1.3'%3E%3Cellipse cx='0' cy='-17' rx='8' ry='14'/%3E%3Cellipse cx='0' cy='-17' rx='8' ry='14' transform='rotate(72)'/%3E%3Cellipse cx='0' cy='-17' rx='8' ry='14' transform='rotate(144)'/%3E%3Cellipse cx='0' cy='-17' rx='8' ry='14' transform='rotate(216)'/%3E%3Cellipse cx='0' cy='-17' rx='8' ry='14' transform='rotate(288)'/%3E%3C/g%3E%3Cg fill='%23FBBF24' fill-opacity='.8'%3E%3Ccircle cx='0' cy='-21' r='1.7'/%3E%3Ccircle cx='0' cy='-21' r='1.7' transform='rotate(72)'/%3E%3Ccircle cx='0' cy='-21' r='1.7' transform='rotate(144)'/%3E%3Ccircle cx='0' cy='-21' r='1.7' transform='rotate(216)'/%3E%3Ccircle cx='0' cy='-21' r='1.7' transform='rotate(288)'/%3E%3Ccircle r='4.5'/%3E%3C/g%3E%3Ccircle r='8.5' fill='none' stroke='%23FBBF24' stroke-opacity='.65' stroke-width='1' stroke-dasharray='1.5 3'/%3E%3C/g%3E%3Cg id='l' fill='none' stroke='%2393C5FD' stroke-opacity='.5' stroke-width='1.2' stroke-linecap='round'%3E%3Cpath d='M0,-20 C11,-9 11,9 0,20 C-11,9 -11,-9 0,-20Z'/%3E%3Cpath d='M0,-15 L0,15'/%3E%3Cpath d='M0,-7 L6,-12 M0,1 L7,-4 M0,9 L5,5 M0,-7 L-6,-12 M0,1 L-7,-4 M0,9 L-5,5'/%3E%3C/g%3E%3C/defs%3E%3Cuse xlink:href='%23f' transform='translate(60 60)'/%3E%3Cuse xlink:href='%23f' transform='translate(0 0) scale(.62)'/%3E%3Cuse xlink:href='%23f' transform='translate(120 0) scale(.62)'/%3E%3Cuse xlink:href='%23f' transform='translate(0 120) scale(.62)'/%3E%3Cuse xlink:href='%23f' transform='translate(120 120) scale(.62)'/%3E%3Cuse xlink:href='%23l' transform='translate(30 30) rotate(-45)'/%3E%3Cuse xlink:href='%23l' transform='translate(90 30) rotate(45)'/%3E%3Cuse xlink:href='%23l' transform='translate(30 90) rotate(-135)'/%3E%3Cuse xlink:href='%23l' transform='translate(90 90) rotate(135)'/%3E%3Cg fill='%2393C5FD' fill-opacity='.45'%3E%3Ccircle cx='60' cy='14' r='1.5'/%3E%3Ccircle cx='60' cy='106' r='1.5'/%3E%3Ccircle cx='14' cy='60' r='1.5'/%3E%3Ccircle cx='106' cy='60' r='1.5'/%3E%3Ccircle cx='52' cy='8' r='1'/%3E%3Ccircle cx='68' cy='8' r='1'/%3E%3Ccircle cx='52' cy='112' r='1'/%3E%3Ccircle cx='68' cy='112' r='1'/%3E%3Ccircle cx='8' cy='52' r='1'/%3E%3Ccircle cx='8' cy='68' r='1'/%3E%3Ccircle cx='112' cy='52' r='1'/%3E%3Ccircle cx='112' cy='68' r='1'/%3E%3C/g%3E%3C/svg%3E");
        background-size: auto, 120px 120px;
        background-repeat: repeat;
    }

    .cab-info-hero::after {
        content: "";
        position: absolute;
        inset: auto 0 0;
        height: 5px;
        background: linear-gradient(90deg, #F59E0B, #FBBF24 45%, transparent);
    }

    .cab-info-container {
        width: min(1200px, calc(100% - 48px));
        margin: 0 auto;
        position: relative;
        z-index: 1;
    }

    .cab-info-eyebrow {
        display: inline-flex;
        align-items: center;
        gap: 9px;
        margin-bottom: 16px;
        color: #fcd34d;
        font-size: 11px;
        font-weight: 800;
        letter-spacing: 2px;
        text-transform: uppercase;
    }

    .cab-info-eyebrow::before {
        content: "";
        width: 28px;
        height: 2px;
        background: #fbbf24;
    }

    .cab-info-hero h1 {
        max-width: 760px;
        margin: 0 0 16px;
        color: #fff;
        font-size: clamp(30px, 4.5vw, 48px);
        font-weight: 800;
        line-height: 1.15;
        letter-spacing: -1px;
    }

    .cab-info-hero p {
        max-width: 680px;
        margin: 0;
        color: rgba(255,255,255,.84);
        font-size: 14px;
        line-height: 1.85;
    }

    /* TOOLBAR FILTER & SEARCH */
    .cab-info-toolbar {
        margin: -34px auto 36px;
        padding: 20px 24px;
        background: #fff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        box-shadow: 0 12px 32px rgba(10,47,108,.08);
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 18px;
        flex-wrap: wrap;
        position: relative;
        z-index: 2;
    }

    .cab-info-filters {
        display: flex;
        align-items: center;
        gap: 10px;
        flex-wrap: wrap;
    }

    .cab-filter-pill {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 9px 16px;
        border-radius: 999px;
        border: 1px solid #e2e8f0;
        background: #f8fafc;
        color: #334155;
        font-size: 12px;
        font-weight: 700;
        text-decoration: none;
        transition: all .2s ease;
    }

    .cab-filter-pill:hover {
        border-color: #0d47a1;
        color: #0a2f6c;
        background: #eff6ff;
    }

    .cab-filter-pill.active {
        background: #0a2f6c;
        border-color: #0a2f6c;
        color: #fff;
    }

    .cab-filter-pill .cab-pill-count {
        padding: 2px 8px;
        border-radius: 999px;
        font-size: 10px;
        font-weight: 800;
        background: rgba(10,47,108,.08);
        color: #0a2f6c;
    }

    .cab-filter-pill.active .cab-pill-count {
        background: #fbbf24;
        color: #0a2f6c;
    }

    .cab-info-search {
        display: flex;
        align-items: center;
        gap: 8px;
        flex: 1 1 260px;
        max-width: 340px;
    }

    .cab-info-search input {
        width: 100%;
        height: 42px;
        padding: 0 14px;
        border: 1px solid #cbd5e1;
        border-radius: 10px;
        font-size: 13px;
        color: #1e293b;
        outline: none;
        transition: border-color .2s ease, box-shadow .2s ease;
    }

    .cab-info-search input:focus {
        border-color: #0d47a1;
        box-shadow: 0 0 0 3px rgba(13,71,161,.12);
    }

    .cab-info-search button {
        height: 42px;
        padding: 0 16px;
        border: 0;
        border-radius: 10px;
        background: #0a2f6c;
        color: #fff;
        font-size: 12px;
        font-weight: 700;
        cursor: pointer;
        transition: background .2s ease;
        flex-shrink: 0;
    }

    .cab-info-search button:hover {
        background: #0d47a1;
    }

    /* GRID INFORMASI */
    .cab-info-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(340px, 1fr));
        gap: 26px;
    }

    .cab-info-card {
        display: flex;
        flex-direction: column;
        background: #fff;
        border: 1px solid #e2e8f0;
        border-radius: 18px;
        overflow: hidden;
        box-shadow: 0 8px 24px rgba(15,23,42,.04);
        transition: transform .25s ease, box-shadow .25s ease, border-color .25s ease;
    }

    .cab-info-card:hover {
        transform: translateY(-4px);
        border-color: #f4d994;
        box-shadow: 0 18px 38px rgba(10,47,108,.10);
    }

    .cab-info-thumb {
        position: relative;
        height: 215px;
        overflow: hidden;
        background: #0a2f6c;
    }

    .cab-info-thumb img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
        transition: transform .4s ease;
    }

    .cab-info-card:hover .cab-info-thumb img {
        transform: scale(1.04);
    }

    .cab-info-badge {
        position: absolute;
        top: 14px;
        left: 14px;
        padding: 6px 12px;
        border-radius: 999px;
        font-size: 10px;
        font-weight: 800;
        letter-spacing: .5px;
        text-transform: uppercase;
        background: #fbbf24;
        color: #0a2f6c;
        box-shadow: 0 4px 12px rgba(0,0,0,.15);
    }

    .cab-info-body {
        display: flex;
        flex-direction: column;
        flex: 1;
        padding: 22px 24px 24px;
    }

    .cab-info-meta {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 14px;
        margin-bottom: 12px;
        color: #64748b;
        font-size: 11px;
        font-weight: 600;
    }

    .cab-info-meta span {
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }

    .cab-info-meta i {
        color: #d99a0b;
    }

    .cab-info-title {
        margin: 0 0 10px;
        color: #0a2f6c;
        font-size: 18px;
        font-weight: 800;
        line-height: 1.4;
    }

    .cab-info-title a {
        color: inherit;
        text-decoration: none;
    }

    .cab-info-title a:hover {
        color: #0d47a1;
    }

    .cab-info-summary {
        margin: 0 0 20px;
        color: #64748b;
        font-size: 13px;
        line-height: 1.75;
        flex: 1;
    }

    .cab-info-footer {
        padding-top: 14px;
        border-top: 1px solid #f1f5f9;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    .cab-info-link {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        color: #0d47a1;
        font-size: 12px;
        font-weight: 800;
        text-decoration: none;
        transition: gap .2s ease, color .2s ease;
    }

    .cab-info-link:hover {
        gap: 11px;
        color: #0a2f6c;
    }

    .cab-empty-state {
        padding: 64px 24px;
        text-align: center;
        background: #fff;
        border: 1px dashed #cbd5e1;
        border-radius: 18px;
    }

    .cab-empty-state i {
        font-size: 42px;
        color: #94a3b8;
        margin-bottom: 14px;
    }

    .cab-empty-state h3 {
        margin: 0 0 8px;
        color: #0a2f6c;
        font-size: 18px;
        font-weight: 800;
    }

    .cab-empty-state p {
        margin: 0 0 20px;
        color: #64748b;
        font-size: 13px;
    }

    .cab-reset-btn {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 10px 18px;
        border-radius: 8px;
        background: #0a2f6c;
        color: #fff;
        font-size: 12px;
        font-weight: 700;
        text-decoration: none;
    }

    @media (max-width: 768px) {
        .cab-info-container {
            width: calc(100% - 32px);
        }

        .cab-info-hero {
            padding: 58px 0 70px;
        }

        .cab-info-toolbar {
            padding: 16px;
        }

        .cab-info-search {
            max-width: 100%;
            width: 100%;
        }

        .cab-info-grid {
            grid-template-columns: 1fr;
        }
    }
</style>

<main class="cab-info-page cab-rice-surface">
    <section class="cab-info-hero">
        <div class="cab-info-container cab-hero-animate">
            <span class="cab-info-eyebrow">Pusat Informasi</span>
            <h1>Informasi, Event &amp; Karir</h1>
            <p>
                Ikuti pengumuman resmi, agenda kegiatan, serta peluang karir terbaru di lingkungan
                PT Citra Abadi Bermartabat.
            </p>
        </div>
    </section>

    <div class="cab-info-container">
        <div class="cab-info-toolbar" data-reveal>
            <div class="cab-info-filters" id="cabInfoFilters">
                <a href="<?= html_escape($cabInfoKategoriUrl('')) ?>"
                   data-kat=""
                   class="cab-filter-pill <?= $kategori_aktif === '' ? 'active' : '' ?>">
                    Semua
                    <span class="cab-pill-count"><?= (int) ($jumlah_kategori['semua'] ?? 0) ?></span>
                </a>
                <?php foreach ($kategori_list as $kat) : ?>
                    <a href="<?= html_escape($cabInfoKategoriUrl($kat)) ?>"
                       data-kat="<?= html_escape($kat) ?>"
                       class="cab-filter-pill <?= $kategori_aktif === $kat ? 'active' : '' ?>">
                        <?= html_escape($kat) ?>
                        <span class="cab-pill-count"><?= (int) ($jumlah_kategori[$kat] ?? 0) ?></span>
                    </a>
                <?php endforeach; ?>
            </div>

            <form method="get" action="<?= base_url('informasi') ?>" class="cab-info-search" id="cabInfoSearchForm">
                <?php if ($kategori_aktif !== '') : ?>
                    <input type="hidden" name="kategori" value="<?= html_escape($kategori_aktif) ?>">
                <?php endif; ?>
                <input type="text"
                       id="cabInfoSearchInput"
                       name="q"
                       value="<?= html_escape($keyword) ?>"
                       placeholder="Cari judul, lokasi, atau kata kunci...">
                <button type="submit">
                    <i class="fa-solid fa-magnifying-glass"></i>
                </button>
            </form>
        </div>

        <?php if (!empty($informasi)) : ?>
            <div class="cab-info-grid" id="cabInfoGrid">
                <?php foreach ($informasi as $idx => $row) :
                    $tglMulai = $cabFormatTanggal($row['tanggal_mulai'] ?? '');
                    $tglSelesai = $cabFormatTanggal($row['tanggal_selesai'] ?? '');
                    $periode = $tglMulai;
                    if ($tglMulai !== '' && $tglSelesai !== '' && $tglSelesai !== $tglMulai) {
                        $periode = $tglMulai . ' - ' . $tglSelesai;
                    } elseif ($periode === '' && !empty($row['created_at'])) {
                        $periode = $cabFormatTanggal(substr($row['created_at'], 0, 10));
                    }
                    $detailUrl = $cabInfoDetailUrl($row);
                    $searchBlob = strtolower(trim(($row['judul'] ?? '') . ' ' . ($row['ringkasan'] ?? '') . ' ' . ($row['lokasi'] ?? '') . ' ' . ($row['kategori'] ?? '')));
                ?>
                    <article class="cab-info-card"
                             data-reveal
                             data-delay="<?= min($idx * 70, 350) ?>"
                             data-kategori="<?= html_escape($row['kategori']) ?>"
                             data-search="<?= html_escape($searchBlob) ?>">
                        <a href="<?= html_escape($detailUrl) ?>" class="cab-info-thumb">
                            <img src="<?= html_escape($cabInfoImage($row['gambar'] ?? '')) ?>"
                                 alt="<?= html_escape($row['judul']) ?>"
                                 loading="lazy">
                            <span class="cab-info-badge">
                                <?= html_escape($row['kategori']) ?>
                            </span>
                        </a>

                        <div class="cab-info-body">
                            <div class="cab-info-meta">
                                <?php if ($periode !== '') : ?>
                                    <span>
                                        <i class="fa-regular fa-calendar"></i>
                                        <?= html_escape($periode) ?>
                                    </span>
                                <?php endif; ?>
                                <?php if (!empty($row['lokasi'])) : ?>
                                    <span>
                                        <i class="fa-solid fa-location-dot"></i>
                                        <?= html_escape($row['lokasi']) ?>
                                    </span>
                                <?php endif; ?>
                            </div>

                            <h2 class="cab-info-title">
                                <a href="<?= html_escape($detailUrl) ?>">
                                    <?= html_escape($row['judul']) ?>
                                </a>
                            </h2>

                            <p class="cab-info-summary">
                                <?= html_escape(character_limiter(strip_tags((string) ($row['ringkasan'] ?? '')), 150)) ?>
                            </p>

                            <div class="cab-info-footer">
                                <a href="<?= html_escape($detailUrl) ?>" class="cab-info-link">
                                    Baca Selengkapnya
                                    <i class="fa-solid fa-arrow-right"></i>
                                </a>
                            </div>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php else : ?>
            <div class="cab-empty-state">
                <i class="fa-regular fa-newspaper"></i>
                <h3>Belum Ada Informasi yang Sesuai</h3>
                <p>
                    <?php if ($kategori_aktif !== '' || $keyword !== '') : ?>
                        Tidak ditemukan informasi untuk filter atau pencarian Anda saat ini.
                    <?php else : ?>
                        Informasi terbaru akan segera kami publikasikan di halaman ini.
                    <?php endif; ?>
                </p>
                <?php if ($kategori_aktif !== '' || $keyword !== '') : ?>
                    <a href="<?= base_url('informasi') ?>" class="cab-reset-btn">
                        <i class="fa-solid fa-rotate-left"></i>
                        Tampilkan Semua Informasi
                    </a>
                <?php endif; ?>
            </div>
        <?php endif; ?>

        <div id="cabInfoDynamicEmpty" class="cab-empty-state" style="display:none;">
            <i class="fa-regular fa-newspaper"></i>
            <h3>Tidak Ada Informasi yang Cocok</h3>
            <p>Coba ubah kategori atau kata kunci pencarian Anda.</p>
            <button type="button" id="cabInfoResetBtn" class="cab-reset-btn" style="border:0;cursor:pointer;">
                <i class="fa-solid fa-rotate-left"></i>
                Tampilkan Semua
            </button>
        </div>
    </div>
</main>

<script>
document.addEventListener('DOMContentLoaded', function () {
    var grid = document.getElementById('cabInfoGrid');
    var filters = document.getElementById('cabInfoFilters');
    var searchInput = document.getElementById('cabInfoSearchInput');
    var searchForm = document.getElementById('cabInfoSearchForm');
    var emptyBox = document.getElementById('cabInfoDynamicEmpty');
    var resetBtn = document.getElementById('cabInfoResetBtn');
    if (!grid || !filters) return;

    var state = {
        kategori: <?= json_encode($kategori_aktif) ?>,
        q: <?= json_encode($keyword) ?>
    };

    var pager = window.CABUI && window.CABUI.createPager
        ? window.CABUI.createPager(grid, '.cab-info-card', { perPage: 6 })
        : { refresh: function () {} };

    function applyState() {
        var cards = grid.querySelectorAll('.cab-info-card');
        var q = (state.q || '').trim().toLowerCase();
        var visibleCount = 0;

        cards.forEach(function (card) {
            var matchKat = !state.kategori || card.getAttribute('data-kategori') === state.kategori;
            var matchQ = !q || (card.getAttribute('data-search') || '').indexOf(q) !== -1;
            var show = matchKat && matchQ;
            card.setAttribute('data-filter-hidden', show ? '0' : '1');
            if (show) visibleCount++;
        });

        filters.querySelectorAll('.cab-filter-pill').forEach(function (pill) {
            pill.classList.toggle('active', (pill.getAttribute('data-kat') || '') === state.kategori);
        });

        if (emptyBox) {
            emptyBox.style.display = visibleCount === 0 ? 'block' : 'none';
        }
        grid.style.display = visibleCount === 0 ? 'none' : '';
        pager.refresh(true);

        var params = new URLSearchParams();
        if (state.kategori) params.set('kategori', state.kategori);
        if (q) params.set('q', state.q.trim());
        var newUrl = window.location.pathname + (params.toString() ? '?' + params.toString() : '');
        window.history.replaceState({}, '', newUrl);
    }

    filters.addEventListener('click', function (e) {
        var pill = e.target.closest('.cab-filter-pill');
        if (!pill) return;
        e.preventDefault();
        state.kategori = pill.getAttribute('data-kat') || '';
        applyState();
    });

    if (searchInput) {
        searchInput.addEventListener('input', function () {
            state.q = this.value;
            applyState();
        });
    }

    if (searchForm) {
        searchForm.addEventListener('submit', function (e) {
            e.preventDefault();
            if (searchInput) state.q = searchInput.value;
            applyState();
        });
    }

    if (resetBtn) {
        resetBtn.addEventListener('click', function () {
            state.kategori = '';
            state.q = '';
            if (searchInput) searchInput.value = '';
            applyState();
        });
    }
});
</script>
