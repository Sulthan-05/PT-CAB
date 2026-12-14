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

    return base_url(ltrim($path, '/'));
};

// Tentukan tautan WhatsApp
$cabWaUrl = '';

if (!empty($item['tautan_whatsapp'])) {
    $cabWaUrl = trim($item['tautan_whatsapp']);

    if (!preg_match('/^https?:\/\//i', $cabWaUrl)) {
        $cabWaUrl = 'https://' . ltrim($cabWaUrl, '/');
    }
} elseif (!empty($item['nomor_whatsapp'])) {
    $nomor = preg_replace('/[^0-9]/', '', $item['nomor_whatsapp']);

    if (substr($nomor, 0, 1) === '0') {
        $nomor = '62' . substr($nomor, 1);
    } elseif (substr($nomor, 0, 1) === '8') {
        $nomor = '62' . $nomor;
    }

    if ($nomor !== '') {
        $pesan = 'Halo PT Citra Abadi Bermartabat, saya ingin mendapatkan informasi mengenai produk ' . $item['nama_produk'] . '.';

        $cabWaUrl = 'https://wa.me/' . $nomor . '?text=' . rawurlencode($pesan);
    }
}

$cabDetailUrl = base_url('produk');
?>

<style>
    .cab-detail-page {
        min-height: 100vh;
        padding-bottom: 80px;
        background: #f8fafc;
    }

    .cab-detail-hero {
        padding: 35px 24px;
        color: #fff;
        background: linear-gradient(115deg, #082653, #0d47a1);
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
        grid-template-columns: minmax(0, 1fr) minmax(0, 1fr);
        gap: 45px;
        align-items: start;
    }

    .cab-detail-image {
        position: relative;
        overflow: hidden;
        min-height: 400px;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        background: #edf2f7;
        box-shadow: 0 10px 30px rgba(15,23,42,.07);
    }

    .cab-detail-image img {
        width: 100%;
        height: 100%;
        min-height: 400px;
        display: block;
        object-fit: cover;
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
        <div class="cab-detail-hero-inner">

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
        <section class="cab-detail-main">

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

                    <a href="<?= base_url('kontak') ?>"
                       class="cab-detail-contact">
                        <i class="fa-regular fa-envelope"></i>
                        Hubungi Kami
                    </a>

                </div>

            </div>

        </section>

        <!-- DESKRIPSI DAN SPESIFIKASI -->
        <section class="cab-detail-content">

            <h2 class="cab-detail-section-heading">
                Informasi Produk
            </h2>

            <div class="cab-detail-description">
                <?php if (!empty($item['deskripsi'])) : ?>
                    <?= nl2br(html_escape($item['deskripsi'])) ?>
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
