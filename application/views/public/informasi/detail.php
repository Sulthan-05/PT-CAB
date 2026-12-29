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

$cabFormatTanggal = function ($tgl) {
    $tgl = trim((string) $tgl);
    if ($tgl === '' || $tgl === '0000-00-00') {
        return '';
    }
    $bulan = [
        1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
        5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
        9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
    ];
    $ts = strtotime($tgl);
    if (!$ts) {
        return $tgl;
    }
    return date('d', $ts) . ' ' . ($bulan[(int) date('n', $ts)] ?? date('F', $ts)) . ' ' . date('Y', $ts);
};

$tglMulai = $cabFormatTanggal($item['tanggal_mulai'] ?? '');
$tglSelesai = $cabFormatTanggal($item['tanggal_selesai'] ?? '');
$tglTerbit = !empty($item['created_at']) ? $cabFormatTanggal(substr($item['created_at'], 0, 10)) : '';
?>

<style>
    .cab-info-detail-page {
        background: #f8fafc;
        min-height: 100vh;
        padding-bottom: 84px;
    }

    .cab-detail-banner {
        position: relative;
        overflow: hidden;
        padding: 58px 24px 66px;
        color: #fff;
        background-color: #0A2F6C;
        background-image:
            linear-gradient(110deg, rgba(10,47,108,.92), rgba(13,71,161,.86)),
            url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' xmlns:xlink='http://www.w3.org/1999/xlink' width='120' height='120' viewBox='0 0 120 120'%3E%3Cdefs%3E%3Cg id='f'%3E%3Cg fill='none' stroke='%2393C5FD' stroke-opacity='.55' stroke-width='1.3'%3E%3Cellipse cx='0' cy='-17' rx='8' ry='14'/%3E%3Cellipse cx='0' cy='-17' rx='8' ry='14' transform='rotate(72)'/%3E%3Cellipse cx='0' cy='-17' rx='8' ry='14' transform='rotate(144)'/%3E%3Cellipse cx='0' cy='-17' rx='8' ry='14' transform='rotate(216)'/%3E%3Cellipse cx='0' cy='-17' rx='8' ry='14' transform='rotate(288)'/%3E%3C/g%3E%3Cg fill='%23FBBF24' fill-opacity='.8'%3E%3Ccircle cx='0' cy='-21' r='1.7'/%3E%3Ccircle cx='0' cy='-21' r='1.7' transform='rotate(72)'/%3E%3Ccircle cx='0' cy='-21' r='1.7' transform='rotate(144)'/%3E%3Ccircle cx='0' cy='-21' r='1.7' transform='rotate(216)'/%3E%3Ccircle cx='0' cy='-21' r='1.7' transform='rotate(288)'/%3E%3Ccircle r='4.5'/%3E%3C/g%3E%3Ccircle r='8.5' fill='none' stroke='%23FBBF24' stroke-opacity='.65' stroke-width='1' stroke-dasharray='1.5 3'/%3E%3C/g%3E%3Cg id='l' fill='none' stroke='%2393C5FD' stroke-opacity='.5' stroke-width='1.2' stroke-linecap='round'%3E%3Cpath d='M0,-20 C11,-9 11,9 0,20 C-11,9 -11,-9 0,-20Z'/%3E%3Cpath d='M0,-15 L0,15'/%3E%3Cpath d='M0,-7 L6,-12 M0,1 L7,-4 M0,9 L5,5 M0,-7 L-6,-12 M0,1 L-7,-4 M0,9 L-5,5'/%3E%3C/g%3E%3C/defs%3E%3Cuse xlink:href='%23f' transform='translate(60 60)'/%3E%3Cuse xlink:href='%23f' transform='translate(0 0) scale(.62)'/%3E%3Cuse xlink:href='%23f' transform='translate(120 0) scale(.62)'/%3E%3Cuse xlink:href='%23f' transform='translate(0 120) scale(.62)'/%3E%3Cuse xlink:href='%23f' transform='translate(120 120) scale(.62)'/%3E%3Cuse xlink:href='%23l' transform='translate(30 30) rotate(-45)'/%3E%3Cuse xlink:href='%23l' transform='translate(90 30) rotate(45)'/%3E%3Cuse xlink:href='%23l' transform='translate(30 90) rotate(-135)'/%3E%3Cuse xlink:href='%23l' transform='translate(90 90) rotate(135)'/%3E%3Cg fill='%2393C5FD' fill-opacity='.45'%3E%3Ccircle cx='60' cy='14' r='1.5'/%3E%3Ccircle cx='60' cy='106' r='1.5'/%3E%3Ccircle cx='14' cy='60' r='1.5'/%3E%3Ccircle cx='106' cy='60' r='1.5'/%3E%3Ccircle cx='52' cy='8' r='1'/%3E%3Ccircle cx='68' cy='8' r='1'/%3E%3Ccircle cx='52' cy='112' r='1'/%3E%3Ccircle cx='68' cy='112' r='1'/%3E%3Ccircle cx='8' cy='52' r='1'/%3E%3Ccircle cx='8' cy='68' r='1'/%3E%3Ccircle cx='112' cy='52' r='1'/%3E%3Ccircle cx='112' cy='68' r='1'/%3E%3C/g%3E%3C/svg%3E");
        background-size: auto, 120px 120px;
    }

    .cab-detail-banner::after {
        content: "";
        position: absolute;
        inset: auto 0 0;
        height: 5px;
        background: linear-gradient(90deg, #F59E0B, #FBBF24 45%, transparent);
    }

    .cab-detail-container {
        width: min(1200px, calc(100% - 48px));
        margin: 0 auto;
        position: relative;
        z-index: 1;
    }

    .cab-breadcrumb {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 8px;
        margin-bottom: 18px;
        font-size: 12px;
        color: rgba(255,255,255,.75);
    }

    .cab-breadcrumb a {
        color: #fcd34d;
        font-weight: 700;
        text-decoration: none;
    }

    .cab-detail-kat-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 6px 14px;
        margin-bottom: 14px;
        border-radius: 999px;
        background: #fbbf24;
        color: #0a2f6c;
        font-size: 11px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: .6px;
    }

    .cab-detail-banner h1 {
        max-width: 880px;
        margin: 0 0 18px;
        color: #fff;
        font-size: clamp(26px, 4vw, 40px);
        font-weight: 800;
        line-height: 1.2;
    }

    .cab-detail-meta {
        display: flex;
        flex-wrap: wrap;
        gap: 20px;
        font-size: 12px;
        color: rgba(255,255,255,.86);
    }

    .cab-detail-meta span {
        display: inline-flex;
        align-items: center;
        gap: 7px;
    }

    .cab-detail-meta i {
        color: #fbbf24;
    }

    .cab-detail-layout {
        display: grid;
        grid-template-columns: minmax(0, 1fr) 340px;
        gap: 32px;
        margin-top: 38px;
        align-items: start;
    }

    .cab-article-card {
        background: #fff;
        border: 1px solid #e2e8f0;
        border-radius: 18px;
        overflow: hidden;
        box-shadow: 0 10px 30px rgba(15,23,42,.05);
    }

    .cab-article-cover {
        width: 100%;
        max-height: 440px;
        object-fit: cover;
        display: block;
        background: #0a2f6c;
    }

    .cab-article-body {
        padding: 32px 34px;
    }

    .cab-article-summary {
        margin: 0 0 24px;
        padding: 18px 20px;
        border-left: 4px solid #fbbf24;
        border-radius: 0 12px 12px 0;
        background: #f8fbff;
        color: #0a2f6c;
        font-size: 14px;
        font-weight: 600;
        line-height: 1.75;
    }

    .cab-article-content {
        color: #334155;
        font-size: 14px;
        line-height: 1.9;
    }

    .cab-side-card {
        background: #fff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 24px;
        box-shadow: 0 8px 24px rgba(15,23,42,.04);
        margin-bottom: 22px;
    }

    .cab-side-card h3 {
        margin: 0 0 18px;
        padding-bottom: 12px;
        border-bottom: 2px solid #f1f5f9;
        color: #0a2f6c;
        font-size: 15px;
        font-weight: 800;
    }

    .cab-side-list {
        display: flex;
        flex-direction: column;
        gap: 14px;
        margin: 0;
        padding: 0;
        list-style: none;
    }

    .cab-side-list li {
        display: flex;
        align-items: flex-start;
        gap: 12px;
        font-size: 12px;
        color: #475569;
    }

    .cab-side-list i {
        width: 18px;
        margin-top: 2px;
        color: #d99a0b;
        text-align: center;
    }

    .cab-side-list strong {
        display: block;
        color: #0a2f6c;
        font-size: 11px;
        margin-bottom: 2px;
    }

    .cab-side-cta {
        background: linear-gradient(135deg, #0a2f6c, #0d47a1);
        color: #fff;
        border-radius: 16px;
        padding: 24px;
        border-bottom: 4px solid #fbbf24;
    }

    .cab-side-cta h3 {
        margin: 0 0 10px;
        color: #fcd34d;
        font-size: 16px;
        font-weight: 800;
    }

    .cab-side-cta p {
        margin: 0 0 18px;
        color: rgba(255,255,255,.84);
        font-size: 12px;
        line-height: 1.75;
    }

    .cab-side-cta a {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        width: 100%;
        padding: 12px 18px;
        border-radius: 10px;
        background: #fbbf24;
        color: #0a2f6c;
        font-size: 12px;
        font-weight: 800;
        text-decoration: none;
    }

    .cab-back-link {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        margin-top: 24px;
        color: #0d47a1;
        font-size: 12px;
        font-weight: 800;
        text-decoration: none;
    }

    .cab-related-section {
        margin-top: 56px;
    }

    .cab-related-section h2 {
        margin: 0 0 22px;
        color: #0a2f6c;
        font-size: 22px;
        font-weight: 800;
    }

    .cab-related-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 22px;
    }

    .cab-related-card {
        display: block;
        background: #fff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 18px 20px;
        text-decoration: none;
        transition: all .2s ease;
    }

    .cab-related-card:hover {
        border-color: #fbbf24;
        transform: translateY(-3px);
        box-shadow: 0 12px 26px rgba(10,47,108,.08);
    }

    .cab-related-card span {
        display: inline-block;
        margin-bottom: 8px;
        color: #d99a0b;
        font-size: 10px;
        font-weight: 800;
        text-transform: uppercase;
    }

    .cab-related-card h4 {
        margin: 0 0 8px;
        color: #0a2f6c;
        font-size: 15px;
        font-weight: 800;
        line-height: 1.45;
    }

    .cab-related-card p {
        margin: 0;
        color: #64748b;
        font-size: 12px;
        line-height: 1.6;
    }

    @media (max-width: 960px) {
        .cab-detail-layout {
            grid-template-columns: 1fr;
        }

        .cab-related-grid {
            grid-template-columns: 1fr;
        }
    }

    @media (max-width: 768px) {
        .cab-detail-container {
            width: calc(100% - 32px);
        }

        .cab-article-body {
            padding: 22px 20px;
        }
    }
</style>

<main class="cab-info-detail-page">
    <section class="cab-detail-banner">
        <div class="cab-detail-container">
            <div class="cab-breadcrumb">
                <a href="<?= base_url() ?>">Beranda</a>
                <span>/</span>
                <a href="<?= base_url('informasi') ?>">Informasi</a>
                <span>/</span>
                <span><?= html_escape($item['kategori']) ?></span>
            </div>

            <span class="cab-detail-kat-badge">
                <?= html_escape($item['kategori']) ?>
            </span>

            <h1><?= html_escape($item['judul']) ?></h1>

            <div class="cab-detail-meta">
                <?php if ($tglMulai !== '') : ?>
                    <span>
                        <i class="fa-regular fa-calendar"></i>
                        <?= html_escape($tglMulai) ?><?= $tglSelesai !== '' && $tglSelesai !== $tglMulai ? ' - ' . html_escape($tglSelesai) : '' ?>
                    </span>
                <?php endif; ?>
                <?php if (!empty($item['lokasi'])) : ?>
                    <span>
                        <i class="fa-solid fa-location-dot"></i>
                        <?= html_escape($item['lokasi']) ?>
                    </span>
                <?php endif; ?>
                <?php if ($tglTerbit !== '') : ?>
                    <span>
                        <i class="fa-regular fa-clock"></i>
                        Diterbitkan <?= html_escape($tglTerbit) ?>
                    </span>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <div class="cab-detail-container">
        <div class="cab-detail-layout">
            <div>
                <article class="cab-article-card">
                    <?php if (!empty($item['gambar'])) : ?>
                        <img src="<?= html_escape($cabInfoImage($item['gambar'])) ?>"
                             alt="<?= html_escape($item['judul']) ?>"
                             class="cab-article-cover">
                    <?php endif; ?>

                    <div class="cab-article-body">
                        <?php if (!empty($item['ringkasan'])) : ?>
                            <div class="cab-article-summary">
                                <?= nl2br(html_escape($item['ringkasan'])) ?>
                            </div>
                        <?php endif; ?>

                        <div class="cab-article-content">
                            <?= nl2br(html_escape((string) ($item['isi'] ?? ''))) ?>
                        </div>
                    </div>
                </article>

                <a href="<?= base_url('informasi') ?>" class="cab-back-link">
                    <i class="fa-solid fa-arrow-left"></i>
                    Kembali ke Daftar Informasi
                </a>
            </div>

            <aside>
                <div class="cab-side-card">
                    <h3>Rincian Informasi</h3>
                    <ul class="cab-side-list">
                        <li>
                            <i class="fa-solid fa-tag"></i>
                            <div>
                                <strong>Kategori</strong>
                                <?= html_escape($item['kategori']) ?>
                            </div>
                        </li>
                        <?php if (!empty($item['lokasi'])) : ?>
                            <li>
                                <i class="fa-solid fa-location-dot"></i>
                                <div>
                                    <strong>Lokasi</strong>
                                    <?= html_escape($item['lokasi']) ?>
                                </div>
                            </li>
                        <?php endif; ?>
                        <?php if ($tglMulai !== '') : ?>
                            <li>
                                <i class="fa-regular fa-calendar-check"></i>
                                <div>
                                    <strong>Tanggal Mulai</strong>
                                    <?= html_escape($tglMulai) ?>
                                </div>
                            </li>
                        <?php endif; ?>
                        <?php if ($tglSelesai !== '') : ?>
                            <li>
                                <i class="fa-regular fa-calendar-xmark"></i>
                                <div>
                                    <strong>Tanggal Selesai</strong>
                                    <?= html_escape($tglSelesai) ?>
                                </div>
                            </li>
                        <?php endif; ?>
                    </ul>
                </div>

                <div class="cab-side-cta">
                    <h3>Butuh Penjelasan Lebih Lanjut?</h3>
                    <p>
                        Hubungi tim PT Citra Abadi Bermartabat melalui halaman kontak resmi untuk pertanyaan
                        terkait informasi, event, atau lamaran kerja.
                    </p>
                    <a href="<?= base_url('kontak-kami') ?>">
                        Hubungi Kami
                        <i class="fa-solid fa-arrow-right"></i>
                    </a>
                </div>
            </aside>
        </div>

        <?php if (!empty($lainnya)) : ?>
            <section class="cab-related-section">
                <h2>Informasi Lainnya</h2>
                <div class="cab-related-grid">
                    <?php foreach ($lainnya as $rel) :
                        $relSlug = !empty($rel['slug']) ? $rel['slug'] : $rel['id_informasi'];
                    ?>
                        <a href="<?= base_url('informasi/' . rawurlencode($relSlug)) ?>" class="cab-related-card">
                            <span><?= html_escape($rel['kategori']) ?></span>
                            <h4><?= html_escape($rel['judul']) ?></h4>
                            <p><?= html_escape(character_limiter(strip_tags((string) ($rel['ringkasan'] ?? '')), 100)) ?></p>
                        </a>
                    <?php endforeach; ?>
                </div>
            </section>
        <?php endif; ?>
    </div>
</main>
