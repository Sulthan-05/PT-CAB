<?php
defined('BASEPATH') OR exit('No direct script access allowed');

$cabAnggotaFoto = function ($path) {
    $path = trim((string) $path);
    if ($path === '') {
        return '';
    }
    if (preg_match('/^https?:\/\//i', $path)) {
        return $path;
    }
    return base_url('assets/uploads/anggota_struktur/' . ltrim($path, '/'));
};

$cabNamaPerusahaan = !empty($profil['nama_perusahaan'])
    ? $profil['nama_perusahaan']
    : 'PT Citra Abadi Bermartabat';

$byLevel = [1 => [], 2 => [], 3 => []];
$divisiSet = [];
if (!empty($anggota)) {
    foreach ($anggota as $row) {
        $lvl = (int) ($row['level'] ?? 1);
        if (!isset($byLevel[$lvl])) $lvl = 1;
        $byLevel[$lvl][] = $row;
        $div = trim((string) ($row['divisi'] ?? ''));
        if ($div !== '') {
            $divisiSet[$div] = true;
        }
    }
}
$divisiList = array_keys($divisiSet);
?>

<style>
    .cab-struktur-page {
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

    .cab-struktur-hero { padding: 76px 24px 82px; }
    .cab-struktur-hero::after {
        content: "";
        position: absolute;
        inset: auto 0 0;
        height: 5px;
        background: linear-gradient(90deg, #F59E0B, #FBBF24 45%, transparent);
    }

    .cab-struktur-container {
        width: min(1200px, calc(100% - 48px));
        margin: 0 auto;
        position: relative;
        z-index: 1;
    }

    .cab-struktur-eyebrow {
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
    .cab-struktur-eyebrow::before { content: ""; width: 28px; height: 2px; background: #fbbf24; }
    .cab-struktur-hero h1 {
        max-width: 760px;
        margin: 0 0 16px;
        color: #fff;
        font-size: clamp(30px, 4.5vw, 48px);
        font-weight: 800;
        line-height: 1.15;
        letter-spacing: -1px;
    }
    .cab-struktur-hero p {
        max-width: 680px;
        margin: 0;
        color: rgba(255,255,255,.86);
        font-size: 14px;
        line-height: 1.85;
    }

    .cab-struktur-toolbar {
        margin: -32px auto 38px;
        padding: 16px 22px;
        background: #fff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        box-shadow: 0 12px 32px rgba(10,47,108,.08);
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 14px;
        flex-wrap: wrap;
        position: relative;
        z-index: 2;
    }
    .cab-view-tabs {
        display: flex;
        gap: 8px;
        flex-wrap: wrap;
    }
    .cab-view-tab {
        padding: 9px 16px;
        border-radius: 999px;
        border: 1px solid #cbd5e1;
        background: #f8fafc;
        color: #334155;
        font-size: 12px;
        font-weight: 700;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 7px;
        transition: all .2s ease;
    }
    .cab-view-tab.active {
        background: #0a2f6c;
        border-color: #0a2f6c;
        color: #fff;
    }

    /* BAGAN ORGANISASI */
    .cab-org-chart {
        background: rgba(255,255,255,.94);
        border: 1px solid #e2e8f0;
        border-radius: 22px;
        padding: 36px 26px;
        box-shadow: 0 12px 34px rgba(10,47,108,.06);
    }
    .cab-org-tier {
        position: relative;
        padding-bottom: 34px;
        margin-bottom: 30px;
    }
    .cab-org-tier:last-child {
        padding-bottom: 0;
        margin-bottom: 0;
    }
    .cab-org-tier:not(:last-child)::after {
        content: "";
        position: absolute;
        left: 50%;
        bottom: 0;
        width: 2px;
        height: 30px;
        background: linear-gradient(180deg, #0d47a1, #fbbf24);
        transform: translateX(-50%);
    }
    .cab-tier-label {
        display: table;
        margin: 0 auto 20px;
        padding: 6px 16px;
        border-radius: 999px;
        background: #eff6ff;
        border: 1px solid #bfdbfe;
        color: #0a2f6c;
        font-size: 11px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 1px;
    }
    .cab-org-row {
        display: flex;
        justify-content: center;
        flex-wrap: wrap;
        gap: 22px;
    }
    .cab-org-node {
        width: 270px;
        background: #fff;
        border: 1.5px solid #e2e8f0;
        border-radius: 18px;
        padding: 22px 18px 20px;
        text-align: center;
        box-shadow: 0 10px 26px rgba(10,47,108,.06);
        cursor: pointer;
        transition: transform .22s ease, box-shadow .22s ease, border-color .22s ease;
    }
    .cab-org-node.tier-1 {
        border-color: #fbbf24;
        background: linear-gradient(180deg, #fffbeb 0%, #fff 40%);
        width: 300px;
    }
    .cab-org-node:hover {
        transform: translateY(-4px);
        border-color: #0d47a1;
        box-shadow: 0 18px 38px rgba(10,47,108,.12);
    }
    .cab-org-avatar {
        width: 88px;
        height: 88px;
        border-radius: 50%;
        margin: 0 auto 12px;
        overflow: hidden;
        border: 3px solid #0a2f6c;
        background: linear-gradient(135deg, #0a2f6c, #0d47a1);
        display: flex;
        align-items: center;
        justify-content: center;
        color: #fcd34d;
        font-size: 32px;
    }
    .cab-org-avatar img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        object-position: top center;
    }
    .cab-org-role {
        display: inline-block;
        padding: 4px 12px;
        border-radius: 999px;
        background: #fef3c7;
        color: #92400e;
        font-size: 11px;
        font-weight: 800;
        margin-bottom: 8px;
    }
    .cab-org-node h3 {
        margin: 0 0 6px;
        color: #0a2f6c;
        font-size: 18px;
        font-weight: 800;
    }
    .cab-org-divisi {
        font-size: 11px;
        font-weight: 700;
        color: #0d47a1;
        margin-bottom: 6px;
    }
    .cab-org-parent {
        font-size: 11px;
        color: #64748b;
    }

    /* GRID DAFTAR PENGURUS */
    .cab-struktur-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(290px, 1fr));
        gap: 28px;
    }
    .cab-member-card {
        background: #fff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        overflow: hidden;
        box-shadow: 0 10px 28px rgba(10,47,108,.05);
        transition: transform .25s ease, box-shadow .25s ease, border-color .25s ease;
        display: flex;
        flex-direction: column;
        cursor: pointer;
    }
    .cab-member-card:hover {
        transform: translateY(-5px);
        border-color: #f4d994;
        box-shadow: 0 20px 42px rgba(10,47,108,.11);
    }
    .cab-member-photo {
        position: relative;
        height: 290px;
        background: linear-gradient(135deg, #0a2f6c, #0d47a1);
        overflow: hidden;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    .cab-member-photo img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        object-position: top center;
        display: block;
    }
    .cab-member-placeholder {
        width: 96px;
        height: 96px;
        border-radius: 50%;
        background: rgba(255,255,255,.12);
        border: 2px solid rgba(251,191,36,.6);
        display: flex;
        align-items: center;
        justify-content: center;
        color: #fcd34d;
        font-size: 38px;
    }
    .cab-member-body {
        padding: 24px 24px 26px;
        flex: 1;
        display: flex;
        flex-direction: column;
    }
    .cab-member-role {
        display: inline-block;
        align-self: flex-start;
        margin-bottom: 10px;
        padding: 5px 12px;
        border-radius: 999px;
        background: #fef3c7;
        color: #92400e;
        font-size: 11px;
        font-weight: 800;
    }
    .cab-member-body h3 { margin: 0 0 8px; color: #0a2f6c; font-size: 20px; font-weight: 800; }
    .cab-member-body p { margin: 0; color: #64748b; font-size: 13px; line-height: 1.75; }

    .cab-cta-banner {
        margin-top: 60px;
        padding: 42px 40px;
        border-radius: 20px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 24px;
        flex-wrap: wrap;
        border-bottom: 5px solid #fbbf24;
    }
    .cab-cta-banner h3 { margin: 0 0 8px; color: #fff; font-size: 24px; font-weight: 800; }
    .cab-cta-banner p { margin: 0; max-width: 620px; color: rgba(255,255,255,.84); font-size: 13px; line-height: 1.75; }
    .cab-cta-actions { display: flex; align-items: center; gap: 12px; flex-wrap: wrap; }
    .cab-cta-btn {
        display: inline-flex; align-items: center; gap: 10px; padding: 13px 22px;
        border-radius: 10px; background: #fbbf24; color: #0a2f6c; font-size: 13px; font-weight: 800; text-decoration: none;
    }
    .cab-cta-btn-outline {
        display: inline-flex; align-items: center; gap: 10px; padding: 12px 20px;
        border-radius: 10px; border: 1px solid rgba(255,255,255,.4); color: #fff; font-size: 13px; font-weight: 700; text-decoration: none;
    }

    @media (max-width: 768px) {
        .cab-struktur-container { width: calc(100% - 32px); }
        .cab-struktur-hero { padding: 58px 0 70px; }
        .cab-org-chart { padding: 24px 16px; }
        .cab-org-node, .cab-org-node.tier-1 { width: 100%; }
        .cab-struktur-grid { grid-template-columns: 1fr; }
        .cab-cta-banner { padding: 28px 24px; }
    }
</style>

<main class="cab-struktur-page cab-rice-surface">
    <section class="cab-batik-banner cab-struktur-hero">
        <div class="cab-struktur-container cab-hero-animate">
            <span class="cab-struktur-eyebrow">Tata Kelola &amp; Kepemimpinan</span>
            <h1>Jajaran Struktur Organisasi</h1>
            <p>
                Mengenal pimpinan dan jajaran manajemen yang memimpin operasional serta menjaga
                standar mutu <?= html_escape($cabNamaPerusahaan) ?>.
            </p>
        </div>
    </section>

    <div class="cab-struktur-container">
        <div class="cab-struktur-toolbar" data-reveal>
            <div class="cab-view-tabs">
                <button type="button" class="cab-view-tab active" data-view="bagan">
                    <i class="fa-solid fa-sitemap"></i> Bagan Organisasi
                </button>
                <button type="button" class="cab-view-tab" data-view="daftar">
                    <i class="fa-solid fa-id-card"></i> Daftar Pengurus
                </button>
            </div>

            <?php if (!empty($divisiList)) : ?>
                <select id="cabPublicDivisiFilter"
                        style="height:40px;padding:0 14px;border:1px solid #cbd5e1;border-radius:10px;background:#fff;color:#0a2f6c;font-size:12px;font-weight:700;outline:none;">
                    <option value="">Semua Divisi</option>
                    <?php foreach ($divisiList as $div) : ?>
                        <option value="<?= html_escape($div) ?>"><?= html_escape($div) ?></option>
                    <?php endforeach; ?>
                </select>
            <?php endif; ?>
        </div>

        <?php if (!empty($anggota)) : ?>
            <!-- VIEW 1: BAGAN ORGANISASI -->
            <section id="cabViewBagan" class="cab-org-chart" data-reveal>
                <?php
                $tierLabels = [
                    1 => 'Pimpinan Utama / Direksi',
                    2 => 'Manajer & Kepala Divisi',
                    3 => 'Koordinator & Tim Operasional'
                ];
                foreach ($byLevel as $lvl => $rows) :
                    if (empty($rows)) continue;
                ?>
                    <div class="cab-org-tier">
                        <span class="cab-tier-label"><?= html_escape($tierLabels[$lvl]) ?></span>
                        <div class="cab-org-row">
                            <?php foreach ($rows as $person) :
                                $fotoUrl = $cabAnggotaFoto($person['foto'] ?? '');
                            ?>
                                <article class="cab-org-node tier-<?= $lvl ?> cab-struktur-clickable"
                                         data-nama="<?= html_escape($person['nama']) ?>"
                                         data-jabatan="<?= html_escape($person['jabatan']) ?>"
                                         data-divisi="<?= html_escape($person['divisi'] ?? 'Direksi') ?>"
                                         data-atasan="<?= html_escape($person['nama_atasan'] ?? '') ?>"
                                         data-foto="<?= html_escape($fotoUrl) ?>"
                                         data-desc="<?= html_escape($person['deskripsi'] ?? '') ?>">
                                    <div class="cab-org-avatar">
                                        <?php if ($fotoUrl !== '') : ?>
                                            <img src="<?= html_escape($fotoUrl) ?>" alt="<?= html_escape($person['nama']) ?>" loading="lazy">
                                        <?php else : ?>
                                            <i class="fa-solid fa-user-tie"></i>
                                        <?php endif; ?>
                                    </div>
                                    <span class="cab-org-role"><?= html_escape($person['jabatan']) ?></span>
                                    <h3><?= html_escape($person['nama']) ?></h3>
                                    <?php if (!empty($person['divisi'])) : ?>
                                        <div class="cab-org-divisi"><?= html_escape($person['divisi']) ?></div>
                                    <?php endif; ?>
                                    <?php if (!empty($person['nama_atasan'])) : ?>
                                        <div class="cab-org-parent">
                                            Melapor ke: <strong><?= html_escape($person['nama_atasan']) ?></strong>
                                        </div>
                                    <?php endif; ?>
                                </article>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </section>

            <!-- VIEW 2: DAFTAR PENGURUS -->
            <section id="cabViewDaftar" style="display:none;">
                <div class="cab-struktur-grid" id="cabStrukturGrid">
                    <?php foreach ($anggota as $idx => $person) :
                        $fotoUrl = $cabAnggotaFoto($person['foto'] ?? '');
                    ?>
                        <article class="cab-member-card cab-struktur-clickable"
                                 data-nama="<?= html_escape($person['nama']) ?>"
                                 data-jabatan="<?= html_escape($person['jabatan']) ?>"
                                 data-divisi="<?= html_escape($person['divisi'] ?? 'Direksi') ?>"
                                 data-atasan="<?= html_escape($person['nama_atasan'] ?? '') ?>"
                                 data-foto="<?= html_escape($fotoUrl) ?>"
                                 data-desc="<?= html_escape($person['deskripsi'] ?? '') ?>">
                            <div class="cab-member-photo">
                                <?php if ($fotoUrl !== '') : ?>
                                    <img src="<?= html_escape($fotoUrl) ?>" alt="<?= html_escape($person['nama']) ?>" loading="lazy">
                                <?php else : ?>
                                    <div class="cab-member-placeholder">
                                        <i class="fa-solid fa-user-tie"></i>
                                    </div>
                                <?php endif; ?>
                            </div>

                            <div class="cab-member-body">
                                <span class="cab-member-role"><?= html_escape($person['jabatan']) ?></span>
                                <h3><?= html_escape($person['nama']) ?></h3>
                                <?php if (!empty($person['divisi'])) : ?>
                                    <div class="cab-org-divisi" style="margin-bottom:8px;">
                                        <i class="fa-solid fa-building-user me-1"></i>
                                        <?= html_escape($person['divisi']) ?>
                                    </div>
                                <?php endif; ?>
                                <?php if (!empty($person['deskripsi'])) : ?>
                                    <p><?= nl2br(html_escape($person['deskripsi'])) ?></p>
                                <?php endif; ?>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>
            </section>
        <?php else : ?>
            <div class="cab-empty-state" style="padding:64px 24px;text-align:center;background:#fff;border:1px dashed #cbd5e1;border-radius:18px;">
                <i class="fa-solid fa-users" style="font-size:42px;color:#94a3b8;margin-bottom:14px;"></i>
                <h3 style="margin:0 0 8px;color:#0a2f6c;font-size:18px;font-weight:800;">Data Struktur Belum Tersedia</h3>
                <p style="margin:0;color:#64748b;font-size:13px;">Informasi jajaran struktur organisasi akan segera diperbarui.</p>
            </div>
        <?php endif; ?>

        <section class="cab-batik-banner cab-cta-banner" data-reveal>
            <div>
                <h3>Kenali Perusahaan Kami Lebih Dekat</h3>
                <p>
                    Pelajari visi, misi, dan komitmen kami dalam menghadirkan produk beras berkualitas
                    untuk masyarakat Indonesia.
                </p>
            </div>
            <div class="cab-cta-actions">
                <a href="<?= base_url('tentang-kami') ?>" class="cab-cta-btn">
                    Tentang Kami
                    <i class="fa-solid fa-arrow-right"></i>
                </a>
                <a href="<?= base_url('kontak-kami') ?>" class="cab-cta-btn-outline">
                    Kontak Kami
                </a>
            </div>
        </section>
    </div>
</main>

<script>
document.addEventListener('DOMContentLoaded', function () {
    var tabs = document.querySelectorAll('.cab-view-tab');
    var viewBagan = document.getElementById('cabViewBagan');
    var viewDaftar = document.getElementById('cabViewDaftar');
    var divFilter = document.getElementById('cabPublicDivisiFilter');

    tabs.forEach(function (tab) {
        tab.addEventListener('click', function () {
            var target = this.getAttribute('data-view');
            tabs.forEach(function (t) { t.classList.toggle('active', t === tab); });
            if (viewBagan) viewBagan.style.display = target === 'bagan' ? 'block' : 'none';
            if (viewDaftar) viewDaftar.style.display = target === 'daftar' ? 'block' : 'none';
        });
    });

    if (divFilter) {
        divFilter.addEventListener('change', function () {
            var val = this.value;
            document.querySelectorAll('.cab-struktur-clickable').forEach(function (el) {
                var match = !val || el.getAttribute('data-divisi') === val;
                el.style.display = match ? '' : 'none';
            });
        });
    }

    document.addEventListener('click', function (e) {
        var card = e.target.closest('.cab-struktur-clickable');
        if (!card || !window.CABUI) return;
        var foto = card.getAttribute('data-foto') || '';
        var nama = card.getAttribute('data-nama') || '';
        var jabatan = card.getAttribute('data-jabatan') || '';
        var divisi = card.getAttribute('data-divisi') || '';
        var atasan = card.getAttribute('data-atasan') || '';
        var desc = card.getAttribute('data-desc') || '';

        var wrap = document.createElement('div');
        wrap.innerHTML =
            '<div style="height:260px;background:linear-gradient(135deg,#0a2f6c,#0d47a1);display:flex;align-items:center;justify-content:center;overflow:hidden;">' +
                (foto
                    ? '<img src="' + foto.replace(/"/g, '&quot;') + '" style="width:100%;height:100%;object-fit:cover;object-position:top center;display:block;">'
                    : '<div style="width:96px;height:96px;border-radius:50%;background:rgba(255,255,255,.12);border:2px solid rgba(251,191,36,.6);display:flex;align-items:center;justify-content:center;color:#fcd34d;font-size:38px;"><i class="fa-solid fa-user-tie"></i></div>') +
            '</div>' +
            '<div style="padding:26px 28px;">' +
                '<div style="display:flex;gap:8px;flex-wrap:wrap;margin-bottom:10px;">' +
                    '<span class="js-jabatan" style="padding:5px 12px;border-radius:999px;background:#fef3c7;color:#92400e;font-size:11px;font-weight:800;"></span>' +
                    (divisi ? '<span class="js-divisi" style="padding:5px 12px;border-radius:999px;background:#eff6ff;color:#0a2f6c;font-size:11px;font-weight:800;"></span>' : '') +
                '</div>' +
                '<h3 style="margin:0 0 8px;color:#0a2f6c;font-size:22px;font-weight:800;"></h3>' +
                (atasan ? '<div class="js-atasan" style="font-size:12px;color:#64748b;margin-bottom:12px;"></div>' : '') +
                '<p style="margin:0;color:#475569;font-size:14px;line-height:1.85;white-space:pre-line;"></p>' +
            '</div>';
        wrap.querySelector('.js-jabatan').textContent = jabatan;
        if (divisi) wrap.querySelector('.js-divisi').textContent = divisi;
        wrap.querySelector('h3').textContent = nama;
        if (atasan) wrap.querySelector('.js-atasan').textContent = 'Melapor ke: ' + atasan;
        wrap.querySelector('p').textContent = desc || 'Anggota jajaran manajemen PT Citra Abadi Bermartabat.';
        window.CABUI.openModal(wrap.innerHTML);
    });
});
</script>
