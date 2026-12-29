
<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/*
|--------------------------------------------------------------------------
| HELPER DATA PROFIL
|--------------------------------------------------------------------------
*/

$cabGetTentang = function ($data, $key, $default = '') {
    if (is_array($data)) {
        return isset($data[$key]) ? $data[$key] : $default;
    }

    if (is_object($data)) {
        return isset($data->$key) ? $data->$key : $default;
    }

    return $default;
};

$cabProfil = $profil ?? [];

$cabNama = $cabGetTentang(
    $cabProfil,
    'nama_perusahaan',
    'PT Citra Abadi Bermartabat'
);

$cabNamaSingkat = $cabGetTentang(
    $cabProfil,
    'nama_singkat',
    'PT CAB'
);

$cabSlogan = $cabGetTentang(
    $cabProfil,
    'slogan',
    'Produsen dan Distributor Beras'
);

$cabDeskripsi = $cabGetTentang(
    $cabProfil,
    'deskripsi',
    ''
);

$cabSejarah = $cabGetTentang(
    $cabProfil,
    'sejarah',
    ''
);

$cabVisi = $cabGetTentang(
    $cabProfil,
    'visi',
    ''
);

$cabMisi = $cabGetTentang(
    $cabProfil,
    'misi',
    ''
);

$cabAlamat = $cabGetTentang(
    $cabProfil,
    'alamat',
    ''
);

$cabTelepon = $cabGetTentang(
    $cabProfil,
    'nomor_telepon',
    ''
);

$cabEmail = $cabGetTentang(
    $cabProfil,
    'email',
    ''
);

$cabLogo = $cabGetTentang(
    $cabProfil,
    'logo',
    'assets/images/logo-cab.webp'
);

/*
|--------------------------------------------------------------------------
| GAMBAR PERUSAHAAN
|--------------------------------------------------------------------------
*/

$cabLogoUrl = $cabLogo;

if (
    !empty($cabLogoUrl) &&
    !preg_match('/^https?:\/\//i', $cabLogoUrl)
) {
    $cabLogoUrl = base_url(ltrim($cabLogoUrl, '/'));
}

$cabFotoPabrik = base_url('assets/images/pabrik-cab.webp');

/*
|--------------------------------------------------------------------------
| FORMAT VISI DAN MISI
|--------------------------------------------------------------------------
*/

$cabVisiItems = preg_split(
    '/\r\n|\r|\n/',
    trim(strip_tags($cabVisi))
);

$cabMisiItems = preg_split(
    '/\r\n|\r|\n/',
    trim(strip_tags($cabMisi))
);

$cabVisiItems = array_filter(array_map('trim', $cabVisiItems));
$cabMisiItems = array_filter(array_map('trim', $cabMisiItems));
?>

<style>
    /* =========================================
       HALAMAN TENTANG KAMI
    ========================================= */

    .cab-about {
        position: relative;
        overflow: hidden;
        background: transparent;
        color: #17345f;
    }

    .cab-about-container {
        width: min(1200px, calc(100% - 48px));
        margin: 0 auto;
    }

    /* HERO */

    .cab-about-hero {
        position: relative;
        min-height: 290px;
        display: flex;
        align-items: center;
        overflow: hidden;
        background-color: #0A2F6C;
        background-image:
            linear-gradient(
                100deg,
                rgba(5, 35, 81, .94),
                rgba(10, 47, 108, .85),
                rgba(10, 47, 108, .68)
            ),
            url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' xmlns:xlink='http://www.w3.org/1999/xlink' width='120' height='120' viewBox='0 0 120 120'%3E%3Cdefs%3E%3Cg id='f'%3E%3Cg fill='none' stroke='%2393C5FD' stroke-opacity='.55' stroke-width='1.3'%3E%3Cellipse cx='0' cy='-17' rx='8' ry='14'/%3E%3Cellipse cx='0' cy='-17' rx='8' ry='14' transform='rotate(72)'/%3E%3Cellipse cx='0' cy='-17' rx='8' ry='14' transform='rotate(144)'/%3E%3Cellipse cx='0' cy='-17' rx='8' ry='14' transform='rotate(216)'/%3E%3Cellipse cx='0' cy='-17' rx='8' ry='14' transform='rotate(288)'/%3E%3C/g%3E%3Cg fill='%23FBBF24' fill-opacity='.8'%3E%3Ccircle cx='0' cy='-21' r='1.7'/%3E%3Ccircle cx='0' cy='-21' r='1.7' transform='rotate(72)'/%3E%3Ccircle cx='0' cy='-21' r='1.7' transform='rotate(144)'/%3E%3Ccircle cx='0' cy='-21' r='1.7' transform='rotate(216)'/%3E%3Ccircle cx='0' cy='-21' r='1.7' transform='rotate(288)'/%3E%3Ccircle r='4.5'/%3E%3C/g%3E%3Ccircle r='8.5' fill='none' stroke='%23FBBF24' stroke-opacity='.65' stroke-width='1' stroke-dasharray='1.5 3'/%3E%3C/g%3E%3Cg id='l' fill='none' stroke='%2393C5FD' stroke-opacity='.5' stroke-width='1.2' stroke-linecap='round'%3E%3Cpath d='M0,-20 C11,-9 11,9 0,20 C-11,9 -11,-9 0,-20Z'/%3E%3Cpath d='M0,-15 L0,15'/%3E%3Cpath d='M0,-7 L6,-12 M0,1 L7,-4 M0,9 L5,5 M0,-7 L-6,-12 M0,1 L-7,-4 M0,9 L-5,5'/%3E%3C/g%3E%3C/defs%3E%3Cuse xlink:href='%23f' transform='translate(60 60)'/%3E%3Cuse xlink:href='%23f' transform='translate(0 0) scale(.62)'/%3E%3Cuse xlink:href='%23f' transform='translate(120 0) scale(.62)'/%3E%3Cuse xlink:href='%23f' transform='translate(0 120) scale(.62)'/%3E%3Cuse xlink:href='%23f' transform='translate(120 120) scale(.62)'/%3E%3Cuse xlink:href='%23l' transform='translate(30 30) rotate(-45)'/%3E%3Cuse xlink:href='%23l' transform='translate(90 30) rotate(45)'/%3E%3Cuse xlink:href='%23l' transform='translate(30 90) rotate(-135)'/%3E%3Cuse xlink:href='%23l' transform='translate(90 90) rotate(135)'/%3E%3Cg fill='%2393C5FD' fill-opacity='.45'%3E%3Ccircle cx='60' cy='14' r='1.5'/%3E%3Ccircle cx='60' cy='106' r='1.5'/%3E%3Ccircle cx='14' cy='60' r='1.5'/%3E%3Ccircle cx='106' cy='60' r='1.5'/%3E%3Ccircle cx='52' cy='8' r='1'/%3E%3Ccircle cx='68' cy='8' r='1'/%3E%3Ccircle cx='52' cy='112' r='1'/%3E%3Ccircle cx='68' cy='112' r='1'/%3E%3Ccircle cx='8' cy='52' r='1'/%3E%3Ccircle cx='8' cy='68' r='1'/%3E%3Ccircle cx='112' cy='52' r='1'/%3E%3Ccircle cx='112' cy='68' r='1'/%3E%3C/g%3E%3C/svg%3E"),
            url("<?= html_escape($cabFotoPabrik) ?>");
        background-size: auto, 120px 120px, cover;
        background-position: center, 0 0, center 48%;
        background-repeat: no-repeat, repeat, no-repeat;
    }

    .cab-about-hero::after {
        content: "";
        position: absolute;
        width: 380px;
        height: 380px;
        right: -100px;
        bottom: -230px;
        border: 1px solid rgba(255,255,255,.15);
        border-radius: 50%;
        box-shadow:
            0 0 0 35px rgba(255,255,255,.035),
            0 0 0 70px rgba(255,255,255,.025);
    }

    .cab-about-hero-content {
        position: relative;
        z-index: 2;
        width: min(1200px, calc(100% - 48px));
        margin: 0 auto;
        padding: 65px 0;
    }

    .cab-about-eyebrow {
        display: inline-flex;
        align-items: center;
        gap: 9px;
        margin-bottom: 17px;
        color: #fbbf24;
        font-size: 11px;
        font-weight: 800;
        letter-spacing: 2px;
        text-transform: uppercase;
    }

    .cab-about-eyebrow::before {
        content: "";
        width: 30px;
        height: 2px;
        background: #fbbf24;
    }

    .cab-about-hero h1 {
        max-width: 650px;
        margin: 0 0 15px;
        color: #fff;
        font-size: clamp(32px, 5vw, 48px);
        font-weight: 800;
        line-height: 1.2;
    }

    .cab-about-hero p {
        max-width: 570px;
        margin: 0;
        color: rgba(255,255,255,.82);
        font-size: 14px;
        line-height: 1.9;
    }

    .cab-about-breadcrumb {
        display: flex;
        align-items: center;
        gap: 9px;
        margin-top: 25px;
        color: rgba(255,255,255,.7);
        font-size: 11px;
    }

    .cab-about-breadcrumb a {
        color: #fcd34d;
        text-decoration: none;
    }

    /* INTRO */

    .cab-about-intro {
        padding: 85px 0 75px;
        background: #fff;
    }

    .cab-about-intro-grid {
        display: grid;
        grid-template-columns: 1.05fr .95fr;
        align-items: center;
        gap: 65px;
    }

    .cab-about-image-wrap {
        position: relative;
        padding: 0 0 22px 22px;
    }

    .cab-about-image-wrap::before {
        content: "";
        position: absolute;
        left: 0;
        bottom: 0;
        width: 75%;
        height: 75%;
        border-radius: 14px;
        background: #fbbf24;
    }

    .cab-about-image {
        position: relative;
        z-index: 1;
        width: 100%;
        height: 390px;
        display: block;
        object-fit: cover;
        border-radius: 13px;
        box-shadow: 0 15px 35px rgba(15, 40, 75, .14);
    }

    .cab-about-image-caption {
        position: absolute;
        z-index: 2;
        right: -15px;
        bottom: 42px;
        display: flex;
        align-items: center;
        gap: 12px;
        max-width: 240px;
        padding: 15px 19px;
        border-radius: 10px;
        color: #fff;
        background: #0a2f6c;
        box-shadow: 0 10px 25px rgba(10,47,108,.2);
    }

    .cab-about-image-caption img {
        width: 42px;
        height: 42px;
        object-fit: contain;
        padding: 4px;
        border-radius: 7px;
        background: #fff;
    }

    .cab-about-image-caption strong {
        display: block;
        font-size: 12px;
        font-weight: 800;
    }

    .cab-about-image-caption small {
        display: block;
        margin-top: 4px;
        color: #fcd34d;
        font-size: 9px;
    }

    .cab-section-label {
        display: inline-block;
        margin-bottom: 13px;
        color: #d79500;
        font-size: 11px;
        font-weight: 800;
        letter-spacing: 1.8px;
        text-transform: uppercase;
    }

    .cab-section-title {
        margin: 0 0 20px;
        color: #0a2f6c;
        font-size: clamp(25px, 3vw, 34px);
        font-weight: 800;
        line-height: 1.35;
    }

    .cab-about-description {
        color: #64748b;
        font-size: 13px;
        line-height: 2;
        text-align: justify;
    }

    .cab-about-description p {
        margin: 0 0 14px;
    }

    .cab-about-description p:last-child {
        margin-bottom: 0;
    }

    .cab-about-highlight {
        display: flex;
        align-items: flex-start;
        gap: 13px;
        margin-top: 25px;
        padding: 18px;
        border-left: 4px solid #fbbf24;
        border-radius: 0 9px 9px 0;
        background: #fffbeb;
    }

    .cab-about-highlight i {
        margin-top: 3px;
        color: #d79500;
        font-size: 18px;
    }

    .cab-about-highlight p {
        margin: 0;
        color: #475569;
        font-size: 12px;
        line-height: 1.8;
    }

    /* PROFIL PERUSAHAAN */

    .cab-profile-section {
        padding: 75px 0;
        background: rgba(241, 245, 249, .45);
    }

    .cab-section-heading {
        max-width: 650px;
        margin: 0 auto 42px;
        text-align: center;
    }

    .cab-section-heading p {
        margin: 12px 0 0;
        color: #64748b;
        font-size: 13px;
        line-height: 1.9;
    }

    .cab-profile-card {
        display: grid;
        grid-template-columns: .8fr 1.2fr;
        overflow: hidden;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        background: #fff;
        box-shadow: 0 12px 35px rgba(15, 40, 75, .055);
    }

    .cab-profile-brand {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        padding: 45px 30px;
        text-align: center;
        background-color: #0A2F6C;
        background-image:
            linear-gradient(145deg, rgba(8, 38, 83, .90), rgba(13, 71, 161, .84)),
            url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' xmlns:xlink='http://www.w3.org/1999/xlink' width='120' height='120' viewBox='0 0 120 120'%3E%3Cdefs%3E%3Cg id='f'%3E%3Cg fill='none' stroke='%2393C5FD' stroke-opacity='.55' stroke-width='1.3'%3E%3Cellipse cx='0' cy='-17' rx='8' ry='14'/%3E%3Cellipse cx='0' cy='-17' rx='8' ry='14' transform='rotate(72)'/%3E%3Cellipse cx='0' cy='-17' rx='8' ry='14' transform='rotate(144)'/%3E%3Cellipse cx='0' cy='-17' rx='8' ry='14' transform='rotate(216)'/%3E%3Cellipse cx='0' cy='-17' rx='8' ry='14' transform='rotate(288)'/%3E%3C/g%3E%3Cg fill='%23FBBF24' fill-opacity='.8'%3E%3Ccircle cx='0' cy='-21' r='1.7'/%3E%3Ccircle cx='0' cy='-21' r='1.7' transform='rotate(72)'/%3E%3Ccircle cx='0' cy='-21' r='1.7' transform='rotate(144)'/%3E%3Ccircle cx='0' cy='-21' r='1.7' transform='rotate(216)'/%3E%3Ccircle cx='0' cy='-21' r='1.7' transform='rotate(288)'/%3E%3Ccircle r='4.5'/%3E%3C/g%3E%3Ccircle r='8.5' fill='none' stroke='%23FBBF24' stroke-opacity='.65' stroke-width='1' stroke-dasharray='1.5 3'/%3E%3C/g%3E%3Cg id='l' fill='none' stroke='%2393C5FD' stroke-opacity='.5' stroke-width='1.2' stroke-linecap='round'%3E%3Cpath d='M0,-20 C11,-9 11,9 0,20 C-11,9 -11,-9 0,-20Z'/%3E%3Cpath d='M0,-15 L0,15'/%3E%3Cpath d='M0,-7 L6,-12 M0,1 L7,-4 M0,9 L5,5 M0,-7 L-6,-12 M0,1 L-7,-4 M0,9 L-5,5'/%3E%3C/g%3E%3C/defs%3E%3Cuse xlink:href='%23f' transform='translate(60 60)'/%3E%3Cuse xlink:href='%23f' transform='translate(0 0) scale(.62)'/%3E%3Cuse xlink:href='%23f' transform='translate(120 0) scale(.62)'/%3E%3Cuse xlink:href='%23f' transform='translate(0 120) scale(.62)'/%3E%3Cuse xlink:href='%23f' transform='translate(120 120) scale(.62)'/%3E%3Cuse xlink:href='%23l' transform='translate(30 30) rotate(-45)'/%3E%3Cuse xlink:href='%23l' transform='translate(90 30) rotate(45)'/%3E%3Cuse xlink:href='%23l' transform='translate(30 90) rotate(-135)'/%3E%3Cuse xlink:href='%23l' transform='translate(90 90) rotate(135)'/%3E%3Cg fill='%2393C5FD' fill-opacity='.45'%3E%3Ccircle cx='60' cy='14' r='1.5'/%3E%3Ccircle cx='60' cy='106' r='1.5'/%3E%3Ccircle cx='14' cy='60' r='1.5'/%3E%3Ccircle cx='106' cy='60' r='1.5'/%3E%3Ccircle cx='52' cy='8' r='1'/%3E%3Ccircle cx='68' cy='8' r='1'/%3E%3Ccircle cx='52' cy='112' r='1'/%3E%3Ccircle cx='68' cy='112' r='1'/%3E%3Ccircle cx='8' cy='52' r='1'/%3E%3Ccircle cx='8' cy='68' r='1'/%3E%3Ccircle cx='112' cy='52' r='1'/%3E%3Ccircle cx='112' cy='68' r='1'/%3E%3C/g%3E%3C/svg%3E");
        background-size: auto, 120px 120px;
        background-repeat: repeat;
    }

    .cab-profile-brand img {
        width: 105px;
        height: 105px;
        margin-bottom: 22px;
        padding: 10px;
        object-fit: contain;
        border-radius: 17px;
        background: #fff;
    }

    .cab-profile-brand h3 {
        margin: 0;
        color: #fff;
        font-size: 17px;
        font-weight: 800;
        line-height: 1.5;
    }

    .cab-profile-brand p {
        margin: 8px 0 0;
        color: #fcd34d;
        font-size: 10px;
        font-weight: 700;
        letter-spacing: 1px;
    }

    .cab-profile-details {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 25px 30px;
        align-content: center;
        padding: 40px;
    }

    .cab-profile-item {
        display: flex;
        align-items: flex-start;
        gap: 13px;
    }

    .cab-profile-icon {
        width: 39px;
        height: 39px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        border-radius: 10px;
        color: #0a2f6c;
        background: #eff6ff;
        font-size: 15px;
    }

    .cab-profile-item small {
        display: block;
        margin-bottom: 6px;
        color: #94a3b8;
        font-size: 10px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: .5px;
    }

    .cab-profile-item strong {
        display: block;
        color: #1e3a5f;
        font-size: 12px;
        font-weight: 700;
        line-height: 1.8;
        overflow-wrap: anywhere;
    }

    /* SEJARAH */

    .cab-history-section {
        padding: 80px 0;
        background: #fff;
    }

    .cab-history-content {
        max-width: 900px;
        margin: 0 auto;
        padding: 35px 40px;
        border: 1px solid #e5eaf1;
        border-radius: 14px;
        background: #fff;
        box-shadow: 0 10px 35px rgba(15, 40, 75, .045);
    }

    .cab-history-content p {
        margin: 0;
        color: #64748b;
        font-size: 13px;
        line-height: 2.1;
        text-align: justify;
    }

    /* VISI MISI */

    .cab-vision-section {
        position: relative;
        overflow: hidden;
        padding: 85px 0;
        background: #f1f5f9;
    }

    .cab-vision-section::before {
        content: "";
        position: absolute;
        top: -150px;
        right: -100px;
        width: 350px;
        height: 350px;
        border: 1px solid rgba(10,47,108,.08);
        border-radius: 50%;
        box-shadow:
            0 0 0 35px rgba(10,47,108,.025),
            0 0 0 70px rgba(10,47,108,.02);
    }

    .cab-vision-grid {
        position: relative;
        z-index: 1;
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 25px;
    }

    .cab-vision-card {
        position: relative;
        padding: 35px;
        border: 1px solid #e2e8f0;
        border-radius: 15px;
        background: #fff;
        box-shadow: 0 12px 30px rgba(15,40,75,.05);
    }

    .cab-vision-card::before {
        content: "";
        position: absolute;
        top: 0;
        left: 35px;
        width: 55px;
        height: 4px;
        border-radius: 0 0 5px 5px;
        background: #fbbf24;
    }

    .cab-vision-icon {
        width: 52px;
        height: 52px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 22px;
        border-radius: 13px;
        color: #fff;
        background: #0a2f6c;
        font-size: 20px;
    }

    .cab-vision-card h3 {
        margin: 0 0 17px;
        color: #0a2f6c;
        font-size: 20px;
        font-weight: 800;
    }

    .cab-vision-card p {
        margin: 0;
        color: #64748b;
        font-size: 13px;
        line-height: 2;
        white-space: pre-line;
    }

    .cab-mission-list {
        display: flex;
        flex-direction: column;
        gap: 13px;
        margin: 0;
        padding: 0;
        list-style: none;
    }

    .cab-mission-list li {
        display: flex;
        align-items: flex-start;
        gap: 11px;
        color: #64748b;
        font-size: 13px;
        line-height: 1.9;
    }

    .cab-mission-list i {
        margin-top: 5px;
        color: #d79500;
        font-size: 13px;
        flex-shrink: 0;
    }

    /* CTA */

    .cab-about-cta {
        position: relative;
        overflow: hidden;
        padding: 55px 0;
        background: #0a2f6c;
    }

    .cab-about-cta::after {
        content: "";
        position: absolute;
        right: -80px;
        top: -180px;
        width: 350px;
        height: 350px;
        border: 1px solid rgba(255,255,255,.12);
        border-radius: 50%;
        box-shadow: 0 0 0 40px rgba(255,255,255,.025);
    }

    .cab-about-cta-inner {
        position: relative;
        z-index: 1;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 25px;
    }

    .cab-about-cta h2 {
        margin: 0 0 9px;
        color: #fff;
        font-size: 23px;
        font-weight: 800;
    }

    .cab-about-cta p {
        margin: 0;
        color: rgba(255,255,255,.72);
        font-size: 12px;
        line-height: 1.8;
    }

    .cab-about-cta-button {
        min-height: 47px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
        flex-shrink: 0;
        padding: 0 22px;
        border-radius: 8px;
        color: #0a2f6c;
        background: #fbbf24;
        font-size: 11px;
        font-weight: 800;
        text-decoration: none;
        transition: all .2s ease;
    }

    .cab-about-cta-button:hover {
        color: #0a2f6c;
        background: #fcd34d;
        transform: translateY(-2px);
    }

    /* RESPONSIVE */

    @media (max-width: 900px) {
        .cab-about-intro-grid {
            gap: 35px;
        }

        .cab-about-image {
            height: 340px;
        }

        .cab-profile-card {
            grid-template-columns: 1fr;
        }

        .cab-profile-brand {
            padding: 35px 25px;
        }
    }

    @media (max-width: 700px) {
        .cab-about-container,
        .cab-about-hero-content {
            width: calc(100% - 34px);
        }

        .cab-about-hero {
            min-height: 260px;
        }

        .cab-about-hero-content {
            padding: 50px 0;
        }

        .cab-about-intro {
            padding: 55px 0;
        }

        .cab-about-intro-grid {
            grid-template-columns: 1fr;
            gap: 38px;
        }

        .cab-about-image-wrap {
            max-width: 540px;
        }

        .cab-about-image {
            height: 310px;
        }

        .cab-profile-section,
        .cab-history-section,
        .cab-vision-section {
            padding: 60px 0;
        }

        .cab-profile-details {
            padding: 30px 25px;
            gap: 22px 15px;
        }

        .cab-vision-grid {
            grid-template-columns: 1fr;
        }

        .cab-about-cta-inner {
            align-items: flex-start;
            flex-direction: column;
        }
    }

    @media (max-width: 480px) {
        .cab-about-hero h1 {
            font-size: 31px;
        }

        .cab-about-hero p {
            font-size: 12px;
        }

        .cab-about-image {
            height: 245px;
        }

        .cab-about-image-caption {
            right: -5px;
            bottom: 35px;
            padding: 11px;
        }

        .cab-about-image-caption img {
            width: 35px;
            height: 35px;
        }

        .cab-profile-details {
            grid-template-columns: 1fr;
            padding: 25px 20px;
        }

        .cab-history-content {
            padding: 25px 20px;
        }

        .cab-vision-card {
            padding: 28px 23px;
        }

        .cab-vision-card::before {
            left: 23px;
        }

        .cab-about-cta h2 {
            font-size: 20px;
        }
    }
</style>

<main class="cab-about">

    <!-- HERO -->
    <section class="cab-about-hero">
        <div class="cab-about-hero-content cab-hero-animate">

            <span class="cab-about-eyebrow">
                Mengenal Perusahaan Kami
            </span>

            <h1>Tentang Kami</h1>

            <p>
                Mengenal lebih dekat <?= html_escape($cabNama) ?>,
                perusahaan yang bergerak di bidang pengolahan dan
                distribusi beras.
            </p>

            <div class="cab-about-breadcrumb">
                <a href="<?= base_url() ?>">Beranda</a>
                <i class="fa-solid fa-chevron-right"></i>
                <span>Tentang Kami</span>
            </div>

        </div>
    </section>

    <!-- TENTANG KAMI -->
    <section class="cab-about-intro">
        <div class="cab-about-container">

            <div class="cab-about-intro-grid">

                <div class="cab-about-image-wrap">

                    <img
                        src="<?= html_escape($cabFotoPabrik) ?>"
                        alt="Pabrik PT Citra Abadi Bermartabat"
                        class="cab-about-image"
                        onerror="this.src='<?= base_url('assets/images/logo-cab.webp') ?>'">

                    <div class="cab-about-image-caption">
                        <img
                            src="<?= html_escape($cabLogoUrl) ?>"
                            alt="Logo perusahaan"
                            onerror="this.src='<?= base_url('assets/images/logo-cab.webp') ?>'">

                        <div>
                            <strong><?= html_escape($cabNamaSingkat) ?></strong>
                            <small>RICE MILLING & DISTRIBUTION</small>
                        </div>
                    </div>

                </div>

                <div class="cab-about-intro-content">

                    <span class="cab-section-label">
                        Tentang Perusahaan
                    </span>

                    <h2 class="cab-section-title">
                        Mengenal <?= html_escape($cabNama) ?>
                    </h2>

                    <div class="cab-about-description">
                        <?php if (!empty($cabDeskripsi)) : ?>
                            <?= nl2br(html_escape($cabDeskripsi)) ?>
                        <?php else : ?>
                            <p>
                                <?= html_escape($cabNama) ?> merupakan
                                perusahaan yang bergerak di bidang
                                pengolahan dan distribusi beras.
                            </p>
                        <?php endif; ?>
                    </div>

                    <div class="cab-about-highlight">
                        <i class="fa-solid fa-quote-left"></i>

                        <p>
                            <?= !empty($cabSlogan)
                                ? html_escape($cabSlogan)
                                : 'Berkomitmen menyediakan produk beras berkualitas.' ?>
                        </p>
                    </div>

                </div>

            </div>

        </div>
    </section>

    <!-- PROFIL PERUSAHAAN -->
    <section class="cab-profile-section">
        <div class="cab-about-container">

            <div class="cab-section-heading" data-reveal>
                <span class="cab-section-label">
                    Identitas Perusahaan
                </span>

                <h2 class="cab-section-title">
                    Profil Perusahaan
                </h2>

                <p>
                    Informasi umum mengenai identitas dan kontak
                    <?= html_escape($cabNama) ?>.
                </p>
            </div>

            <div class="cab-profile-card" data-reveal data-delay="80">

                <div class="cab-profile-brand">

                    <img
                        src="<?= html_escape($cabLogoUrl) ?>"
                        alt="Logo <?= html_escape($cabNama) ?>"
                        onerror="this.src='<?= base_url('assets/images/logo-cab.webp') ?>'">

                    <h3><?= html_escape($cabNama) ?></h3>

                    <p><?= html_escape($cabSlogan) ?></p>

                </div>

                <div class="cab-profile-details">

                    <div class="cab-profile-item">
                        <div class="cab-profile-icon">
                            <i class="fa-solid fa-building"></i>
                        </div>

                        <div>
                            <small>Nama Perusahaan</small>
                            <strong><?= html_escape($cabNama) ?></strong>
                        </div>
                    </div>

                    <div class="cab-profile-item">
                        <div class="cab-profile-icon">
                            <i class="fa-solid fa-signature"></i>
                        </div>

                        <div>
                            <small>Nama Singkat</small>
                            <strong><?= html_escape($cabNamaSingkat) ?></strong>
                        </div>
                    </div>

                    <div class="cab-profile-item">
                        <div class="cab-profile-icon">
                            <i class="fa-solid fa-phone"></i>
                        </div>

                        <div>
                            <small>Nomor Telepon</small>
                            <strong>
                                <?= !empty($cabTelepon)
                                    ? html_escape($cabTelepon)
                                    : 'Belum tersedia' ?>
                            </strong>
                        </div>
                    </div>

                    <div class="cab-profile-item">
                        <div class="cab-profile-icon">
                            <i class="fa-solid fa-envelope"></i>
                        </div>

                        <div>
                            <small>Email Perusahaan</small>
                            <strong>
                                <?= !empty($cabEmail)
                                    ? html_escape($cabEmail)
                                    : 'Belum tersedia' ?>
                            </strong>
                        </div>
                    </div>

                    <div class="cab-profile-item" style="grid-column: 1 / -1;">
                        <div class="cab-profile-icon">
                            <i class="fa-solid fa-location-dot"></i>
                        </div>

                        <div>
                            <small>Alamat Perusahaan</small>
                            <strong>
                                <?= !empty($cabAlamat)
                                    ? nl2br(html_escape($cabAlamat))
                                    : 'Alamat belum tersedia' ?>
                            </strong>
                        </div>
                    </div>

                </div>

            </div>

        </div>
    </section>

    <!-- SEJARAH PERUSAHAAN -->
    <?php if (!empty($cabSejarah)) : ?>
        <section class="cab-history-section">
            <div class="cab-about-container">

                <div class="cab-section-heading">
                    <span class="cab-section-label">
                        Perjalanan Perusahaan
                    </span>

                    <h2 class="cab-section-title">
                        Sejarah Perusahaan
                    </h2>

                    <p>
                        Perjalanan dan perkembangan
                        <?= html_escape($cabNama) ?>.
                    </p>
                </div>

                <div class="cab-history-content">
                    <p><?= nl2br(html_escape($cabSejarah)) ?></p>
                </div>

            </div>
        </section>
    <?php endif; ?>

    <!-- VISI DAN MISI -->
    <section class="cab-vision-section">
        <div class="cab-about-container">

            <div class="cab-section-heading" data-reveal>
                <span class="cab-section-label">
                    Arah dan Tujuan
                </span>

                <h2 class="cab-section-title">
                    Visi & Misi
                </h2>

                <p>
                    Landasan dan komitmen perusahaan dalam menjalankan
                    kegiatan usaha serta mencapai tujuan bersama.
                </p>
            </div>

            <div class="cab-vision-grid">

                <!-- VISI -->
                <div class="cab-vision-card" data-reveal>

                    <div class="cab-vision-icon">
                        <i class="fa-solid fa-eye"></i>
                    </div>

                    <h3>Visi</h3>

                    <?php if (!empty($cabVisi)) : ?>
                        <p><?= nl2br(html_escape($cabVisi)) ?></p>
                    <?php else : ?>
                        <p>
                            Visi perusahaan belum diisi.
                        </p>
                    <?php endif; ?>

                </div>

                <!-- MISI -->
                <div class="cab-vision-card" data-reveal data-delay="120">

                    <div class="cab-vision-icon">
                        <i class="fa-solid fa-bullseye"></i>
                    </div>

                    <h3>Misi</h3>

                    <?php if (!empty($cabMisiItems)) : ?>

                        <ul class="cab-mission-list">
                            <?php foreach ($cabMisiItems as $misi) : ?>
                                <li>
                                    <i class="fa-solid fa-circle-check"></i>
                                    <span><?= html_escape($misi) ?></span>
                                </li>
                            <?php endforeach; ?>
                        </ul>

                    <?php else : ?>

                        <p>
                            Misi perusahaan belum diisi.
                        </p>

                    <?php endif; ?>

                </div>

            </div>

        </div>
    </section>

    <!-- CTA -->
    <section class="cab-about-cta" data-reveal>
        <div class="cab-about-container">

            <div class="cab-about-cta-inner">

                <div>
                    <h2>Ingin Mengenal Produk Kami Lebih Dekat?</h2>

                    <p>
                        Temukan berbagai produk beras dari
                        <?= html_escape($cabNama) ?>.
                    </p>
                </div>

                <a href="<?= base_url('produk') ?>"
                   class="cab-about-cta-button">
                    Lihat Produk Kami
                    <i class="fa-solid fa-arrow-right"></i>
                </a>

            </div>

        </div>
    </section>

</main>
