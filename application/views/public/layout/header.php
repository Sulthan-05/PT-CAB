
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
    <meta name="description" content="PT Citra Abadi Bermartabat (PT CAB) adalah perusahaan produsen, penggilingan padi, dan distribusi beras berkualitas terpadu di Kabupaten Karanganyar, Jawa Tengah.">
    <link rel="icon" type="image/webp" href="<?= html_escape($logoUrl) ?>">
    <link rel="shortcut icon" type="image/webp" href="<?= html_escape($logoUrl) ?>">
    <link rel="apple-touch-icon" href="<?= html_escape($logoUrl) ?>">
    <meta property="og:type" content="website">
    <meta property="og:title" content="<?= html_escape($namaPerusahaan) ?>">
    <meta property="og:description" content="Pusat Industri Penggilingan Padi & Distribusi Beras Berkualitas Terpadu - PT Citra Abadi Bermartabat.">
    <meta property="og:image" content="<?= html_escape($logoUrl) ?>">
    <meta property="og:url" content="<?= html_escape(current_url()) ?>">
    <script type="application/ld+json">
    <?= json_encode([
        '@context' => 'https://schema.org',
        '@type' => 'Organization',
        'name' => $namaPerusahaan,
        'url' => base_url(),
        'logo' => $logoUrl
    ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) ?>
    </script>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,600;1,600&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            padding: 0;
            font-family: 'Plus Jakarta Sans', sans-serif;
            color: #1e293b;
            background-color: #f8fafc;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='96' height='96' viewBox='0 0 96 96'%3E%3Cg fill='%230A2F6C' fill-opacity='.095'%3E%3Cellipse cx='18' cy='18' rx='2.2' ry='6.2' transform='rotate(28 18 18)'/%3E%3Cellipse cx='62' cy='24' rx='2.1' ry='5.8' transform='rotate(-35 62 24)'/%3E%3Cellipse cx='38' cy='54' rx='2.2' ry='6' transform='rotate(52 38 54)'/%3E%3Cellipse cx='78' cy='72' rx='2.2' ry='6.2' transform='rotate(-18 78 72)'/%3E%3Cellipse cx='16' cy='78' rx='2' ry='5.5' transform='rotate(-58 16 78)'/%3E%3C/g%3E%3Cg fill='%23D99A0B' fill-opacity='.14'%3E%3Cellipse cx='44' cy='14' rx='1.9' ry='5.4' transform='rotate(-22 44 14)'/%3E%3Cellipse cx='82' cy='40' rx='2' ry='5.6' transform='rotate(40 82 40)'/%3E%3Cellipse cx='58' cy='82' rx='1.9' ry='5.4' transform='rotate(15 58 82)'/%3E%3Cellipse cx='12' cy='46' rx='1.8' ry='5.2' transform='rotate(68 12 46)'/%3E%3C/g%3E%3C/svg%3E");
            background-size: 96px 96px;
        }

        /* SHARED RICE-GRAIN SURFACE & ANIMATIONS */
        .cab-rice-surface {
            background-color: #f8fafc;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='96' height='96' viewBox='0 0 96 96'%3E%3Cg fill='%230A2F6C' fill-opacity='.095'%3E%3Cellipse cx='18' cy='18' rx='2.2' ry='6.2' transform='rotate(28 18 18)'/%3E%3Cellipse cx='62' cy='24' rx='2.1' ry='5.8' transform='rotate(-35 62 24)'/%3E%3Cellipse cx='38' cy='54' rx='2.2' ry='6' transform='rotate(52 38 54)'/%3E%3Cellipse cx='78' cy='72' rx='2.2' ry='6.2' transform='rotate(-18 78 72)'/%3E%3Cellipse cx='16' cy='78' rx='2' ry='5.5' transform='rotate(-58 16 78)'/%3E%3C/g%3E%3Cg fill='%23D99A0B' fill-opacity='.14'%3E%3Cellipse cx='44' cy='14' rx='1.9' ry='5.4' transform='rotate(-22 44 14)'/%3E%3Cellipse cx='82' cy='40' rx='2' ry='5.6' transform='rotate(40 82 40)'/%3E%3Cellipse cx='58' cy='82' rx='1.9' ry='5.4' transform='rotate(15 58 82)'/%3E%3Cellipse cx='12' cy='46' rx='1.8' ry='5.2' transform='rotate(68 12 46)'/%3E%3C/g%3E%3C/svg%3E");
            background-size: 96px 96px;
        }

        @keyframes cabFadeUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes cabPulseGlow {
            0%, 100% {
                box-shadow: 0 0 0 0 rgba(251, 191, 36, .35);
            }
            50% {
                box-shadow: 0 0 0 10px rgba(251, 191, 36, 0);
            }
        }

        [data-reveal] {
            opacity: 0;
            transform: translateY(30px) scale(.97);
            transition: opacity .65s cubic-bezier(.22, 1, .36, 1), transform .65s cubic-bezier(.22, 1, .36, 1);
            will-change: opacity, transform;
        }

        [data-reveal].cab-revealed {
            opacity: 1;
            transform: translateY(0) scale(1);
        }

        .cab-story-ring.viewed::before {
            background: #cbd5e1 !important;
            animation: none !important;
        }

        .cab-hero-animate {
            animation: cabFadeUp .65s cubic-bezier(.22, 1, .36, 1) both;
        }

        /* TOAST & MODAL */
        .cab-toast-wrap {
            position: fixed;
            bottom: 24px;
            right: 24px;
            z-index: 9999;
            display: flex;
            flex-direction: column;
            gap: 10px;
            pointer-events: none;
        }

        .cab-toast {
            pointer-events: auto;
            display: inline-flex;
            align-items: center;
            gap: 10px;
            padding: 13px 18px;
            border-radius: 12px;
            background: #0a2f6c;
            color: #fff;
            font-size: 12px;
            font-weight: 700;
            border-left: 4px solid #fbbf24;
            box-shadow: 0 14px 32px rgba(10, 47, 108, .25);
            animation: cabFadeUp .25s ease both;
        }

        .cab-toast.success { border-left-color: #10b981; }
        .cab-toast.error { border-left-color: #ef4444; }

        .cab-modal-backdrop {
            position: fixed;
            inset: 0;
            z-index: 9990;
            background: rgba(8, 38, 83, .72);
            backdrop-filter: blur(5px);
            display: none;
            align-items: center;
            justify-content: center;
            padding: 20px;
            opacity: 0;
            transition: opacity .25s ease;
        }

        .cab-modal-backdrop.open {
            display: flex;
            opacity: 1;
        }

        .cab-modal-dialog {
            width: min(680px, 100%);
            max-height: 90vh;
            overflow-y: auto;
            background: #fff;
            border-radius: 20px;
            box-shadow: 0 24px 60px rgba(8, 38, 83, .35);
            border: 1px solid #e2e8f0;
            transform: translateY(16px) scale(.98);
            transition: transform .25s cubic-bezier(.22, 1, .36, 1);
            position: relative;
        }

        .cab-modal-backdrop.open .cab-modal-dialog {
            transform: translateY(0) scale(1);
        }

        .cab-modal-close {
            position: absolute;
            top: 14px;
            right: 14px;
            z-index: 2;
            width: 36px;
            height: 36px;
            border-radius: 50%;
            border: 0;
            background: rgba(10, 47, 108, .85);
            color: #fff;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: background .2s ease, transform .2s ease;
        }

        .cab-modal-close:hover {
            background: #fbbf24;
            color: #0a2f6c;
            transform: rotate(90deg);
        }

        .cab-scroll-top {
            position: fixed;
            bottom: 24px;
            left: 24px;
            z-index: 990;
            width: 44px;
            height: 44px;
            border-radius: 12px;
            border: 1px solid rgba(251, 191, 36, .6);
            background: #0a2f6c;
            color: #fbbf24;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            opacity: 0;
            pointer-events: none;
            transform: translateY(12px);
            transition: all .25s ease;
            box-shadow: 0 10px 24px rgba(10, 47, 108, .22);
        }

        .cab-scroll-top.visible {
            opacity: 1;
            pointer-events: auto;
            transform: translateY(0);
        }

        .cab-scroll-top:hover {
            background: #fbbf24;
            color: #0a2f6c;
        }

        /* PAGINATION BAR */
        .cab-pagination-bar {
            margin-top: 32px;
            padding: 16px 20px;
            background: #fff;
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            box-shadow: 0 6px 20px rgba(10, 47, 108, .04);
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 14px;
            flex-wrap: wrap;
        }

        .cab-pagination-info {
            font-size: 12px;
            font-weight: 600;
            color: #64748b;
        }

        .cab-pagination-controls {
            display: flex;
            align-items: center;
            gap: 6px;
            flex-wrap: wrap;
        }

        .cab-page-btn {
            min-width: 36px;
            height: 36px;
            padding: 0 11px;
            border: 1px solid #cbd5e1;
            border-radius: 9px;
            background: #fff;
            color: #0a2f6c;
            font-size: 12px;
            font-weight: 700;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 5px;
            transition: all .18s ease;
        }

        .cab-page-btn:hover:not(:disabled) {
            border-color: #0d47a1;
            background: #eff6ff;
        }

        .cab-page-btn.active {
            background: #0a2f6c;
            border-color: #0a2f6c;
            color: #fff;
        }

        .cab-page-btn:disabled {
            opacity: .45;
            cursor: not-allowed;
        }

        @media (max-width: 600px) {
            .cab-pagination-bar {
                flex-direction: column;
                align-items: center;
                text-align: center;
                padding: 14px;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            [data-reveal], .cab-hero-animate {
                opacity: 1 !important;
                transform: none !important;
                animation: none !important;
                transition: none !important;
            }
        }

        /* TOP SPA PROGRESS BAR */
        #cabTopProgress {
            position: fixed;
            top: 0;
            left: 0;
            height: 3px;
            width: 0%;
            z-index: 99999;
            background: linear-gradient(90deg, #0d47a1 0%, #3b82f6 50%, #fbbf24 100%);
            box-shadow: 0 0 10px rgba(13, 71, 161, .55);
            opacity: 0;
            pointer-events: none;
            transition: width .25s ease, opacity .25s ease;
        }

        /* WELCOME INTRO SPLASH (AIRY BLUE-WHITE-GOLD TRANSLUCENT) */
        .cab-welcome-splash {
            position: fixed;
            inset: 0;
            z-index: 10000;
            display: none;
            align-items: center;
            justify-content: center;
            padding: 24px;
            background:
                radial-gradient(circle at 18% 22%, rgba(251, 191, 36, .26), transparent 48%),
                radial-gradient(circle at 82% 78%, rgba(13, 71, 161, .28), transparent 50%),
                linear-gradient(135deg, rgba(255, 255, 255, .42) 0%, rgba(239, 246, 255, .36) 50%, rgba(254, 243, 199, .34) 100%);
            backdrop-filter: blur(6px);
            -webkit-backdrop-filter: blur(6px);
            opacity: 0;
            transition: opacity .45s ease;
            cursor: pointer;
        }

        .cab-welcome-splash.show {
            display: flex;
            opacity: 1;
        }

        .cab-welcome-splash.hiding {
            opacity: 0;
            pointer-events: none;
        }

        .cab-welcome-card {
            position: relative;
            width: min(540px, 100%);
            padding: 38px 34px 32px;
            border-radius: 26px;
            background: linear-gradient(145deg, rgba(255, 255, 255, .86), rgba(248, 250, 252, .78));
            backdrop-filter: blur(18px);
            -webkit-backdrop-filter: blur(18px);
            border: 1.5px solid rgba(255, 255, 255, .95);
            box-shadow:
                0 24px 60px rgba(10, 47, 108, .18),
                0 0 0 1px rgba(251, 191, 36, .32);
            text-align: center;
            color: #0a2f6c;
            cursor: default;
            overflow: hidden;
            animation: cabFadeUp .55s cubic-bezier(.22, 1, .36, 1) both;
        }

        .cab-welcome-card::before {
            content: "";
            position: absolute;
            inset: 0 0 auto 0;
            height: 5px;
            background: linear-gradient(90deg, #0a2f6c 0%, #0d47a1 50%, #fbbf24 100%);
        }

        .cab-welcome-logo {
            width: 72px;
            height: 72px;
            margin: 0 auto 16px;
            padding: 9px;
            border-radius: 18px;
            background: #fff;
            border: 1px solid #e2e8f0;
            box-shadow: 0 10px 24px rgba(10, 47, 108, .12);
            object-fit: contain;
        }

        .cab-welcome-eyebrow {
            font-family: 'Playfair Display', Georgia, serif;
            font-style: italic;
            font-size: 21px;
            color: #d97706;
            margin-bottom: 6px;
            display: block;
        }

        .cab-welcome-title {
            margin: 0 0 10px;
            font-size: clamp(23px, 4vw, 32px);
            font-weight: 800;
            line-height: 1.2;
            color: #0a2f6c;
            letter-spacing: -.5px;
        }

        .cab-welcome-sub {
            margin: 0 0 20px;
            font-size: 11px;
            font-weight: 800;
            letter-spacing: 2px;
            text-transform: uppercase;
            color: #0d47a1;
        }

        .cab-welcome-hint {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 7px 16px;
            border-radius: 999px;
            background: rgba(10, 47, 108, .07);
            color: #475569;
            font-size: 11px;
            font-weight: 600;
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

<div id="cabTopProgress" aria-hidden="true"></div>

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
                Login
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

<?php
$cabStoryList = isset($story) && is_array($story) ? $story : null;
if ($cabStoryList === null && function_exists('get_instance')) {
    $cabCi = &get_instance();
    if (isset($cabCi->db) && $cabCi->db->table_exists('story')) {
        $cabStoryList = $cabCi->db
            ->where('status', 'Aktif')
            ->where('expires_at >', date('Y-m-d H:i:s'))
            ->order_by('created_at', 'DESC')
            ->get('story')
            ->result_array();
    }
}
?>

<?php if (!empty($cabStoryList)) : ?>
<style>
    @keyframes cabStorySpin {
        from { transform: rotate(0deg); }
        to { transform: rotate(360deg); }
    }
    .cab-top-story-wrap {
        position: relative;
        z-index: 45;
        padding: 8px 0;
        background: rgba(248, 250, 252, .86);
        backdrop-filter: blur(8px);
        -webkit-backdrop-filter: blur(8px);
        border-bottom: 1px solid #e2e8f0;
    }
    .cab-top-story-inner {
        width: min(1200px, calc(100% - 36px));
        margin: 0 auto;
    }
    .cab-story-glass {
        display: flex;
        align-items: center;
        gap: 16px;
        padding: 4px 0;
    }
    .cab-story-head {
        display: flex;
        flex-direction: column;
        gap: 2px;
        flex-shrink: 0;
        padding-right: 14px;
        border-right: 1px solid #cbd5e1;
    }
    .cab-story-head-title {
        display: flex;
        align-items: center;
        gap: 7px;
    }
    .cab-story-dot {
        width: 8px;
        height: 8px;
        border-radius: 50%;
        background: #10b981;
        box-shadow: 0 0 0 3px rgba(16, 185, 129, .2);
    }
    .cab-story-head h2 {
        margin: 0;
        color: #0a2f6c;
        font-size: 12px;
        font-weight: 800;
        white-space: nowrap;
    }
    .cab-story-head small {
        color: #64748b;
        font-size: 10px;
        font-weight: 600;
    }
    .cab-story-strip {
        display: flex;
        align-items: center;
        gap: 12px;
        overflow-x: auto;
        padding: 2px 0;
        scrollbar-width: none;
        flex: 1;
    }
    .cab-story-strip::-webkit-scrollbar { display: none; }
    .cab-story-item {
        flex: 0 0 auto;
        width: 66px;
        text-align: center;
        cursor: pointer;
        background: transparent;
        border: 0;
        padding: 0;
        transition: transform .2s ease;
    }
    .cab-story-item:hover { transform: translateY(-2px); }
    .cab-story-ring {
        width: 48px;
        height: 48px;
        margin: 0 auto 4px;
        padding: 2.5px;
        border-radius: 50%;
        position: relative;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    .cab-story-ring::before {
        content: "";
        position: absolute;
        inset: 0;
        border-radius: 50%;
        background: conic-gradient(#fbbf24, #10b981, #0d47a1, #fbbf24);
        animation: cabStorySpin 6s linear infinite;
    }
    .cab-story-ring-inner {
        position: relative;
        z-index: 1;
        width: 100%;
        height: 100%;
        border-radius: 50%;
        padding: 2px;
        background: #fff;
        overflow: hidden;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    .cab-story-ring-inner img,
    .cab-story-ring-inner video {
        width: 100%;
        height: 100%;
        border-radius: 50%;
        object-fit: cover;
        display: block;
    }
    .cab-story-title {
        display: block;
        color: #0a2f6c;
        font-size: 10px;
        font-weight: 700;
        line-height: 1.2;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }
    .cab-story-time {
        display: block;
        color: #64748b;
        font-size: 9px;
        margin-top: 1px;
    }
    @media (max-width: 640px) {
        .cab-story-glass { flex-direction: column; align-items: flex-start; gap: 8px; }
        .cab-story-head { border-right: 0; padding-right: 0; flex-direction: row; align-items: center; justify-content: space-between; width: 100%; }
    }
    .cab-wa-viewer {
        position: fixed;
        inset: 0;
        z-index: 9995;
        background: rgba(6, 20, 48, .92);
        backdrop-filter: blur(10px);
        display: none;
        align-items: center;
        justify-content: center;
        padding: 16px;
    }
    .cab-wa-viewer.open { display: flex; }
    .cab-wa-stage {
        position: relative;
        width: min(420px, 100%);
        height: min(720px, 90vh);
        border-radius: 22px;
        overflow: hidden;
        background: #020617;
        box-shadow: 0 24px 60px rgba(0, 0, 0, .55);
        display: flex;
        flex-direction: column;
        justify-content: space-between;
    }
    .cab-wa-top {
        position: relative;
        z-index: 3;
        padding: 14px 14px 10px;
        background: linear-gradient(180deg, rgba(0, 0, 0, .72), transparent);
    }
    .cab-wa-bars { display: flex; gap: 5px; margin-bottom: 12px; }
    .cab-wa-bar {
        flex: 1;
        height: 3px;
        border-radius: 3px;
        background: rgba(255, 255, 255, .28);
        overflow: hidden;
    }
    .cab-wa-bar-fill { width: 0%; height: 100%; background: #fbbf24; transition: width .1s linear; }
    .cab-wa-header { display: flex; align-items: center; justify-content: space-between; gap: 10px; color: #fff; }
    .cab-wa-author { display: flex; align-items: center; gap: 10px; min-width: 0; }
    .cab-wa-author img { width: 36px; height: 36px; border-radius: 50%; background: #fff; padding: 3px; object-fit: contain; flex-shrink: 0; }
    .cab-wa-author strong { display: block; font-size: 13px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
    .cab-wa-author small { display: block; font-size: 10px; color: rgba(255, 255, 255, .75); }
    .cab-wa-actions { display: flex; align-items: center; gap: 6px; }
    .cab-wa-icon-btn {
        width: 34px; height: 34px; border-radius: 50%; border: 0;
        background: rgba(255, 255, 255, .15); color: #fff;
        display: inline-flex; align-items: center; justify-content: center; cursor: pointer;
    }
    .cab-wa-media { position: absolute; inset: 0; display: flex; align-items: center; justify-content: center; background: #020617; }
    .cab-wa-media img, .cab-wa-media video { width: 100%; height: 100%; object-fit: cover; }
    .cab-wa-tap-prev, .cab-wa-tap-next { position: absolute; top: 72px; bottom: 85px; width: 36%; z-index: 2; cursor: pointer; }
    .cab-wa-tap-prev { left: 0; }
    .cab-wa-tap-next { right: 0; }
    .cab-wa-caption { position: relative; z-index: 3; padding: 26px 18px 18px; background: linear-gradient(0deg, rgba(0, 0, 0, .82), transparent); color: #fff; }
    .cab-wa-caption p { margin: 0; font-size: 13px; line-height: 1.6; color: rgba(255, 255, 255, .92); }
    @media (max-width: 768px) {
        .cab-top-story-inner { width: calc(100% - 32px); }
    }
</style>

<section class="cab-top-story-wrap" aria-label="Story Operasional PT CAB">
    <div class="cab-top-story-inner">
        <div class="cab-story-glass">
            <div class="cab-story-head">
                <div class="cab-story-head-title">
                    <span class="cab-story-dot"></span>
                    <h2>Story <?= html_escape($namaPerusahaan) ?></h2>
                </div>
                <small>24 Jam</small>
            </div>

            <div class="cab-story-strip">
                <?php foreach ($cabStoryList as $idx => $st) :
                    $createdTs = strtotime($st['created_at']);
                    $diffMin = max(1, floor((time() - $createdTs) / 60));
                    $agoLabel = $diffMin < 60 ? $diffMin . 'm lalu' : floor($diffMin / 60) . 'j lalu';
                    $mediaUrl = base_url('assets/uploads/story/' . $st['media']);
                ?>
                    <button type="button" class="cab-story-item" data-story-index="<?= $idx ?>">
                        <span class="cab-story-ring">
                            <span class="cab-story-ring-inner">
                                <?php if (($st['tipe_media'] ?? 'image') === 'video') : ?>
                                    <video src="<?= html_escape($mediaUrl) ?>" muted playsinline></video>
                                <?php else : ?>
                                    <img src="<?= html_escape($mediaUrl) ?>" alt="<?= html_escape($st['judul']) ?>" loading="lazy">
                                <?php endif; ?>
                            </span>
                        </span>
                        <span class="cab-story-title"><?= html_escape($st['judul']) ?></span>
                        <span class="cab-story-time"><?= html_escape($agoLabel) ?></span>
                    </button>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</section>

<div id="cabWaViewer" class="cab-wa-viewer" aria-hidden="true">
    <div class="cab-wa-stage">
        <div class="cab-wa-media" id="cabWaMedia"></div>
        <div class="cab-wa-tap-prev" id="cabWaPrev" title="Sebelumnya"></div>
        <div class="cab-wa-tap-next" id="cabWaNext" title="Selanjutnya"></div>

        <div class="cab-wa-top">
            <div class="cab-wa-bars" id="cabWaBars"></div>
            <div class="cab-wa-header">
                <div class="cab-wa-author">
                    <img src="<?= base_url('assets/images/logo-cab.webp') ?>" alt="PT CAB">
                    <div style="min-width:0;">
                        <strong id="cabWaTitle"></strong>
                        <small id="cabWaMeta"></small>
                    </div>
                </div>
                <div class="cab-wa-actions">
                    <button type="button" class="cab-wa-icon-btn" id="cabWaPause" aria-label="Jeda/Putar">
                        <i class="fa-solid fa-pause"></i>
                    </button>
                    <button type="button" class="cab-wa-icon-btn" id="cabWaClose" aria-label="Tutup">
                        <i class="fa-solid fa-xmark"></i>
                    </button>
                </div>
            </div>
        </div>

        <div class="cab-wa-caption">
            <p id="cabWaCaption"></p>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    var stories = <?= json_encode(array_map(function ($st) {
        $createdTs = strtotime($st['created_at']);
        $expTs = strtotime($st['expires_at']);
        $diffMin = max(1, floor((time() - $createdTs) / 60));
        $ago = $diffMin < 60 ? $diffMin . ' menit lalu' : floor($diffMin / 60) . ' jam lalu';
        $remH = max(0, floor(($expTs - time()) / 3600));
        return [
            'judul' => $st['judul'],
            'caption' => (string) ($st['caption'] ?? ''),
            'url' => base_url('assets/uploads/story/' . $st['media']),
            'tipe' => $st['tipe_media'] ?? 'image',
            'meta' => $ago . ' • Sisa ' . $remH . ' jam'
        ];
    }, $cabStoryList)) ?>;

    var viewer = document.getElementById('cabWaViewer');
    var mediaBox = document.getElementById('cabWaMedia');
    var barsBox = document.getElementById('cabWaBars');
    var titleEl = document.getElementById('cabWaTitle');
    var metaEl = document.getElementById('cabWaMeta');
    var captionEl = document.getElementById('cabWaCaption');
    var pauseBtn = document.getElementById('cabWaPause');
    var closeBtn = document.getElementById('cabWaClose');
    var prevZone = document.getElementById('cabWaPrev');
    var nextZone = document.getElementById('cabWaNext');
    if (!viewer || !stories.length) return;

    var current = 0, paused = false, timer = null, elapsed = 0, duration = 5000;

    function stopTimer() { if (timer) { clearInterval(timer); timer = null; } }

    function closeViewer() {
        stopTimer();
        mediaBox.innerHTML = '';
        viewer.classList.remove('open');
        viewer.setAttribute('aria-hidden', 'true');
        document.body.style.overflow = '';
    }

    function renderBars() {
        barsBox.innerHTML = '';
        stories.forEach(function (_, idx) {
            var b = document.createElement('div');
            b.className = 'cab-wa-bar';
            var f = document.createElement('div');
            f.className = 'cab-wa-bar-fill';
            f.style.width = idx < current ? '100%' : '0%';
            b.appendChild(f);
            barsBox.appendChild(b);
        });
    }

    function showStory(idx) {
        stopTimer();
        if (idx < 0) idx = 0;
        if (idx >= stories.length) { closeViewer(); return; }
        current = idx;
        paused = false;
        elapsed = 0;
        if (pauseBtn) pauseBtn.innerHTML = '<i class="fa-solid fa-pause"></i>';

        var s = stories[current];
        renderBars();
        titleEl.textContent = s.judul;
        metaEl.textContent = s.meta;
        captionEl.textContent = s.caption;
        captionEl.parentElement.style.display = s.caption ? 'block' : 'none';
        mediaBox.innerHTML = '';

        var fills = barsBox.querySelectorAll('.cab-wa-bar-fill');
        var activeFill = fills[current];

        if (s.tipe === 'video') {
            var vid = document.createElement('video');
            vid.src = s.url;
            vid.autoplay = true;
            vid.playsInline = true;
            vid.controls = false;
            vid.addEventListener('timeupdate', function () {
                if (vid.duration && activeFill) {
                    activeFill.style.width = Math.min(100, (vid.currentTime / vid.duration) * 100) + '%';
                }
            });
            vid.addEventListener('ended', function () { showStory(current + 1); });
            mediaBox.appendChild(vid);
        } else {
            var img = document.createElement('img');
            img.src = s.url;
            img.alt = s.judul;
            mediaBox.appendChild(img);
            timer = setInterval(function () {
                if (paused) return;
                elapsed += 80;
                if (activeFill) activeFill.style.width = Math.min(100, (elapsed / duration) * 100) + '%';
                if (elapsed >= duration) showStory(current + 1);
            }, 80);
        }

        viewer.classList.add('open');
        viewer.setAttribute('aria-hidden', 'false');
        document.body.style.overflow = 'hidden';
    }

    document.querySelectorAll('.cab-story-item').forEach(function (btn) {
        btn.addEventListener('click', function () {
            showStory(parseInt(this.getAttribute('data-story-index'), 10) || 0);
        });
    });

    if (prevZone) prevZone.addEventListener('click', function () { showStory(current - 1); });
    if (nextZone) nextZone.addEventListener('click', function () { showStory(current + 1); });
    if (closeBtn) closeBtn.addEventListener('click', closeViewer);
    if (pauseBtn) {
        pauseBtn.addEventListener('click', function () {
            paused = !paused;
            var vid = mediaBox.querySelector('video');
            if (vid) { paused ? vid.pause() : vid.play(); }
            pauseBtn.innerHTML = paused ? '<i class="fa-solid fa-play"></i>' : '<i class="fa-solid fa-pause"></i>';
        });
    }
    viewer.addEventListener('click', function (e) { if (e.target === viewer) closeViewer(); });
    document.addEventListener('keydown', function (e) {
        if (!viewer.classList.contains('open')) return;
        if (e.key === 'Escape') closeViewer();
        if (e.key === 'ArrowRight') showStory(current + 1);
        if (e.key === 'ArrowLeft') showStory(current - 1);
    });
});
</script>
<?php endif; ?>

<div id="cabSpaRoot">
