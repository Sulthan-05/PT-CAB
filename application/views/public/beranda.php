
<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/* =========================
   HELPER DATA
========================= */

$cabGetHome = function ($data, $key, $default = '') {
    if (is_array($data)) {
        return isset($data[$key]) ? $data[$key] : $default;
    }

    if (is_object($data)) {
        return isset($data->$key) ? $data->$key : $default;
    }

    return $default;
};

$cabImageUrl = function ($path, $fallback = 'assets/images/pabrik-cab.webp') {
    $path = trim((string) $path);

    if ($path === '') {
        $path = $fallback;
    }

    if (preg_match('/^https?:\/\//i', $path)) {
        return $path;
    }

    return base_url(ltrim($path, '/'));
};

/* =========================
   DATA BERANDA
========================= */

$cabBannerTitle = $cabGetHome(
    $beranda ?? null,
    'judul_banner',
    'Pusat Industri Penggilingan Padi & Distribusi Beras Berkualitas Terpadu'
);

$cabBannerDescription = $cabGetHome(
    $beranda ?? null,
    'deskripsi_banner',
    'PT Citra Abadi Bermartabat berkomitmen menghadirkan produk beras berkualitas melalui proses pengolahan dan distribusi yang terpercaya.'
);

$cabBannerImage = $cabGetHome(
    $beranda ?? null,
    'gambar_banner',
    'assets/images/pabrik-cab.webp'
);

/* =========================
   DATA HEADER
========================= */

$cabCompanyName = $cabGetHome(
    $header ?? null,
    'nama_perusahaan',
    'PT Citra Abadi Bermartabat'
);

$cabBannerButton = $cabGetHome(
    $header ?? null,
    'cta_text',
    'Belanja Produk Beras'
);

$cabBannerButtonUrl = $cabGetHome(
    $header ?? null,
    'cta_url',
    ''
);

/* =========================
   GAMBAR BANNER
========================= */

$cabBannerSlides = [];

if (!empty($banner_slides) && is_array($banner_slides)) {
    foreach ($banner_slides as $slide) {
        if (!empty($slide['gambar'])) {
            $cabBannerSlides[] = [
                'url' => base_url('assets/uploads/banner/' . ltrim((string) $slide['gambar'], '/')),
                'judul' => trim((string) ($slide['judul'] ?? ''))
            ];
        }
    }
}

if (empty($cabBannerSlides) && !empty($cabBannerImage)) {
    $cabBannerSlides[] = [
        'url' => $cabImageUrl($cabBannerImage),
        'judul' => ''
    ];
}

if (empty($cabBannerSlides)) {
    foreach (['gambar_banner_2', 'gambar_banner_3'] as $field) {
        $extraImage = $cabGetHome(
            $beranda ?? null,
            $field,
            ''
        );

        if (!empty($extraImage)) {
            $cabBannerSlides[] = [
                'url' => $cabImageUrl($extraImage),
                'judul' => ''
            ];
        }
    }
}

if (empty($cabBannerSlides)) {
    $cabBannerSlides[] = [
        'url' => base_url('assets/images/pabrik-cab.webp'),
        'judul' => ''
    ];
}

/* =========================
   DATA PROFIL PERUSAHAAN
========================= */

$cabProfileDescription = $cabGetHome(
    $profil ?? null,
    'deskripsi',
    ''
);

$cabProfileDescription = trim(
    str_replace(["\r\n", "\r"], "\n", (string) $cabProfileDescription)
);

$cabProfileDescription = preg_replace(
    "/\n{2,}/",
    "\n",
    $cabProfileDescription
);

$cabProfileName = $cabGetHome(
    $profil ?? null,
    'nama_perusahaan',
    'PT Citra Abadi Bermartabat'
);

/* =========================
   DATA STATISTIK BERANDA
========================= */

$cabStat1Value = $cabGetHome(
    $beranda ?? null,
    'statistik_1_nilai',
    ''
);

$cabStat1Label = $cabGetHome(
    $beranda ?? null,
    'statistik_1_label',
    ''
);

$cabStat2Value = $cabGetHome(
    $beranda ?? null,
    'statistik_2_nilai',
    ''
);

$cabStat2Label = $cabGetHome(
    $beranda ?? null,
    'statistik_2_label',
    ''
);

/* =========================
   URL TOMBOL CTA
========================= */

$cabBannerButtonUrl = trim((string) $cabBannerButtonUrl);

if ($cabBannerButtonUrl === '') {
    $cabBannerButtonUrl = '#produk';
}

if (
    !preg_match('/^https?:\/\//i', $cabBannerButtonUrl) &&
    strpos($cabBannerButtonUrl, '#') !== 0
) {
    $cabBannerButtonUrl = base_url(
        ltrim($cabBannerButtonUrl, '/')
    );
}
?>

<style>
    .cab-home {
        overflow: hidden;
        background: transparent;
    }

    .cab-home * {
        box-sizing: border-box;
    }

    .cab-section-container {
        width: min(1200px, calc(100% - 48px));
        margin: 0 auto;
    }

    /* =========================
       HERO IMAGE
    ========================= */

    .cab-hero-image-section {
        padding: 0;
        background: #fff;
    }

    .cab-hero-image-frame {
        width: 100%;
        height: clamp(280px, 43vw, 510px);
        overflow: hidden;
        position: relative;
        background: #0a2f6c;
    }

    .cab-hero-image-frame .carousel,
    .cab-hero-image-frame .carousel-inner,
    .cab-hero-image-frame .carousel-item {
        width: 100%;
        height: 100%;
    }

    .cab-hero-image-frame img {
        display: block;
        width: 100%;
        height: 100%;
        object-fit: cover;
        object-position: center;
    }

    .cab-hero-image-frame .carousel-control-prev,
    .cab-hero-image-frame .carousel-control-next {
        width: 8%;
    }

    .cab-hero-image-frame .carousel-control-prev-icon,
    .cab-hero-image-frame .carousel-control-next-icon {
        width: 35px;
        height: 35px;
        padding: 8px;
        border-radius: 50%;
        background-color: rgba(10,47,108,.72);
        background-size: 48%;
    }

    .cab-hero-image-frame .carousel-indicators {
        margin-bottom: 18px;
    }

    .cab-hero-image-frame .carousel-indicators button {
        width: 22px;
        height: 4px;
        border: 0;
        border-radius: 5px;
    }

    .cab-slide-caption-overlay {
        position: absolute;
        inset: 0;
        display: flex;
        align-items: flex-end;
        padding: 36px 0 42px;
        background: linear-gradient(0deg, rgba(6, 26, 66, .80) 0%, rgba(6, 26, 66, .32) 48%, transparent 100%);
        pointer-events: none;
    }

    .cab-slide-caption-inner {
        width: min(1200px, calc(100% - 48px));
        margin: 0 auto;
    }

    .cab-slide-eyebrow {
        display: inline-block;
        margin-bottom: 8px;
        color: #fcd34d;
        font-size: 11px;
        font-weight: 800;
        letter-spacing: 2px;
        text-transform: uppercase;
    }

    .cab-slide-heading {
        max-width: 780px;
        margin: 0;
        color: #fff;
        font-size: clamp(22px, 3.6vw, 40px);
        font-weight: 800;
        line-height: 1.18;
        text-shadow: 0 2px 14px rgba(0, 0, 0, .35);
    }

    /* =========================
       HERO TEXT + MOTIF BATIK KAWUNG
    ========================= */

    .cab-hero-content {
        position: relative;
        overflow: hidden;
        padding: 75px 0 72px;
        color: #fff;
        background-color: #0A2F6C;

        background-image:
            linear-gradient(
                110deg,
                rgba(10,47,108,.74),
                rgba(13,71,161,.68)
            ),
            url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' xmlns:xlink='http://www.w3.org/1999/xlink' width='120' height='120' viewBox='0 0 120 120'%3E%3Cdefs%3E%3Cg id='f'%3E%3Cg fill='none' stroke='%2393C5FD' stroke-opacity='.55' stroke-width='1.3'%3E%3Cellipse cx='0' cy='-17' rx='8' ry='14'/%3E%3Cellipse cx='0' cy='-17' rx='8' ry='14' transform='rotate(72)'/%3E%3Cellipse cx='0' cy='-17' rx='8' ry='14' transform='rotate(144)'/%3E%3Cellipse cx='0' cy='-17' rx='8' ry='14' transform='rotate(216)'/%3E%3Cellipse cx='0' cy='-17' rx='8' ry='14' transform='rotate(288)'/%3E%3C/g%3E%3Cg fill='%23FBBF24' fill-opacity='.8'%3E%3Ccircle cx='0' cy='-21' r='1.7'/%3E%3Ccircle cx='0' cy='-21' r='1.7' transform='rotate(72)'/%3E%3Ccircle cx='0' cy='-21' r='1.7' transform='rotate(144)'/%3E%3Ccircle cx='0' cy='-21' r='1.7' transform='rotate(216)'/%3E%3Ccircle cx='0' cy='-21' r='1.7' transform='rotate(288)'/%3E%3Ccircle r='4.5'/%3E%3C/g%3E%3Ccircle r='8.5' fill='none' stroke='%23FBBF24' stroke-opacity='.65' stroke-width='1' stroke-dasharray='1.5 3'/%3E%3C/g%3E%3Cg id='l' fill='none' stroke='%2393C5FD' stroke-opacity='.5' stroke-width='1.2' stroke-linecap='round'%3E%3Cpath d='M0,-20 C11,-9 11,9 0,20 C-11,9 -11,-9 0,-20Z'/%3E%3Cpath d='M0,-15 L0,15'/%3E%3Cpath d='M0,-7 L6,-12 M0,1 L7,-4 M0,9 L5,5 M0,-7 L-6,-12 M0,1 L-7,-4 M0,9 L-5,5'/%3E%3C/g%3E%3C/defs%3E%3Cuse xlink:href='%23f' transform='translate(60 60)'/%3E%3Cuse xlink:href='%23f' transform='translate(0 0) scale(.62)'/%3E%3Cuse xlink:href='%23f' transform='translate(120 0) scale(.62)'/%3E%3Cuse xlink:href='%23f' transform='translate(0 120) scale(.62)'/%3E%3Cuse xlink:href='%23f' transform='translate(120 120) scale(.62)'/%3E%3Cuse xlink:href='%23l' transform='translate(30 30) rotate(-45)'/%3E%3Cuse xlink:href='%23l' transform='translate(90 30) rotate(45)'/%3E%3Cuse xlink:href='%23l' transform='translate(30 90) rotate(-135)'/%3E%3Cuse xlink:href='%23l' transform='translate(90 90) rotate(135)'/%3E%3Cg fill='%2393C5FD' fill-opacity='.45'%3E%3Ccircle cx='60' cy='14' r='1.5'/%3E%3Ccircle cx='60' cy='106' r='1.5'/%3E%3Ccircle cx='14' cy='60' r='1.5'/%3E%3Ccircle cx='106' cy='60' r='1.5'/%3E%3Ccircle cx='52' cy='8' r='1'/%3E%3Ccircle cx='68' cy='8' r='1'/%3E%3Ccircle cx='52' cy='112' r='1'/%3E%3Ccircle cx='68' cy='112' r='1'/%3E%3Ccircle cx='8' cy='52' r='1'/%3E%3Ccircle cx='8' cy='68' r='1'/%3E%3Ccircle cx='112' cy='52' r='1'/%3E%3Ccircle cx='112' cy='68' r='1'/%3E%3C/g%3E%3C/svg%3E");

        background-size: auto, 120px 120px;
        background-repeat: repeat;
        isolation: isolate;
    }

    .cab-hero-content::after {
        content: "";
        position: absolute;
        inset: auto 0 0;
        height: 5px;
        background: linear-gradient(90deg, #F59E0B, #FBBF24 45%, transparent);
    }

    .cab-hero-inner {
        display: grid;
        grid-template-columns: 1fr;
        gap: 35px;
        position: relative;
        z-index: 1;
    }

    .cab-hero-tag {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        margin-bottom: 20px;
        padding: 8px 14px;
        border: 1px solid rgba(251,191,36,.5);
        border-radius: 30px;
        color: #fcd34d;
        background: rgba(255,255,255,.07);
        font-size: 10px;
        font-weight: 800;
        letter-spacing: 1.2px;
        text-transform: uppercase;
    }

    .cab-hero-title {
        max-width: 850px;
        margin: 0 0 20px;
        color: #fff;
        font-size: clamp(30px, 4.5vw, 52px);
        font-weight: 800;
        line-height: 1.17;
        letter-spacing: -1.5px;
    }

    .cab-hero-description {
        max-width: 760px;
        margin: 0;
        color: rgba(255,255,255,.82);
        font-size: 14px;
        line-height: 1.9;
    }

    .cab-hero-actions {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 13px;
        margin-top: 29px;
    }

    .cab-hero-button {
        min-height: 47px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
        padding: 0 22px;
        border-radius: 8px;
        background: #fbbf24;
        color: #0a2f6c;
        font-size: 12px;
        font-weight: 800;
        text-decoration: none;
        transition: all .25s ease;
    }

    .cab-hero-button:hover {
        background: #fcd34d;
        color: #0a2f6c;
        transform: translateY(-2px);
    }

    /* =========================
       STATISTIK
    ========================= */

    .cab-hero-stats {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 15px;
        margin-top: 46px;
    }

    .cab-stat-card {
        min-height: 100px;
        padding: 19px 20px;
        border: 1px solid rgba(255,255,255,.25);
        border-radius: 12px;
        background: rgba(255,255,255,.10);
        backdrop-filter: blur(5px);
    }

    .cab-stat-card strong {
        display: block;
        margin-bottom: 7px;
        color: #fcd34d;
        font-size: 25px;
        font-weight: 800;
        line-height: 1.1;
    }

    .cab-stat-card span {
        color: rgba(255,255,255,.83);
        font-size: 10px;
        font-weight: 600;
        line-height: 1.5;
    }

    /* =========================
       TENTANG KAMI
    ========================= */

    .cab-about-section {
        padding: 82px 0 88px;
        background: transparent;
    }

    .cab-section-heading {
        margin-bottom: 30px;
        text-align: center;
    }

    .cab-section-eyebrow {
        display: inline-block;
        margin-bottom: 12px;
        color: #d99a0b;
        font-size: 10px;
        font-weight: 800;
        letter-spacing: 1.5px;
        text-transform: uppercase;
    }

    .cab-section-title {
        margin: 0;
        color: #0a2f6c;
        font-size: clamp(25px, 3vw, 34px);
        font-weight: 800;
        letter-spacing: -.8px;
    }

    .cab-section-line {
        width: 55px;
        height: 4px;
        margin: 17px auto 0;
        border-radius: 5px;
        background: #fbbf24;
    }

    .cab-about-card {
        max-width: 1000px;
        margin: auto;
        padding: 30px 48px;
        border: 1px solid #f4d994;
        border-radius: 18px;
        background: #fff;
        box-shadow: 0 12px 35px rgba(10,47,108,.06);
        text-align: center;
    }

    .cab-about-name {
        margin: 0 0 14px;
        color: #0a2f6c;
        font-size: 19px;
        font-weight: 800;
    }

    .cab-about-description {
        max-width: 850px;
        margin: 0 auto;
        color: #64748b;
        font-size: 13px;
        line-height: 1.8;
        white-space: pre-line;
    }

    .cab-about-link {
        display: inline-flex;
        align-items: center;
        gap: 9px;
        margin-top: 22px;
        padding: 12px 20px;
        border: 1px solid #0d47a1;
        border-radius: 8px;
        color: #0d47a1;
        font-size: 11px;
        font-weight: 800;
        text-decoration: none;
        transition: all .2s ease;
    }

    .cab-about-link:hover {
        color: #fff;
        background: #0d47a1;
    }

    /* =========================
       RESPONSIVE
    ========================= */

    @media (max-width: 768px) {
        .cab-section-container {
            width: calc(100% - 32px);
        }

        .cab-hero-image-frame {
            height: 330px;
        }

        .cab-hero-content {
            padding: 55px 0;
        }

        .cab-hero-title {
            font-size: 34px;
            letter-spacing: -.8px;
        }

        .cab-hero-description {
            font-size: 12px;
        }

        .cab-hero-stats {
            gap: 9px;
            margin-top: 32px;
        }

        .cab-stat-card {
            min-height: 88px;
            padding: 14px 12px;
        }

        .cab-stat-card strong {
            font-size: 20px;
        }

        .cab-stat-card span {
            font-size: 9px;
        }

        .cab-about-section {
            padding: 60px 0;
        }

        .cab-about-card {
            padding: 26px 22px;
        }
    }

    @media (max-width: 480px) {
        .cab-hero-image-frame {
            height: 250px;
        }

        .cab-hero-title {
            font-size: 28px;
        }

        .cab-hero-stats {
            grid-template-columns: 1fr;
        }

        .cab-stat-card {
            min-height: auto;
            display: flex;
            align-items: center;
            gap: 14px;
        }

        .cab-stat-card strong {
            min-width: 65px;
            margin: 0;
        }

        .cab-hero-actions {
            align-items: stretch;
            flex-direction: column;
        }

        .cab-hero-button {
            width: 100%;
        }

        .cab-about-card {
            padding: 24px 18px;
        }
    }
</style>

<main class="cab-home">

    <!-- =========================
         BANNER IMAGE
    ========================== -->

    <section class="cab-hero-image-section">
        <div class="cab-hero-image-frame">

            <?php if (count($cabBannerSlides) > 1) : ?>

                <div id="cabBannerCarousel"
                     class="carousel slide"
                     data-bs-ride="carousel"
                     data-bs-interval="2500">

                    <div class="carousel-indicators">
                        <?php foreach ($cabBannerSlides as $index => $slideItem) : ?>
                            <button type="button"
                                    data-bs-target="#cabBannerCarousel"
                                    data-bs-slide-to="<?= $index ?>"
                                    class="<?= $index === 0 ? 'active' : '' ?>"
                                    aria-label="Slide <?= $index + 1 ?>">
                            </button>
                        <?php endforeach; ?>
                    </div>

                    <div class="carousel-inner">
                        <?php foreach ($cabBannerSlides as $index => $slideItem) : ?>
                            <div class="carousel-item <?= $index === 0 ? 'active' : '' ?>" style="position:relative;">
                                <img src="<?= html_escape($slideItem['url']) ?>"
                                     alt="<?= !empty($slideItem['judul']) ? html_escape($slideItem['judul']) : 'Banner PT Citra Abadi Bermartabat' ?>"
                                     loading="<?= $index === 0 ? 'eager' : 'lazy' ?>">
                                <?php if (!empty($slideItem['judul'])) : ?>
                                    <div class="cab-slide-caption-overlay">
                                        <div class="cab-slide-caption-inner">
                                            <span class="cab-slide-eyebrow"><?= html_escape($cabCompanyName) ?></span>
                                            <h2 class="cab-slide-heading"><?= html_escape($slideItem['judul']) ?></h2>
                                        </div>
                                    </div>
                                <?php endif; ?>
                            </div>
                        <?php endforeach; ?>
                    </div>

                    <button class="carousel-control-prev"
                            type="button"
                            data-bs-target="#cabBannerCarousel"
                            data-bs-slide="prev">
                        <span class="carousel-control-prev-icon"
                              aria-hidden="true"></span>
                        <span class="visually-hidden">Sebelumnya</span>
                    </button>

                    <button class="carousel-control-next"
                            type="button"
                            data-bs-target="#cabBannerCarousel"
                            data-bs-slide="next">
                        <span class="carousel-control-next-icon"
                              aria-hidden="true"></span>
                        <span class="visually-hidden">Selanjutnya</span>
                    </button>

                </div>

            <?php else : ?>

                <img src="<?= html_escape($cabBannerSlides[0]['url']) ?>"
                     alt="<?= !empty($cabBannerSlides[0]['judul']) ? html_escape($cabBannerSlides[0]['judul']) : 'PT Citra Abadi Bermartabat' ?>"
                     loading="eager">
                <?php if (!empty($cabBannerSlides[0]['judul'])) : ?>
                    <div class="cab-slide-caption-overlay">
                        <div class="cab-slide-caption-inner">
                            <span class="cab-slide-eyebrow"><?= html_escape($cabCompanyName) ?></span>
                            <h2 class="cab-slide-heading"><?= html_escape($cabBannerSlides[0]['judul']) ?></h2>
                        </div>
                    </div>
                <?php endif; ?>

            <?php endif; ?>

        </div>
    </section>

    <!-- =========================
         HERO TEXT
    ========================== -->

    <section class="cab-hero-content">
        <div class="cab-section-container">
            <div class="cab-hero-inner cab-hero-animate">

                <div>
                    <span class="cab-hero-tag">
                        <i class="fa-solid fa-wheat-awn"></i>
                        Mitra Beras Berkualitas
                    </span>

                    <h1 class="cab-hero-title">
                        <?= html_escape($cabBannerTitle) ?>
                    </h1>

                    <p class="cab-hero-description">
                        <?= nl2br(html_escape($cabBannerDescription)) ?>
                    </p>

                    <!-- TOMBOL CTA DARI ADMIN HEADER -->

                    <div class="cab-hero-actions">
                        <a href="<?= html_escape($cabBannerButtonUrl) ?>"
                           class="cab-hero-button">
                            <?= html_escape($cabBannerButton) ?>
                            <i class="fa-solid fa-arrow-right"></i>
                        </a>
                    </div>
                </div>

                <!-- STATISTIK DARI ADMIN BERANDA -->

                <div class="cab-hero-stats">

                    <div class="cab-stat-card" data-reveal data-delay="60">
                        <strong>
                            <?= html_escape(
                                $cabStat1Value !== ''
                                    ? $cabStat1Value
                                    : '150+ Ton'
                            ) ?>
                        </strong>

                        <span>
                            <?= html_escape(
                                $cabStat1Label !== ''
                                    ? $cabStat1Label
                                    : 'Kapasitas Produksi'
                            ) ?>
                        </span>
                    </div>

                    <div class="cab-stat-card" data-reveal data-delay="140">
                        <strong>
                            <?= html_escape(
                                $cabStat2Value !== ''
                                    ? $cabStat2Value
                                    : '100%'
                            ) ?>
                        </strong>

                        <span>
                            <?= html_escape(
                                $cabStat2Label !== ''
                                    ? $cabStat2Label
                                    : 'Halal'
                            ) ?>
                        </span>
                    </div>

                </div>

            </div>
        </div>
    </section>


    <!-- =========================
         TENTANG KAMI
    ========================== -->

    <section class="cab-about-section">
        <div class="cab-section-container">

            <div class="cab-section-heading" data-reveal>
                <span class="cab-section-eyebrow">
                    Mengenal Perusahaan
                </span>

                <h2 class="cab-section-title">
                    Tentang Kami
                </h2>

                <div class="cab-section-line"></div>
            </div>

            <div class="cab-about-card" data-reveal data-delay="100">

                <h3 class="cab-about-name">
                    <?= html_escape($cabProfileName) ?>
                </h3>

                <p class="cab-about-description">
                    <?php if (!empty($cabProfileDescription)) : ?>
                        <?= nl2br(html_escape($cabProfileDescription)) ?>
                    <?php else : ?>
                        <?= html_escape($cabProfileName) ?>
                        berkomitmen menghadirkan produk beras berkualitas
                        melalui proses pengolahan dan distribusi yang terpercaya.
                    <?php endif; ?>
                </p>

                <a href="<?= base_url('tentang') ?>"
                   class="cab-about-link">
                    Selengkapnya Tentang Kami
                    <i class="fa-solid fa-arrow-right"></i>
                </a>

            </div>

        </div>
    </section>

</main>
