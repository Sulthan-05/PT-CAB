<?php
defined('BASEPATH') OR exit('No direct script access allowed');

$item = $produk;

$cabDetailImage = function ($path) {
    $path = trim((string) $path);

    if ($path === '') {
        return base_url('assets/images/pabrik-cab.webp');
    }

    if (preg_match('/^https?:\/\//i', $path)) {
        return $path;
    }

    $clean = ltrim($path, '/');
    if (strpos($clean, 'assets/') === 0) {
        return base_url($clean);
    }

    return base_url('assets/uploads/produk/' . $clean);
};

// Tentukan tautan WhatsApp
$cabWaUrl = '';
$rawTautan = trim((string) ($item['tautan_whatsapp'] ?? ''));
$rawNomor = trim((string) ($item['nomor_whatsapp'] ?? ''));
$pesanProduk = 'Halo PT Citra Abadi Bermartabat, saya ingin bertanya / memesan produk: ' . ($item['nama_produk'] ?? '');

if ($rawTautan !== '' && preg_match('/wa\.me\/p\/\d+\/\d+/i', $rawTautan)) {
    // Link katalog WhatsApp Business asli
    $cabWaUrl = preg_match('/^https?:\/\//i', $rawTautan) ? $rawTautan : 'https://' . ltrim($rawTautan, '/');
} elseif ($rawTautan !== '' && preg_match('/wa\.me\/(\d{8,15})(?:\?|$)/i', $rawTautan, $m)) {
    // Nomor WA valid pada tautan -> arahkan ke nomor dengan pesan nama produk
    $cabWaUrl = 'https://wa.me/' . $m[1] . '?text=' . rawurlencode($pesanProduk);
} elseif ($rawNomor !== '') {
    $nomor = preg_replace('/[^0-9]/', '', $rawNomor);
    if (substr($nomor, 0, 1) === '0') {
        $nomor = '62' . substr($nomor, 1);
    } elseif (substr($nomor, 0, 2) !== '62') {
        $nomor = '62' . $nomor;
    }
    if (strlen($nomor) >= 9 && strlen($nomor) <= 15) {
        $cabWaUrl = 'https://wa.me/' . $nomor . '?text=' . rawurlencode($pesanProduk);
    }
}

if ($cabWaUrl === '') {
    $cabWaUrl = 'https://wa.me/6281229080618?text=' . rawurlencode($pesanProduk);
}

$cabDetailUrl = base_url('produk');
?>

<style>
    .cab-detail-page {
        min-height: 100vh;
        padding-bottom: 80px;
        background: transparent;
    }

    .cab-detail-hero {
        padding: 35px 24px;
        color: #fff;
        background-color: #0A2F6C;
        background-image:
            linear-gradient(115deg, rgba(8, 38, 83, .92), rgba(13, 71, 161, .86)),
            url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' xmlns:xlink='http://www.w3.org/1999/xlink' width='120' height='120' viewBox='0 0 120 120'%3E%3Cdefs%3E%3Cg id='f'%3E%3Cg fill='none' stroke='%2393C5FD' stroke-opacity='.55' stroke-width='1.3'%3E%3Cellipse cx='0' cy='-17' rx='8' ry='14'/%3E%3Cellipse cx='0' cy='-17' rx='8' ry='14' transform='rotate(72)'/%3E%3Cellipse cx='0' cy='-17' rx='8' ry='14' transform='rotate(144)'/%3E%3Cellipse cx='0' cy='-17' rx='8' ry='14' transform='rotate(216)'/%3E%3Cellipse cx='0' cy='-17' rx='8' ry='14' transform='rotate(288)'/%3E%3C/g%3E%3Cg fill='%23FBBF24' fill-opacity='.8'%3E%3Ccircle cx='0' cy='-21' r='1.7'/%3E%3Ccircle cx='0' cy='-21' r='1.7' transform='rotate(72)'/%3E%3Ccircle cx='0' cy='-21' r='1.7' transform='rotate(144)'/%3E%3Ccircle cx='0' cy='-21' r='1.7' transform='rotate(216)'/%3E%3Ccircle cx='0' cy='-21' r='1.7' transform='rotate(288)'/%3E%3Ccircle r='4.5'/%3E%3C/g%3E%3Ccircle r='8.5' fill='none' stroke='%23FBBF24' stroke-opacity='.65' stroke-width='1' stroke-dasharray='1.5 3'/%3E%3C/g%3E%3Cg id='l' fill='none' stroke='%2393C5FD' stroke-opacity='.5' stroke-width='1.2' stroke-linecap='round'%3E%3Cpath d='M0,-20 C11,-9 11,9 0,20 C-11,9 -11,-9 0,-20Z'/%3E%3Cpath d='M0,-15 L0,15'/%3E%3Cpath d='M0,-7 L6,-12 M0,1 L7,-4 M0,9 L5,5 M0,-7 L-6,-12 M0,1 L-7,-4 M0,9 L-5,5'/%3E%3C/g%3E%3C/defs%3E%3Cuse xlink:href='%23f' transform='translate(60 60)'/%3E%3Cuse xlink:href='%23f' transform='translate(0 0) scale(.62)'/%3E%3Cuse xlink:href='%23f' transform='translate(120 0) scale(.62)'/%3E%3Cuse xlink:href='%23f' transform='translate(0 120) scale(.62)'/%3E%3Cuse xlink:href='%23f' transform='translate(120 120) scale(.62)'/%3E%3Cuse xlink:href='%23l' transform='translate(30 30) rotate(-45)'/%3E%3Cuse xlink:href='%23l' transform='translate(90 30) rotate(45)'/%3E%3Cuse xlink:href='%23l' transform='translate(30 90) rotate(-135)'/%3E%3Cuse xlink:href='%23l' transform='translate(90 90) rotate(135)'/%3E%3Cg fill='%2393C5FD' fill-opacity='.45'%3E%3Ccircle cx='60' cy='14' r='1.5'/%3E%3Ccircle cx='60' cy='106' r='1.5'/%3E%3Ccircle cx='14' cy='60' r='1.5'/%3E%3Ccircle cx='106' cy='60' r='1.5'/%3E%3Ccircle cx='52' cy='8' r='1'/%3E%3Ccircle cx='68' cy='8' r='1'/%3E%3Ccircle cx='52' cy='112' r='1'/%3E%3Ccircle cx='68' cy='112' r='1'/%3E%3Ccircle cx='8' cy='52' r='1'/%3E%3Ccircle cx='8' cy='68' r='1'/%3E%3Ccircle cx='112' cy='52' r='1'/%3E%3Ccircle cx='112' cy='68' r='1'/%3E%3C/g%3E%3C/svg%3E");
        background-size: auto, 120px 120px;
        background-repeat: repeat;
    }

    .cab-detail-hero-inner {
        width: min(1200px, 100%);
        margin: auto;
    }

    .cab-detail-breadcrumb {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 10px;
        color: rgba(255,255,255,.65);
        font-size: 11px;
    }

    .cab-detail-breadcrumb a {
        color: #fcd34d;
    }

    .cab-detail-container {
        width: min(1200px, calc(100% - 48px));
        margin: 45px auto 0;
    }

    .cab-detail-main {
        display: grid;
        grid-template-columns: minmax(0, 420px) minmax(0, 1fr);
        gap: 36px;
        align-items: center;
        background: #fff;
        border: 1px solid #e2e8f0;
        border-radius: 22px;
        padding: 30px;
        box-shadow: 0 14px 36px rgba(10,47,108,.06);
    }

    .cab-detail-image {
        position: relative;
        overflow: hidden;
        height: 360px;
        min-height: 0;
        padding: 20px;
        display: flex;
        align-items: center;
        justify-content: center;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        background: linear-gradient(180deg, #f8fafc 0%, #eff6ff 100%);
    }

    .cab-detail-image img {
        width: 100%;
        height: 100%;
        max-height: 320px;
        min-height: 0;
        display: block;
        object-fit: contain;
    }

    .cab-detail-featured {
        position: absolute;
        top: 18px;
        left: 18px;
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 9px 14px;
        border-radius: 30px;
        color: #713f12;
        background: #fcd34d;
        font-size: 10px;
        font-weight: 800;
    }

    .cab-detail-info {
        padding: 5px 0;
    }

    .cab-detail-category {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        margin-bottom: 17px;
        color: #b77900;
        font-size: 11px;
        font-weight: 800;
        letter-spacing: 1px;
        text-transform: uppercase;
    }

    .cab-detail-info h1 {
        margin: 0 0 16px;
        color: #0a2f6c;
        font-size: clamp(27px, 4vw, 38px);
        font-weight: 800;
        line-height: 1.3;
        letter-spacing: -.8px;
    }

    .cab-detail-short {
        margin: 0 0 25px;
        color: #64748b;
        font-size: 13px;
        line-height: 1.9;
    }

    .cab-detail-divider {
        height: 1px;
        margin: 24px 0;
        background: #e2e8f0;
    }

    .cab-detail-meta {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 12px;
    }

    .cab-detail-meta-item {
        padding: 16px;
        border: 1px solid #e8edf4;
        border-radius: 10px;
        background: #fff;
    }

    .cab-detail-meta-item small {
        display: block;
        margin-bottom: 7px;
        color: #94a3b8;
        font-size: 10px;
        font-weight: 700;
    }

    .cab-detail-meta-item strong {
        display: block;
        color: #0a2f6c;
        font-size: 12px;
        font-weight: 800;
    }

    .cab-detail-order {
        display: flex;
        align-items: center;
        gap: 12px;
        flex-wrap: wrap;
        margin-top: 28px;
    }

    .cab-detail-order a {
        min-height: 48px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
        padding: 0 22px;
        border-radius: 9px;
        font-size: 11px;
        font-weight: 800;
        transition: all .2s ease;
    }

    .cab-detail-wa {
        color: #fff;
        background: #168b52;
        box-shadow: 0 5px 15px rgba(22,139,82,.18);
    }

    .cab-detail-wa:hover {
        color: #fff;
        background: #117443;
        transform: translateY(-2px);
    }

    .cab-detail-contact {
        color: #0a2f6c;
        border: 1px solid #dbe3ed;
        background: #fff;
    }

    .cab-detail-contact:hover {
        color: #0d47a1;
        border-color: #0d47a1;
    }

    .cab-detail-content {
        margin-top: 55px;
        padding: 32px;
        border: 1px solid #e8edf4;
        border-radius: 15px;
        background: #fff;
        box-shadow: 0 6px 20px rgba(15,23,42,.035);
    }

    .cab-detail-section-heading {
        margin: 0 0 18px;
        color: #0a2f6c;
        font-size: 19px;
        font-weight: 800;
    }

    .cab-detail-description {
        color: #64748b;
        font-size: 12px;
        line-height: 2;
        overflow-wrap: anywhere;
    }

    .cab-detail-specification {
        margin-top: 30px;
    }

    .cab-detail-specification-content {
        padding: 20px;
        border-radius: 10px;
        color: #475569;
        background: #f8fafc;
        font-size: 12px;
        line-height: 2;
        overflow-wrap: anywhere;
    }

    .cab-detail-related {
        margin-top: 60px;
    }

    .cab-detail-related-heading {
        display: flex;
        justify-content: space-between;
        align-items: end;
        gap: 15px;
        margin-bottom: 25px;
    }

    .cab-detail-related-heading h2 {
        margin: 0 0 7px;
        color: #0a2f6c;
        font-size: 23px;
        font-weight: 800;
    }

    .cab-detail-related-heading p {
        margin: 0;
        color: #64748b;
        font-size: 11px;
    }

    .cab-detail-related-heading a {
        color: #0d47a1;
        font-size: 11px;
        font-weight: 800;
    }

    .cab-detail-related-grid {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 20px;
    }

    .cab-detail-related-card {
        overflow: hidden;
        border: 1px solid #e8edf4;
        border-radius: 12px;
        background: #fff;
        transition: .25s;
    }

    .cab-detail-related-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 25px rgba(15,23,42,.08);
    }

    .cab-detail-related-card img {
        width: 100%;
        height: 155px;
        display: block;
        object-fit: cover;
        background: #edf2f7;
    }

    .cab-detail-related-body {
        padding: 15px;
    }

    .cab-detail-related-body h3 {
        margin: 0 0 12px;
        color: #0a2f6c;
        font-size: 12px;
        font-weight: 800;
        line-height: 1.6;
    }

    .cab-detail-related-body a {
        color: #b77900;
        font-size: 10px;
        font-weight: 800;
    }

    @media (max-width: 850px) {
        .cab-detail-main {
            grid-template-columns: 1fr;
            gap: 30px;
        }

        .cab-detail-image,
        .cab-detail-image img {
            min-height: 320px;
        }

        .cab-detail-related-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 576px) {
        .cab-detail-container {
            width: calc(100% - 32px);
            margin-top: 28px;
        }

        .cab-detail-content {
            margin-top: 35px;
            padding: 22px;
        }

        .cab-detail-meta {
            grid-template-columns: 1fr 1fr;
        }

        .cab-detail-order {
            align-items: stretch;
            flex-direction: column;
        }

        .cab-detail-order a {
            width: 100%;
        }

        .cab-detail-related-grid {
            gap: 12px;
        }

        .cab-detail-related-card img {
            height: 125px;
        }

        .cab-detail-related-body {
            padding: 12px;
        }

        .cab-detail-related-heading {
            align-items: flex-start;
            flex-direction: column;
        }
    }
</style>

<main class="cab-detail-page">

    <!-- BREADCRUMB -->
    <section class="cab-detail-hero">
        <div class="cab-detail-hero-inner cab-hero-animate">

            <div class="cab-detail-breadcrumb">
                <a href="<?= base_url() ?>">Beranda</a>
                <i class="fa-solid fa-chevron-right"></i>
                <a href="<?= base_url('produk') ?>">Produk</a>
                <i class="fa-solid fa-chevron-right"></i>
                <span><?= html_escape($item['nama_produk']) ?></span>
            </div>

        </div>
    </section>

    <div class="cab-detail-container">

        <!-- INFORMASI UTAMA PRODUK -->
        <section class="cab-detail-main" data-reveal>

            <div class="cab-detail-image">

                <img src="<?= html_escape($cabDetailImage($item['foto_utama'] ?? '')) ?>"
                     alt="<?= html_escape($item['nama_produk']) ?>"
                     onerror="this.onerror=null;this.src='<?= base_url('assets/images/pabrik-cab.webp') ?>'">

                <?php if (!empty($item['produk_unggulan'])) : ?>
                    <span class="cab-detail-featured">
                        <i class="fa-solid fa-star"></i>
                        Produk Unggulan
                    </span>
                <?php endif; ?>

            </div>

            <div class="cab-detail-info">

                <div class="cab-detail-category">
                    <i class="fa-solid fa-layer-group"></i>
                    <?= html_escape($item['nama_kategori'] ?? 'Produk PT CAB') ?>
                </div>

                <h1><?= html_escape($item['nama_produk']) ?></h1>

                <?php if (!empty($item['deskripsi_singkat'])) : ?>
                    <p class="cab-detail-short">
                        <?= nl2br(html_escape($item['deskripsi_singkat'])) ?>
                    </p>
                <?php elseif (!empty($item['deskripsi'])) : ?>
                    <p class="cab-detail-short">
                        <?= nl2br(html_escape(character_limiter(strip_tags((string) $item['deskripsi']), 220))) ?>
                    </p>
                <?php endif; ?>

                <div class="cab-detail-divider"></div>

                <div class="cab-detail-meta">

                    <div class="cab-detail-meta-item">
                        <small>Kategori Produk</small>
                        <strong>
                            <?= html_escape($item['nama_kategori'] ?? '-') ?>
                        </strong>
                    </div>

                    <div class="cab-detail-meta-item">
                        <small>Berat / Kemasan</small>
                        <strong>
                            <?= !empty($item['berat'])
                                ? html_escape($item['berat'])
                                : 'Informasi belum tersedia' ?>
                        </strong>
                    </div>

                </div>

                <div class="cab-detail-order">

                    <?php if (!empty($cabWaUrl)) : ?>

                        <a href="<?= html_escape($cabWaUrl) ?>"
                           class="cab-detail-wa"
                           target="_blank"
                           rel="noopener noreferrer">
                            <i class="fa-brands fa-whatsapp"></i>
                            Tanya / Pesan Produk
                        </a>

                    <?php endif; ?>

                    <a href="<?= base_url('kontak-kami') ?>"
                       class="cab-detail-contact">
                        <i class="fa-regular fa-envelope"></i>
                        Hubungi Kami
                    </a>

                </div>

            </div>

        </section>

        <!-- DESKRIPSI DAN SPESIFIKASI -->
        <section class="cab-detail-content" data-reveal data-delay="80">

            <h2 class="cab-detail-section-heading">
                Informasi Produk
            </h2>

            <div class="cab-detail-description">
                <?php if (!empty($item['deskripsi'])) : ?>
                    <?= nl2br(html_escape($item['deskripsi'])) ?>
                <?php elseif (!empty($item['deskripsi_singkat'])) : ?>
                    <?= nl2br(html_escape($item['deskripsi_singkat'])) ?>
                <?php else : ?>
                    Informasi lengkap mengenai produk ini dapat ditanyakan
                    langsung kepada tim PT Citra Abadi Bermartabat.
                <?php endif; ?>
            </div>

            <?php if (!empty($item['spesifikasi'])) : ?>

                <div class="cab-detail-specification">

                    <h2 class="cab-detail-section-heading">
                        Spesifikasi Produk
                    </h2>

                    <div class="cab-detail-specification-content">
                        <?= nl2br(html_escape($item['spesifikasi'])) ?>
                    </div>

                </div>

            <?php endif; ?>

        </section>

        <!-- PRODUK LAIN -->
        <?php if (!empty($produk_lain)) : ?>

            <section class="cab-detail-related">

                <div class="cab-detail-related-heading">

                    <div>
                        <h2>Produk Lainnya</h2>
                        <p>Temukan pilihan produk lainnya dari kategori yang sama.</p>
                    </div>

                    <a href="<?= base_url('produk') ?>">
                        Lihat Semua Produk
                        <i class="fa-solid fa-arrow-right"></i>
                    </a>

                </div>

                <div class="cab-detail-related-grid">

                    <?php foreach ($produk_lain as $lain) : ?>

                        <?php
                        $slugLain = !empty($lain['slug'])
                            ? $lain['slug']
                            : $lain['id_produk'];

                        $urlLain = base_url('produk/' . rawurlencode($slugLain));
                        ?>

                        <article class="cab-detail-related-card">

                            <a href="<?= html_escape($urlLain) ?>">
                                <img src="<?= html_escape($cabDetailImage($lain['foto_utama'] ?? '')) ?>"
                                     alt="<?= html_escape($lain['nama_produk']) ?>"
                                     loading="lazy"
                                     onerror="this.onerror=null;this.src='<?= base_url('assets/images/pabrik-cab.webp') ?>'">
                            </a>

                            <div class="cab-detail-related-body">

                                <h3>
                                    <?= html_escape($lain['nama_produk']) ?>
                                </h3>

                                <a href="<?= html_escape($urlLain) ?>">
                                    Lihat Detail
                                    <i class="fa-solid fa-arrow-right"></i>
                                </a>

                            </div>

                        </article>

                    <?php endforeach; ?>

                </div>

            </section>

        <?php endif; ?>

    </div>

</main>
