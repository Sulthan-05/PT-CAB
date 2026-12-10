
<?php
defined('BASEPATH') OR exit('No direct script access allowed');

$namaPerusahaan = 'PT Citra Abadi Bermartabat';
$logo = 'assets/images/logo-cab.webp';

if (isset($header)) {
    if (is_array($header)) {
        $namaPerusahaan = !empty($header['nama_perusahaan']) ? $header['nama_perusahaan'] : $namaPerusahaan;
        $logo = !empty($header['logo']) ? $header['logo'] : $logo;
    } elseif (is_object($header)) {
        $namaPerusahaan = !empty($header->nama_perusahaan) ? $header->nama_perusahaan : $namaPerusahaan;
        $logo = !empty($header->logo) ? $header->logo : $logo;
    }
}

$logoUrl = $logo;

if (!empty($logoUrl) && !preg_match('/^https?:\/\//i', $logoUrl)) {
    $logoUrl = base_url(ltrim($logoUrl, '/'));
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title><?= html_escape($namaPerusahaan) ?></title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            padding: 0;
            font-family: 'Plus Jakarta Sans', sans-serif;
            color: #1e293b;
            background: #fff;
        }

        a {
            text-decoration: none;
        }

        /* TOPBAR */
        .cab-topbar {
            position: relative;
            overflow: hidden;
            min-height: 32px;
            display: flex;
            align-items: center;
            color: #fff;
            background-color: #0a2f6c;
            background-image:
                linear-gradient(90deg, rgba(10,47,108,.96), rgba(10,47,108,.88)),
                url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' xmlns:xlink='http://www.w3.org/1999/xlink' width='120' height='120' viewBox='0 0 120 120'%3E%3Cdefs%3E%3Cg id='f'%3E%3Cg fill='none' stroke='%2393C5FD' stroke-opacity='.55' stroke-width='1.3'%3E%3Cellipse cx='0' cy='-17' rx='8' ry='14'/%3E%3Cellipse cx='0' cy='-17' rx='8' ry='14' transform='rotate(72)'/%3E%3Cellipse cx='0' cy='-17' rx='8' ry='14' transform='rotate(144)'/%3E%3Cellipse cx='0' cy='-17' rx='8' ry='14' transform='rotate(216)'/%3E%3Cellipse cx='0' cy='-17' rx='8' ry='14' transform='rotate(288)'/%3E%3C/g%3E%3Cg fill='%23FBBF24' fill-opacity='.8'%3E%3Ccircle cx='0' cy='-21' r='1.7'/%3E%3Ccircle cx='0' cy='-21' r='1.7' transform='rotate(72)'/%3E%3Ccircle cx='0' cy='-21' r='1.7' transform='rotate(144)'/%3E%3Ccircle cx='0' cy='-21' r='1.7' transform='rotate(216)'/%3E%3Ccircle cx='0' cy='-21' r='1.7' transform='rotate(288)'/%3E%3Ccircle r='4.5'/%3E%3C/g%3E%3Ccircle r='8.5' fill='none' stroke='%23FBBF24' stroke-opacity='.65' stroke-width='1' stroke-dasharray='1.5 3'/%3E%3C/g%3E%3Cg id='l' fill='none' stroke='%2393C5FD' stroke-opacity='.5' stroke-width='1.2' stroke-linecap='round'%3E%3Cpath d='M0,-20 C11,-9 11,9 0,20 C-11,9 -11,-9 0,-20Z'/%3E%3Cpath d='M0,-15 L0,15'/%3E%3Cpath d='M0,-7 L6,-12 M0,1 L7,-4 M0,9 L5,5 M0,-7 L-6,-12 M0,1 L-7,-4 M0,9 L-5,5'/%3E%3C/g%3E%3C/defs%3E%3Cuse xlink:href='%23f' transform='translate(60 60)'/%3E%3Cuse xlink:href='%23f' transform='translate(0 0) scale(.62)'/%3E%3Cuse xlink:href='%23f' transform='translate(120 0) scale(.62)'/%3E%3Cuse xlink:href='%23f' transform='translate(0 120) scale(.62)'/%3E%3Cuse xlink:href='%23f' transform='translate(120 120) scale(.62)'/%3E%3Cuse xlink:href='%23l' transform='translate(30 30) rotate(-45)'/%3E%3Cuse xlink:href='%23l' transform='translate(90 30) rotate(45)'/%3E%3Cuse xlink:href='%23l' transform='translate(30 90) rotate(-135)'/%3E%3Cuse xlink:href='%23l' transform='translate(90 90) rotate(135)'/%3E%3Cg fill='%2393C5FD' fill-opacity='.45'%3E%3Ccircle cx='60' cy='14' r='1.5'/%3E%3Ccircle cx='60' cy='106' r='1.5'/%3E%3Ccircle cx='14' cy='60' r='1.5'/%3E%3Ccircle cx='106' cy='60' r='1.5'/%3E%3Ccircle cx='52' cy='8' r='1'/%3E%3Ccircle cx='68' cy='8' r='1'/%3E%3Ccircle cx='52' cy='112' r='1'/%3E%3Ccircle cx='68' cy='112' r='1'/%3E%3Ccircle cx='8' cy='52' r='1'/%3E%3Ccircle cx='8' cy='68' r='1'/%3E%3Ccircle cx='112' cy='52' r='1'/%3E%3Ccircle cx='112' cy='68' r='1'/%3E%3C/g%3E%3C/svg%3E");
            background-size: auto, 120px 120px;
        }

        .cab-topbar-inner {
            width: min(1200px, calc(100% - 48px));
            min-height: 32px;
            margin: auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
        }

        .cab-topbar-info {
            display: flex;
            align-items: center;
            gap: 20px;
            flex-wrap: wrap;
        }

        .cab-topbar-info span {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            font-size: 10px;
            color: rgba(255,255,255,.9);
        }

        .cab-topbar-info i,
        .cab-topbar-social i {
            color: #fbbf24;
        }

        .cab-topbar-social {
            display: flex;
            align-items: center;
            gap: 13px;
        }

        .cab-topbar-social a {
            color: #fff;
            font-size: 11px;
            transition: .2s;
        }

        .cab-topbar-social a:hover {
            color: #fbbf24;
        }

        /* HEADER NAVBAR */
        .cab-navbar {
            position: sticky;
            top: 0;
            z-index: 999;
            width: 100%;
            background: rgba(255,255,255,.97);
            border-bottom: 1px solid #edf0f5;
            box-shadow: 0 4px 18px rgba(15,23,42,.045);
            backdrop-filter: blur(12px);
        }

        .cab-navbar-inner {
            width: min(1200px, calc(100% - 48px));
            min-height: 82px;
            margin: auto;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 25px;
        }

        .cab-brand {
            display: flex;
            align-items: center;
            gap: 13px;
            flex-shrink: 0;
            min-width: 250px;
        }

        .cab-brand img {
            width: 54px;
            height: 54px;
            object-fit: contain;
        }

        .cab-brand-text strong {
            display: block;
            color: #0a2f6c;
            font-size: 14px;
            font-weight: 800;
            line-height: 1.5;
        }

        .cab-brand-text small {
            display: block;
            margin-top: 3px;
            color: #64748b;
            font-size: 9px;
            font-weight: 700;
            letter-spacing: 1.1px;
        }

        .cab-nav-menu {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 23px;
            flex: 1;
        }

        .cab-nav-menu a {
            position: relative;
            color: #334155;
            font-size: 12px;
            font-weight: 700;
            white-space: nowrap;
            transition: color .2s;
        }

        .cab-nav-menu a:hover,
        .cab-nav-menu a.active {
            color: #0d47a1;
        }

        .cab-nav-menu a:not(.cab-login-button)::after {
            content: "";
            position: absolute;
            left: 0;
            bottom: -7px;
            width: 0;
            height: 2px;
            background: #fbbf24;
            transition: width .2s;
        }

        .cab-nav-menu a:not(.cab-login-button):hover::after,
        .cab-nav-menu a.active::after {
            width: 100%;
        }

        /* LOGIN BUTTON */
        .cab-login-button {
            min-height: 46px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 9px;
            padding: 0 21px;
            border-radius: 9px;
            color: #0a2f6c !important;
            background: #fbbf24;
            box-shadow: 0 4px 12px rgba(245,158,11,.2);
            font-size: 11px !important;
            font-weight: 800 !important;
            white-space: nowrap;
            transition: all .25s ease;
        }

        .cab-login-button:hover {
            color: #0a2f6c !important;
            background: #fcd34d;
            transform: translateY(-2px);
            box-shadow: 0 6px 15px rgba(245,158,11,.3);
        }

        .cab-login-button::after {
            display: none !important;
        }

        .cab-mobile-toggle {
            display: none;
            width: 40px;
            height: 40px;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            color: #0a2f6c;
            background: #fff;
            font-size: 17px;
        }

        @media (max-width: 1100px) {
            .cab-navbar-inner {
                gap: 16px;
            }

            .cab-brand {
                min-width: auto;
            }

            .cab-brand img {
                width: 48px;
                height: 48px;
            }

            .cab-brand-text strong {
                font-size: 13px;
            }

            .cab-nav-menu {
                gap: 14px;
            }

            .cab-nav-menu a {
                font-size: 11px;
            }

            .cab-login-button {
                padding: 0 14px;
                font-size: 10px !important;
            }
        }

        @media (max-width: 850px) {
            .cab-navbar-inner {
                min-height: 68px;
                position: relative;
            }

            .cab-mobile-toggle {
                display: inline-flex;
                align-items: center;
                justify-content: center;
                margin-left: auto;
            }

            .cab-nav-menu {
                display: none;
                position: absolute;
                top: 100%;
                left: -24px;
                right: -24px;
                padding: 20px 24px;
                background: #fff;
                border-top: 1px solid #edf0f5;
                box-shadow: 0 10px 20px rgba(15,23,42,.08);
                align-items: stretch;
                flex-direction: column;
                gap: 20px;
            }

            .cab-nav-menu.show {
                display: flex;
            }

            .cab-nav-menu a {
                font-size: 13px;
            }

            .cab-nav-menu a:not(.cab-login-button)::after {
                display: none;
            }

            .cab-login-button {
                width: 100%;
                min-height: 44px;
                font-size: 12px !important;
            }
        }

        @media (max-width: 480px) {
            .cab-topbar-inner {
                width: calc(100% - 26px);
            }

            .cab-topbar-info {
                gap: 8px;
            }

            .cab-topbar-info span {
                font-size: 8px;
            }

            .cab-topbar-social {
                gap: 8px;
            }

            .cab-navbar-inner {
                width: calc(100% - 28px);
            }

            .cab-brand img {
                width: 42px;
                height: 42px;
            }

            .cab-brand-text strong {
                font-size: 11px;
            }

            .cab-brand-text small {
                font-size: 7px;
            }
        }
    </style>
</head>

<body>

<!-- TOPBAR -->
<div class="cab-topbar">
    <div class="cab-topbar-inner">

        <div class="cab-topbar-info">
            <span>
                <i class="fa-solid fa-location-dot"></i>
                Produsen dan Distributor Beras
            </span>

            <span>
                <i class="fa-solid fa-envelope"></i>
                <?= html_escape($namaPerusahaan) ?>
            </span>
        </div>

        <div class="cab-topbar-social">
            <a href="#" aria-label="Facebook"><i class="fa-brands fa-facebook-f"></i></a>
            <a href="#" aria-label="Instagram"><i class="fa-brands fa-instagram"></i></a>
            <a href="#" aria-label="Youtube"><i class="fa-brands fa-youtube"></i></a>
        </div>

    </div>
</div>

<!-- NAVBAR -->
<header class="cab-navbar">
    <div class="cab-navbar-inner">

        <a href="<?= base_url() ?>" class="cab-brand">
            <img src="<?= html_escape($logoUrl) ?>"
                 alt="Logo PT CAB"
                 onerror="this.src='<?= base_url('assets/images/logo-cab.webp') ?>'">

            <div class="cab-brand-text">
                <strong><?= html_escape($namaPerusahaan) ?></strong>
                <small>RICE MILLING & DISTRIBUTION</small>
            </div>
        </a>

        <button type="button" class="cab-mobile-toggle"
                id="cabMobileToggle" aria-label="Buka menu">
            <i class="fa-solid fa-bars"></i>
        </button>

        <nav class="cab-nav-menu" id="cabNavMenu">

            <?php if (!empty($navigasi) && is_array($navigasi)) : ?>

                <?php foreach ($navigasi as $menu) : ?>
                    <?php
                    $label = is_array($menu)
                        ? ($menu['label_menu'] ?? '')
                        : ($menu->label_menu ?? '');

                    $url = is_array($menu)
                        ? ($menu['url_menu'] ?? '')
                        : ($menu->url_menu ?? '');

                    $active = is_array($menu)
                        ? ($menu['is_active'] ?? 1)
                        : ($menu->is_active ?? 1);

                    if (empty($active) || empty($label)) {
                        continue;
                    }

                    $menuUrl = $url;

                    if (!preg_match('/^https?:\/\//i', $menuUrl) && strpos($menuUrl, '#') !== 0) {
                        $menuUrl = base_url(ltrim($menuUrl, '/'));
                    }

                    $currentPath = trim(uri_string(), '/');
                    $menuPath = trim(parse_url($url, PHP_URL_PATH) ?? '', '/');
                    $isActive = ($currentPath === $menuPath);
                    ?>

                    <a href="<?= html_escape($menuUrl) ?>"
                       class="<?= $isActive ? 'active' : '' ?>">
                        <?= html_escape($label) ?>
                    </a>

                <?php endforeach; ?>

            <?php else : ?>

                <a href="<?= base_url('beranda') ?>">Beranda</a>
                <a href="<?= base_url('tentang') ?>">Tentang Kami</a>
                <a href="<?= base_url('produk') ?>">Produk</a>
                <a href="<?= base_url('informasi') ?>">Informasi</a>
                <a href="<?= base_url('fasilitas') ?>">Fasilitas</a>
                <a href="<?= base_url('struktur') ?>">Jajaran Struktur</a>
                <a href="<?= base_url('kontak') ?>">Kontak Kami</a>

            <?php endif; ?>

            <a href="<?= base_url('auth') ?>" class="cab-login-button">
                <i class="fa-solid fa-user-shield"></i>
                Login Admin
            </a>

        </nav>

    </div>
</header>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const toggle = document.getElementById('cabMobileToggle');
    const menu = document.getElementById('cabNavMenu');

    if (toggle && menu) {
        toggle.addEventListener('click', function () {
            menu.classList.toggle('show');

            const icon = toggle.querySelector('i');

            if (icon) {
                icon.classList.toggle('fa-bars');
                icon.classList.toggle('fa-xmark');
            }
        });
    }
});
</script>
