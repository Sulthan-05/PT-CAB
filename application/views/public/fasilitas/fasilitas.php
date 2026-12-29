<?php
defined('BASEPATH') OR exit('No direct script access allowed');

$cabFasilitasImage = function ($path) {
    $path = trim((string) $path);
    if ($path === '') {
        return base_url('assets/images/pabrik-cab.webp');
    }
    if (preg_match('/^https?:\/\//i', $path)) {
        return $path;
    }
    return base_url('assets/uploads/fasilitas/' . ltrim($path, '/'));
};

$cabFasilitasKatUrl = function ($kat) use ($keyword) {
    $params = [];
    if ($kat !== '') {
        $params['kategori'] = $kat;
    }
    if (!empty($keyword)) {
        $params['q'] = $keyword;
    }
    return base_url('fasilitas') . (!empty($params) ? '?' . http_build_query($params) : '');
};
?>

<style>
    .cab-fasilitas-page {
        min-height: 100vh;
        padding-bottom: 84px;
    }

    .cab-batik-banner {
        position: relative;
        overflow: hidden;
        color: #fff;
        background-color: #0A2F6C;
        background-image:
            linear-gradient(110deg, rgba(10,47,108,.74), rgba(13,71,161,.68)),
            url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' xmlns:xlink='http://www.w3.org/1999/xlink' width='120' height='120' viewBox='0 0 120 120'%3E%3Cdefs%3E%3Cg id='f'%3E%3Cg fill='none' stroke='%2393C5FD' stroke-opacity='.55' stroke-width='1.3'%3E%3Cellipse cx='0' cy='-17' rx='8' ry='14'/%3E%3Cellipse cx='0' cy='-17' rx='8' ry='14' transform='rotate(72)'/%3E%3Cellipse cx='0' cy='-17' rx='8' ry='14' transform='rotate(144)'/%3E%3Cellipse cx='0' cy='-17' rx='8' ry='14' transform='rotate(216)'/%3E%3Cellipse cx='0' cy='-17' rx='8' ry='14' transform='rotate(288)'/%3E%3C/g%3E%3Cg fill='%23FBBF24' fill-opacity='.8'%3E%3Ccircle cx='0' cy='-21' r='1.7'/%3E%3Ccircle cx='0' cy='-21' r='1.7' transform='rotate(72)'/%3E%3Ccircle cx='0' cy='-21' r='1.7' transform='rotate(144)'/%3E%3Ccircle cx='0' cy='-21' r='1.7' transform='rotate(216)'/%3E%3Ccircle cx='0' cy='-21' r='1.7' transform='rotate(288)'/%3E%3Ccircle r='4.5'/%3E%3C/g%3E%3Ccircle r='8.5' fill='none' stroke='%23FBBF24' stroke-opacity='.65' stroke-width='1' stroke-dasharray='1.5 3'/%3E%3C/g%3E%3Cg id='l' fill='none' stroke='%2393C5FD' stroke-opacity='.5' stroke-width='1.2' stroke-linecap='round'%3E%3Cpath d='M0,-20 C11,-9 11,9 0,20 C-11,9 -11,-9 0,-20Z'/%3E%3Cpath d='M0,-15 L0,15'/%3E%3Cpath d='M0,-7 L6,-12 M0,1 L7,-4 M0,9 L5,5 M0,-7 L-6,-12 M0,1 L-7,-4 M0,9 L-5,5'/%3E%3C/g%3E%3C/defs%3E%3Cuse xlink:href='%23f' transform='translate(60 60)'/%3E%3Cuse xlink:href='%23f' transform='translate(0 0) scale(.62)'/%3E%3Cuse xlink:href='%23f' transform='translate(120 0) scale(.62)'/%3E%3Cuse xlink:href='%23f' transform='translate(0 120) scale(.62)'/%3E%3Cuse xlink:href='%23f' transform='translate(120 120) scale(.62)'/%3E%3Cuse xlink:href='%23l' transform='translate(30 30) rotate(-45)'/%3E%3Cuse xlink:href='%23l' transform='translate(90 30) rotate(45)'/%3E%3Cuse xlink:href='%23l' transform='translate(30 90) rotate(-135)'/%3E%3Cuse xlink:href='%23l' transform='translate(90 90) rotate(135)'/%3E%3Cg fill='%2393C5FD' fill-opacity='.45'%3E%3Ccircle cx='60' cy='14' r='1.5'/%3E%3Ccircle cx='60' cy='106' r='1.5'/%3E%3Ccircle cx='14' cy='60' r='1.5'/%3E%3Ccircle cx='106' cy='60' r='1.5'/%3E%3Ccircle cx='52' cy='8' r='1'/%3E%3Ccircle cx='68' cy='8' r='1'/%3E%3Ccircle cx='52' cy='112' r='1'/%3E%3Ccircle cx='68' cy='112' r='1'/%3E%3Ccircle cx='8' cy='52' r='1'/%3E%3Ccircle cx='8' cy='68' r='1'/%3E%3Ccircle cx='112' cy='52' r='1'/%3E%3Ccircle cx='112' cy='68' r='1'/%3E%3C/g%3E%3C/svg%3E");
        background-size: auto, 120px 120px;
        background-repeat: repeat;
    }

    .cab-fasilitas-hero {
        padding: 76px 24px 82px;
    }

    .cab-fasilitas-hero::after {
        content: "";
        position: absolute;
        inset: auto 0 0;
        height: 5px;
        background: linear-gradient(90deg, #F59E0B, #FBBF24 45%, transparent);
    }

    .cab-fasilitas-container {
        width: min(1200px, calc(100% - 48px));
        margin: 0 auto;
        position: relative;
        z-index: 1;
    }

    .cab-fasilitas-eyebrow {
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

    .cab-fasilitas-eyebrow::before {
        content: "";
        width: 28px;
        height: 2px;
        background: #fbbf24;
    }

    .cab-fasilitas-hero h1 {
        max-width: 760px;
        margin: 0 0 16px;
        color: #fff;
        font-size: clamp(30px, 4.5vw, 48px);
        font-weight: 800;
        line-height: 1.15;
        letter-spacing: -1px;
    }

    .cab-fasilitas-hero p {
        max-width: 680px;
        margin: 0;
        color: rgba(255,255,255,.84);
        font-size: 14px;
        line-height: 1.85;
    }

    .cab-fasilitas-toolbar {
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

    .cab-fasilitas-filters {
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

    .cab-fasilitas-search {
        display: flex;
        align-items: center;
        gap: 8px;
        flex: 1 1 260px;
        max-width: 340px;
    }

    .cab-fasilitas-search input {
        width: 100%;
        height: 42px;
        padding: 0 14px;
        border: 1px solid #cbd5e1;
        border-radius: 10px;
        font-size: 13px;
        color: #1e293b;
        outline: none;
    }

    .cab-fasilitas-search input:focus {
        border-color: #0d47a1;
        box-shadow: 0 0 0 3px rgba(13,71,161,.12);
    }

    .cab-fasilitas-search button {
        height: 42px;
        padding: 0 16px;
        border: 0;
        border-radius: 10px;
        background: #0a2f6c;
        color: #fff;
        font-size: 12px;
        font-weight: 700;
        cursor: pointer;
        flex-shrink: 0;
    }

    .cab-fasilitas-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(340px, 1fr));
        gap: 26px;
    }

    .cab-fasilitas-card {
        display: flex;
        flex-direction: column;
        background: #fff;
        border: 1px solid #e2e8f0;
        border-radius: 18px;
        overflow: hidden;
        box-shadow: 0 8px 24px rgba(15,23,42,.04);
        transition: transform .25s ease, box-shadow .25s ease, border-color .25s ease;
    }

    .cab-fasilitas-card:hover {
        transform: translateY(-4px);
        border-color: #f4d994;
        box-shadow: 0 18px 38px rgba(10,47,108,.10);
    }

    .cab-fasilitas-thumb {
        position: relative;
        height: 230px;
        overflow: hidden;
        background: #0a2f6c;
    }

    .cab-fasilitas-thumb img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
        transition: transform .4s ease;
    }

    .cab-fasilitas-card:hover .cab-fasilitas-thumb img {
        transform: scale(1.04);
    }

    .cab-fasilitas-badge {
        position: absolute;
        top: 14px;
        left: 14px;
        padding: 6px 13px;
        border-radius: 999px;
        background: #fbbf24;
        color: #0a2f6c;
        font-size: 10px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: .5px;
        box-shadow: 0 4px 12px rgba(0,0,0,.15);
    }

    .cab-fasilitas-body {
        padding: 24px;
        flex: 1;
        display: flex;
        flex-direction: column;
    }

    .cab-fasilitas-body h2 {
        margin: 0 0 10px;
        color: #0a2f6c;
        font-size: 19px;
        font-weight: 800;
        line-height: 1.35;
    }

    .cab-fasilitas-body p {
        margin: 0;
        color: #64748b;
        font-size: 13px;
        line-height: 1.8;
    }

    /* BANNER CTA BIRU BERMOTIF BATIK */
    .cab-cta-banner {
        margin-top: 56px;
        padding: 42px 40px;
        border-radius: 20px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 24px;
        flex-wrap: wrap;
        border-bottom: 5px solid #fbbf24;
    }

    .cab-cta-banner h3 {
        margin: 0 0 8px;
        color: #fff;
        font-size: 24px;
        font-weight: 800;
    }

    .cab-cta-banner p {
        margin: 0;
        max-width: 620px;
        color: rgba(255,255,255,.84);
        font-size: 13px;
        line-height: 1.75;
    }

    .cab-cta-btn {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        padding: 14px 24px;
        border-radius: 10px;
        background: #fbbf24;
        color: #0a2f6c;
        font-size: 13px;
        font-weight: 800;
        text-decoration: none;
        transition: transform .2s ease, background .2s ease;
        flex-shrink: 0;
    }

    .cab-cta-btn:hover {
        background: #fcd34d;
        color: #0a2f6c;
        transform: translateY(-2px);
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

    /* FASILITAS BAGI CUSTOMER & SUPPLIER */
    .cab-guide-panel {
        margin-top: 52px;
        padding: 40px 36px;
        border-radius: 22px;
        background: linear-gradient(125deg, #e0f2fe 0%, #f8fafc 48%, #fef3c7 100%);
        border: 1px solid #dbeafe;
        box-shadow: 0 12px 32px rgba(10, 47, 108, .06);
    }

    .cab-guide-header {
        text-align: center;
        max-width: 680px;
        margin: 0 auto 30px;
    }

    .cab-guide-header h2 {
        margin: 0 0 10px;
        color: #0a2f6c;
        font-size: clamp(22px, 3vw, 30px);
        font-weight: 800;
    }

    .cab-guide-header p {
        margin: 0;
        color: #475569;
        font-size: 13px;
        line-height: 1.7;
    }

    .cab-steps-grid {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 18px;
    }

    .cab-supplier-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 20px;
    }

    .cab-step-card {
        position: relative;
        background: #fff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 24px 20px 22px;
        box-shadow: 0 8px 22px rgba(10, 47, 108, .05);
        transition: transform .22s ease, box-shadow .22s ease, border-color .22s ease;
    }

    .cab-step-card:hover {
        transform: translateY(-4px);
        border-color: #fbbf24;
        box-shadow: 0 14px 30px rgba(10, 47, 108, .10);
    }

    .cab-step-num {
        position: absolute;
        top: 14px;
        right: 18px;
        font-size: 30px;
        font-weight: 800;
        color: rgba(217, 154, 11, .22);
        line-height: 1;
        pointer-events: none;
    }

    .cab-step-card h3 {
        margin: 0 0 10px;
        padding-right: 38px;
        color: #0a2f6c;
        font-size: 15px;
        font-weight: 800;
        line-height: 1.4;
    }

    .cab-step-card p {
        margin: 0;
        color: #64748b;
        font-size: 12px;
        line-height: 1.7;
    }

    .cab-consult-bar {
        margin-top: 24px;
        padding: 22px 26px;
        border-radius: 16px;
        background: rgba(255, 255, 255, .9);
        border: 1px solid #fde68a;
        box-shadow: 0 8px 22px rgba(10, 47, 108, .05);
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 20px;
        flex-wrap: wrap;
    }

    .cab-consult-bar h3 {
        margin: 0 0 6px;
        color: #0a2f6c;
        font-size: 17px;
        font-weight: 800;
    }

    .cab-consult-bar p {
        margin: 0;
        color: #475569;
        font-size: 12px;
        line-height: 1.65;
        max-width: 640px;
    }

    .cab-wa-btn {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        padding: 13px 22px;
        border-radius: 10px;
        background: #10b981;
        color: #fff;
        font-size: 13px;
        font-weight: 800;
        text-decoration: none;
        box-shadow: 0 8px 20px rgba(16, 185, 129, .28);
        transition: transform .2s ease, background .2s ease;
        flex-shrink: 0;
    }

    .cab-wa-btn:hover {
        background: #059669;
        color: #fff;
        transform: translateY(-2px);
    }

    @media (max-width: 1024px) {
        .cab-steps-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 768px) {
        .cab-fasilitas-container {
            width: calc(100% - 32px);
        }

        .cab-fasilitas-hero {
            padding: 58px 0 70px;
        }

        .cab-fasilitas-toolbar {
            padding: 16px;
        }

        .cab-fasilitas-search {
            max-width: 100%;
            width: 100%;
        }

        .cab-fasilitas-grid,
        .cab-steps-grid,
        .cab-supplier-grid {
            grid-template-columns: 1fr;
        }

        .cab-guide-panel {
            padding: 26px 18px;
        }

        .cab-cta-banner {
            padding: 28px 24px;
        }
    }
</style>

<main class="cab-fasilitas-page cab-rice-surface">
    <section class="cab-batik-banner cab-fasilitas-hero">
        <div class="cab-fasilitas-container cab-hero-animate">
            <span class="cab-fasilitas-eyebrow">Sarana &amp; Infrastruktur</span>
            <h1>Fasilitas Perusahaan</h1>
            <p>
                Dukungan sarana produksi modern, pengendalian mutu terpadu, serta area pelayanan yang
                nyaman bagi tamu, supplier, dan pelanggan PT Citra Abadi Bermartabat.
            </p>
        </div>
    </section>

    <div class="cab-fasilitas-container">
        <div class="cab-fasilitas-toolbar" data-reveal>
            <div class="cab-fasilitas-filters" id="cabFasilitasFilters">
                <a href="<?= html_escape($cabFasilitasKatUrl('')) ?>"
                   data-kat=""
                   class="cab-filter-pill <?= $kategori_aktif === '' ? 'active' : '' ?>">
                    Semua
                    <span class="cab-pill-count"><?= (int) $total_semua ?></span>
                </a>
                <?php foreach ($kategori_map as $kat => $jumlah) : ?>
                    <a href="<?= html_escape($cabFasilitasKatUrl($kat)) ?>"
                       data-kat="<?= html_escape($kat) ?>"
                       class="cab-filter-pill <?= $kategori_aktif === $kat ? 'active' : '' ?>">
                        <?= html_escape($kat) ?>
                        <span class="cab-pill-count"><?= (int) $jumlah ?></span>
                    </a>
                <?php endforeach; ?>
            </div>

            <form method="get" action="<?= base_url('fasilitas') ?>" class="cab-fasilitas-search" id="cabFasilitasSearchForm">
                <?php if ($kategori_aktif !== '') : ?>
                    <input type="hidden" name="kategori" value="<?= html_escape($kategori_aktif) ?>">
                <?php endif; ?>
                <input type="text"
                       id="cabFasilitasSearchInput"
                       name="q"
                       value="<?= html_escape($keyword) ?>"
                       placeholder="Cari fasilitas...">
                <button type="submit">
                    <i class="fa-solid fa-magnifying-glass"></i>
                </button>
            </form>
        </div>

        <?php if (!empty($fasilitas)) : ?>
            <div class="cab-fasilitas-grid" id="cabFasilitasGrid">
                <?php foreach ($fasilitas as $idx => $item) :
                    $imgUrl = $cabFasilitasImage($item['foto'] ?? '');
                    $searchBlob = strtolower(trim(($item['nama_fasilitas'] ?? '') . ' ' . ($item['deskripsi'] ?? '') . ' ' . ($item['kategori'] ?? '')));
                ?>
                    <article class="cab-fasilitas-card"
                             style="cursor:pointer;"
                             data-reveal
                             data-delay="<?= min($idx * 70, 350) ?>"
                             data-kategori="<?= html_escape($item['kategori'] ?? '') ?>"
                             data-search="<?= html_escape($searchBlob) ?>"
                             data-title="<?= html_escape($item['nama_fasilitas']) ?>"
                             data-img="<?= html_escape($imgUrl) ?>"
                             data-desc="<?= html_escape($item['deskripsi'] ?? '') ?>">
                        <div class="cab-fasilitas-thumb">
                            <img src="<?= html_escape($imgUrl) ?>"
                                 alt="<?= html_escape($item['nama_fasilitas']) ?>"
                                 loading="lazy">
                            <?php if (!empty($item['kategori'])) : ?>
                                <span class="cab-fasilitas-badge">
                                    <?= html_escape($item['kategori']) ?>
                                </span>
                            <?php endif; ?>
                        </div>

                        <div class="cab-fasilitas-body">
                            <h2><?= html_escape($item['nama_fasilitas']) ?></h2>
                            <p>
                                <?= nl2br(html_escape((string) ($item['deskripsi'] ?? ''))) ?>
                            </p>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php else : ?>
            <div class="cab-empty-state">
                <i class="fa-solid fa-industry"></i>
                <h3>Belum Ada Data Fasilitas</h3>
                <p>
                    <?php if ($kategori_aktif !== '' || $keyword !== '') : ?>
                        Tidak ada fasilitas yang cocok dengan filter atau kata kunci Anda.
                    <?php else : ?>
                        Data fasilitas perusahaan akan segera diperbarui.
                    <?php endif; ?>
                </p>
                <?php if ($kategori_aktif !== '' || $keyword !== '') : ?>
                    <a href="<?= base_url('fasilitas') ?>" class="cab-reset-btn">
                        <i class="fa-solid fa-rotate-left"></i>
                        Tampilkan Semua Fasilitas
                    </a>
                <?php endif; ?>
            </div>
        <?php endif; ?>

        <div id="cabFasilitasDynamicEmpty" class="cab-empty-state" style="display:none;">
            <i class="fa-solid fa-industry"></i>
            <h3>Tidak Ada Fasilitas yang Cocok</h3>
            <p>Coba pilih kategori lain atau ubah kata kunci pencarian.</p>
            <button type="button" id="cabFasilitasResetBtn" class="cab-reset-btn" style="border:0;cursor:pointer;">
                <i class="fa-solid fa-rotate-left"></i>
                Tampilkan Semua
            </button>
        </div>

        <?php
        $waLabel = !empty($kontak_wa['nama_akun'])
            ? $kontak_wa['nama_akun']
            : (!empty($footer['telepon']) ? $footer['telepon'] : '+62 812-2908-0618');
        $waHref = !empty($kontak_wa['url'])
            ? $kontak_wa['url']
            : 'https://wa.me/6281229080618';
        ?>

        <!-- FASILITAS BAGI CUSTOMER -->
        <section class="cab-guide-panel" data-reveal>
            <div class="cab-guide-header">
                <h2>Fasilitas Bagi Customer</h2>
                <p>
                    Bagi Customer yang masih bingung bagaimana cara membeli produk dari PT CAB namun tidak ingin
                    datang langsung, pemesanan dapat dilakukan secara online melalui website ini.
                </p>
            </div>

            <div class="cab-steps-grid">
                <div class="cab-step-card" data-reveal data-delay="40">
                    <span class="cab-step-num">01</span>
                    <h3>Buka Halaman Katalog Produk</h3>
                    <p>
                        Pada halaman Produk tersedia berbagai pilihan beras PT CAB lengkap dengan kategori
                        dan deskripsi untuk membantu Anda memilih produk yang sesuai.
                    </p>
                </div>

                <div class="cab-step-card" data-reveal data-delay="100">
                    <span class="cab-step-num">02</span>
                    <h3>Pilih Produk</h3>
                    <p>
                        Pilih jenis dan varian beras yang ingin dibeli, lalu buka detail produk dan tekan
                        tombol pesan untuk melanjutkan ke tahap konfirmasi.
                    </p>
                </div>

                <div class="cab-step-card" data-reveal data-delay="160">
                    <span class="cab-step-num">03</span>
                    <h3>Konfirmasi Pesanan Via WhatsApp</h3>
                    <p>
                        Setelah memilih produk di website, Anda akan diarahkan ke WhatsApp resmi kami untuk
                        konfirmasi jumlah, pengiriman, dan pemrosesan tahap berikutnya.
                    </p>
                </div>

                <div class="cab-step-card" data-reveal data-delay="220">
                    <span class="cab-step-num">04</span>
                    <h3>Pemesanan Produk Sukses</h3>
                    <p>
                        Pesanan diproses dan dimuat langsung dari PT CAB dengan standar pengemasan higienis
                        serta pengawasan mutu hingga sampai ke tujuan.
                    </p>
                </div>
            </div>

            <div class="cab-consult-bar">
                <div>
                    <h3>Konsultasi Hubungi Contact</h3>
                    <p>
                        Tanyakan harga gabah harian, ketersediaan tonase stok beras, permintaan sertifikasi
                        analisa lab SNI, atau pengajuan jadwal muat armada Anda sekarang.
                    </p>
                </div>
                <a href="<?= html_escape($waHref) ?>"
                   target="_blank"
                   rel="noopener noreferrer"
                   class="cab-wa-btn">
                    <i class="fa-brands fa-whatsapp"></i>
                    Chat WhatsApp: <?= html_escape($waLabel) ?>
                </a>
            </div>
        </section>

        <!-- FASILITAS BAGI SUPPLIER -->
        <section class="cab-guide-panel" style="margin-top: 28px;" data-reveal>
            <div class="cab-guide-header">
                <h2>Fasilitas Bagi Supplier</h2>
                <p>
                    Bagi Supplier kami menyediakan 2 layanan utama yang penting bagi pemasok gabah maupun
                    pengelolaan stok gudang untuk melakukan berbagai kegiatan di PT CAB.
                </p>
            </div>

            <div class="cab-supplier-grid">
                <div class="cab-step-card" data-reveal data-delay="60">
                    <span class="cab-step-num">01</span>
                    <h3>Pecah Kulit</h3>
                    <p>
                        Supplier dapat memanfaatkan fasilitas pengupasan kulit gabah (sekam) menjadi beras
                        pecah kulit dengan mesin modern agar siap untuk tahap pengolahan selanjutnya.
                    </p>
                </div>

                <div class="cab-step-card" data-reveal data-delay="140">
                    <span class="cab-step-num">02</span>
                    <h3>Gabah</h3>
                    <p>
                        Untuk menjaga stabilitas stok gudang, supplier dapat melakukan pasokan dan transaksi
                        penyerapan gabah secara langsung bersama PT Citra Abadi Bermartabat.
                    </p>
                </div>
            </div>
        </section>

        <section class="cab-batik-banner cab-cta-banner" data-reveal>
            <div>
                <h3>Ingin Berkunjung atau Bermitra dengan Kami?</h3>
                <p>
                    Tim kami siap menyambut kunjungan kerja, kerja sama pasokan gabah, maupun kemitraan
                    distribusi beras berkualitas.
                </p>
            </div>
            <a href="<?= base_url('kontak-kami') ?>" class="cab-cta-btn">
                Hubungi Kami
                <i class="fa-solid fa-arrow-right"></i>
            </a>
        </section>
    </div>
</main>

<script>
document.addEventListener('DOMContentLoaded', function () {
    var grid = document.getElementById('cabFasilitasGrid');
    var filters = document.getElementById('cabFasilitasFilters');
    var searchInput = document.getElementById('cabFasilitasSearchInput');
    var searchForm = document.getElementById('cabFasilitasSearchForm');
    var emptyBox = document.getElementById('cabFasilitasDynamicEmpty');
    var resetBtn = document.getElementById('cabFasilitasResetBtn');
    if (!grid || !filters) return;

    var state = {
        kategori: <?= json_encode($kategori_aktif) ?>,
        q: <?= json_encode($keyword) ?>
    };

    var pager = window.CABUI && window.CABUI.createPager
        ? window.CABUI.createPager(grid, '.cab-fasilitas-card', { perPage: 6 })
        : { refresh: function () {} };

    function applyState() {
        var cards = grid.querySelectorAll('.cab-fasilitas-card');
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

        if (emptyBox) emptyBox.style.display = visibleCount === 0 ? 'block' : 'none';
        grid.style.display = visibleCount === 0 ? 'none' : '';
        pager.refresh(true);

        var params = new URLSearchParams();
        if (state.kategori) params.set('kategori', state.kategori);
        if (q) params.set('q', state.q.trim());
        window.history.replaceState({}, '', window.location.pathname + (params.toString() ? '?' + params.toString() : ''));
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

    grid.addEventListener('click', function (e) {
        var card = e.target.closest('.cab-fasilitas-card');
        if (!card || !window.CABUI) return;
        var img = card.getAttribute('data-img') || '';
        var title = card.getAttribute('data-title') || '';
        var kat = card.getAttribute('data-kategori') || '';
        var desc = card.getAttribute('data-desc') || '';
        var wrap = document.createElement('div');
        wrap.innerHTML =
            '<div style="height:300px;overflow:hidden;background:#0a2f6c;position:relative;">' +
                '<img src="' + img.replace(/"/g, '&quot;') + '" style="width:100%;height:100%;object-fit:cover;display:block;">' +
                (kat ? '<span style="position:absolute;top:16px;left:16px;padding:6px 14px;border-radius:999px;background:#fbbf24;color:#0a2f6c;font-size:11px;font-weight:800;text-transform:uppercase;"></span>' : '') +
            '</div>' +
            '<div style="padding:26px 28px;">' +
                '<h3 style="margin:0 0 12px;color:#0a2f6c;font-size:22px;font-weight:800;"></h3>' +
                '<p style="margin:0;color:#475569;font-size:14px;line-height:1.85;white-space:pre-line;"></p>' +
            '</div>';
        if (kat) wrap.querySelector('span').textContent = kat;
        wrap.querySelector('h3').textContent = title;
        wrap.querySelector('p').textContent = desc;
        window.CABUI.openModal(wrap.innerHTML);
    });
});
</script>
