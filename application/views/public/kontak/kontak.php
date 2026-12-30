<?php
defined('BASEPATH') OR exit('No direct script access allowed');

$cabAlamat = !empty($profil['alamat'])
    ? $profil['alamat']
    : (!empty($footer['alamat']) ? $footer['alamat'] : 'Jl. Derpoyudo, Gedong, Kec. Karanganyar, Kabupaten Karanganyar, Jawa Tengah 57716');

$cabTelepon = !empty($profil['nomor_telepon'])
    ? $profil['nomor_telepon']
    : (!empty($footer['telepon']) ? $footer['telepon'] : '0812-2908-0618');

$cabEmail = !empty($profil['email'])
    ? $profil['email']
    : (!empty($footer['email']) ? $footer['email'] : 'citraabadibermartabat@gmail.com');

$cabMapEmbed = !empty($footer['lokasi_map']) ? trim((string) $footer['lokasi_map']) : '';
?>

<style>
    .cab-kontak-page {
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

    .cab-kontak-hero {
        padding: 76px 24px 82px;
    }

    .cab-kontak-hero::after {
        content: "";
        position: absolute;
        inset: auto 0 0;
        height: 5px;
        background: linear-gradient(90deg, #F59E0B, #FBBF24 45%, transparent);
    }

    .cab-kontak-container {
        width: min(1200px, calc(100% - 48px));
        margin: 0 auto;
        position: relative;
        z-index: 1;
    }

    .cab-kontak-eyebrow {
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

    .cab-kontak-eyebrow::before {
        content: "";
        width: 28px;
        height: 2px;
        background: #fbbf24;
    }

    .cab-kontak-hero h1 {
        max-width: 760px;
        margin: 0 0 16px;
        color: #fff;
        font-size: clamp(30px, 4.5vw, 48px);
        font-weight: 800;
        line-height: 1.15;
        letter-spacing: -1px;
    }

    .cab-kontak-hero p {
        max-width: 680px;
        margin: 0;
        color: rgba(255,255,255,.84);
        font-size: 14px;
        line-height: 1.85;
    }

    /* PLATFORM KONTAK GRID */
    .cab-platform-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
        gap: 20px;
        margin: -34px 0 46px;
        position: relative;
        z-index: 2;
    }

    .cab-platform-card {
        display: flex;
        flex-direction: column;
        background: #fff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 22px;
        box-shadow: 0 12px 30px rgba(10,47,108,.07);
        text-decoration: none;
        transition: transform .2s ease, border-color .2s ease, box-shadow .2s ease;
    }

    .cab-platform-card:hover {
        transform: translateY(-4px);
        border-color: #fbbf24;
        box-shadow: 0 18px 36px rgba(10,47,108,.12);
    }

    .cab-platform-head {
        display: flex;
        align-items: center;
        gap: 14px;
        margin-bottom: 12px;
    }

    .cab-platform-icon {
        width: 48px;
        height: 48px;
        border-radius: 12px;
        background: linear-gradient(135deg, #0a2f6c, #0d47a1);
        color: #fbbf24 !important;
        display: inline-flex !important;
        align-items: center;
        justify-content: center;
        font-size: 22px;
        flex-shrink: 0;
        box-shadow: 0 6px 14px rgba(10, 47, 108, .18);
    }

    .cab-platform-icon i {
        color: #fbbf24 !important;
        line-height: 1;
    }

    .cab-platform-head strong {
        display: block;
        color: #0a2f6c;
        font-size: 15px;
        font-weight: 800;
    }

    .cab-platform-head div > span {
        display: block;
        color: #0d47a1;
        font-size: 12px;
        font-weight: 600;
        word-break: break-word;
    }

    .cab-platform-desc {
        margin: 0;
        color: #64748b;
        font-size: 12px;
        line-height: 1.65;
    }

    /* MAIN 2-COLUMN LAYOUT */
    .cab-kontak-layout {
        display: grid;
        grid-template-columns: 1fr 1.15fr;
        gap: 32px;
        align-items: start;
    }

    .cab-kontak-box {
        background: #fff;
        border: 1px solid #e2e8f0;
        border-radius: 18px;
        padding: 30px;
        box-shadow: 0 10px 28px rgba(15,23,42,.04);
        margin-bottom: 24px;
    }

    .cab-kontak-box h2 {
        margin: 0 0 8px;
        color: #0a2f6c;
        font-size: 20px;
        font-weight: 800;
    }

    .cab-kontak-box .cab-box-sub {
        margin: 0 0 22px;
        color: #64748b;
        font-size: 13px;
        line-height: 1.65;
    }

    .cab-office-list {
        display: flex;
        flex-direction: column;
        gap: 18px;
        margin: 0;
        padding: 0;
        list-style: none;
    }

    .cab-office-list li {
        display: flex;
        align-items: flex-start;
        gap: 14px;
    }

    .cab-office-icon {
        width: 40px;
        height: 40px;
        border-radius: 10px;
        background: #eff6ff;
        color: #0a2f6c;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 16px;
        flex-shrink: 0;
    }

    .cab-office-list strong {
        display: block;
        color: #0a2f6c;
        font-size: 12px;
        font-weight: 800;
        margin-bottom: 3px;
    }

    .cab-office-list span,
    .cab-office-list a {
        color: #475569;
        font-size: 13px;
        line-height: 1.65;
        text-decoration: none;
    }

    .cab-office-list a:hover {
        color: #0d47a1;
    }

    .cab-hours-table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 8px;
    }

    .cab-hours-table td {
        padding: 9px 0;
        border-bottom: 1px solid #f1f5f9;
        font-size: 13px;
        color: #475569;
    }

    .cab-hours-table tr:last-child td {
        border-bottom: 0;
    }

    .cab-hours-table td:first-child {
        font-weight: 700;
        color: #0a2f6c;
        text-transform: capitalize;
    }

    .cab-hours-table td:last-child {
        text-align: right;
        font-weight: 600;
    }

    .cab-map-frame {
        width: 100%;
        height: 260px;
        border: 0;
        border-radius: 14px;
        display: block;
    }

    /* FORM KONTAK */
    .cab-form-group {
        margin-bottom: 18px;
    }

    .cab-form-row {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 16px;
    }

    .cab-form-label {
        display: block;
        margin-bottom: 7px;
        color: #0a2f6c;
        font-size: 12px;
        font-weight: 800;
    }

    .cab-form-control {
        width: 100%;
        padding: 12px 14px;
        border: 1px solid #cbd5e1;
        border-radius: 10px;
        font-size: 13px;
        color: #1e293b;
        background: #fff;
        outline: none;
        transition: border-color .2s ease, box-shadow .2s ease;
    }

    .cab-form-control:focus {
        border-color: #0d47a1;
        box-shadow: 0 0 0 3px rgba(13,71,161,.12);
    }

    textarea.cab-form-control {
        min-height: 130px;
        resize: vertical;
    }

    .cab-privacy-check {
        display: flex;
        align-items: flex-start;
        gap: 10px;
        margin: 18px 0 22px;
        font-size: 12px;
        color: #475569;
        line-height: 1.6;
        cursor: pointer;
    }

    .cab-privacy-check input {
        margin-top: 3px;
        flex-shrink: 0;
    }

    .cab-submit-btn {
        width: 100%;
        min-height: 48px;
        border: 0;
        border-radius: 10px;
        background: #0a2f6c;
        color: #fff;
        font-size: 13px;
        font-weight: 800;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
        cursor: pointer;
        transition: background .2s ease, transform .2s ease;
    }

    .cab-submit-btn:hover {
        background: #0d47a1;
        transform: translateY(-1px);
    }

    .cab-alert {
        padding: 14px 16px;
        border-radius: 10px;
        margin-bottom: 20px;
        font-size: 13px;
        line-height: 1.6;
    }

    .cab-alert-success {
        background: #ecfdf5;
        border: 1px solid #a7f3d0;
        color: #065f46;
    }

    .cab-alert-danger {
        background: #fef2f2;
        border: 1px solid #fecaca;
        color: #991b1b;
    }

    @media (max-width: 960px) {
        .cab-kontak-layout {
            grid-template-columns: 1fr;
        }
    }

    @media (max-width: 768px) {
        .cab-kontak-container {
            width: calc(100% - 32px);
        }

        .cab-kontak-hero {
            padding: 58px 0 70px;
        }

        .cab-form-row {
            grid-template-columns: 1fr;
        }

        .cab-kontak-box {
            padding: 22px 20px;
        }
    }
</style>

<main class="cab-kontak-page cab-rice-surface">
    <section class="cab-batik-banner cab-kontak-hero">
        <div class="cab-kontak-container cab-hero-animate">
            <span class="cab-kontak-eyebrow">Hubungi Kami</span>
            <h1>Kontak &amp; Layanan Pelanggan</h1>
            <p>
                Kami siap melayani pertanyaan seputar produk beras, kerja sama kemitraan, pengadaan
                grosir maupun retail, serta informasi perusahaan lainnya.
            </p>
        </div>
    </section>

    <div class="cab-kontak-container">
        <?php if (!empty($kontak_list)) : ?>
            <div class="cab-platform-grid">
                <?php foreach ($kontak_list as $idx => $k) :
                    $ikon = !empty($k['ikon']) ? $k['ikon'] : 'fa-solid fa-link';
                    $url = trim((string) ($k['url'] ?? ''));
                ?>
                    <a href="<?= $url !== '' ? html_escape($url) : '#form-kontak' ?>"
                       <?= $url !== '' ? 'target="_blank" rel="noopener noreferrer"' : '' ?>
                       data-reveal
                       data-delay="<?= min($idx * 60, 300) ?>"
                       class="cab-platform-card">
                        <div class="cab-platform-head">
                            <span class="cab-platform-icon">
                                <i class="<?= html_escape($ikon) ?>"></i>
                            </span>
                            <div>
                                <strong><?= html_escape($k['nama_platform']) ?></strong>
                                <span><?= html_escape($k['nama_akun']) ?></span>
                            </div>
                        </div>
                        <?php if (!empty($k['informasi'])) : ?>
                            <p class="cab-platform-desc">
                                <?= html_escape($k['informasi']) ?>
                            </p>
                        <?php endif; ?>
                    </a>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <div class="cab-kontak-layout" style="<?= empty($kontak_list) ? 'margin-top: 42px;' : '' ?>">
            <div data-reveal>
                <div class="cab-kontak-box">
                    <h2>Informasi Kantor &amp; Pabrik</h2>
                    <p class="cab-box-sub">
                        Kunjungi atau hubungi kantor pusat kami secara langsung melalui detail berikut.
                    </p>

                    <ul class="cab-office-list">
                        <li>
                            <span class="cab-office-icon">
                                <i class="fa-solid fa-location-dot"></i>
                            </span>
                            <div style="flex:1;">
                                <strong>Alamat</strong>
                                <span><?= html_escape($cabAlamat) ?></span>
                            </div>
                        </li>
                        <li>
                            <span class="cab-office-icon">
                                <i class="fa-solid fa-phone"></i>
                            </span>
                            <div style="flex:1;">
                                <strong>Telepon / WhatsApp</strong>
                                <a href="tel:<?= html_escape(preg_replace('/[^0-9+]/', '', $cabTelepon)) ?>">
                                    <?= html_escape($cabTelepon) ?>
                                </a>
                                <button type="button"
                                        class="cab-copy-btn"
                                        data-copy="<?= html_escape($cabTelepon) ?>"
                                        style="margin-left:8px;border:1px solid #cbd5e1;background:#f8fafc;color:#0a2f6c;border-radius:6px;padding:2px 8px;font-size:11px;font-weight:700;cursor:pointer;">
                                    <i class="fa-regular fa-copy"></i> Salin
                                </button>
                            </div>
                        </li>
                        <li>
                            <span class="cab-office-icon">
                                <i class="fa-solid fa-envelope"></i>
                            </span>
                            <div style="flex:1;">
                                <strong>Email Resmi</strong>
                                <a href="mailto:<?= html_escape($cabEmail) ?>">
                                    <?= html_escape($cabEmail) ?>
                                </a>
                                <button type="button"
                                        class="cab-copy-btn"
                                        data-copy="<?= html_escape($cabEmail) ?>"
                                        style="margin-left:8px;border:1px solid #cbd5e1;background:#f8fafc;color:#0a2f6c;border-radius:6px;padding:2px 8px;font-size:11px;font-weight:700;cursor:pointer;">
                                    <i class="fa-regular fa-copy"></i> Salin
                                </button>
                            </div>
                        </li>
                    </ul>
                </div>

                <?php if (!empty($jam_operasional)) : ?>
                    <div class="cab-kontak-box">
                        <h2>Jam Operasional</h2>
                        <table class="cab-hours-table">
                            <?php foreach ($jam_operasional as $jam) : ?>
                                <tr>
                                    <td><?= html_escape($jam['hari_enum']) ?></td>
                                    <td>
                                        <?php if (!empty($jam['jam_buka']) && !empty($jam['jam_tutup'])) : ?>
                                            <?= html_escape(substr($jam['jam_buka'], 0, 5)) ?> - <?= html_escape(substr($jam['jam_tutup'], 0, 5)) ?> WIB
                                        <?php else : ?>
                                            Tutup
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </table>
                    </div>
                <?php endif; ?>

                <?php if ($cabMapEmbed !== '') : ?>
                    <div class="cab-kontak-box" style="padding: 16px;">
                        <iframe src="<?= html_escape($cabMapEmbed) ?>"
                                class="cab-map-frame"
                                allowfullscreen=""
                                loading="lazy"
                                referrerpolicy="no-referrer-when-downgrade"
                                title="Peta Lokasi PT Citra Abadi Bermartabat"></iframe>
                    </div>
                <?php endif; ?>
            </div>

            <div id="form-kontak" class="cab-kontak-box">
                <h2>Kirim Pesan Kepada Kami</h2>
                <p class="cab-box-sub">
                    Isi formulir di bawah ini, pesan Anda akan langsung masuk ke sistem kami untuk segera ditindaklanjuti.
                </p>

                <?php if ($this->session->flashdata('sukses_kontak')) : ?>
                    <div class="cab-alert cab-alert-success">
                        <i class="fa-solid fa-circle-check me-1"></i>
                        <?= html_escape($this->session->flashdata('sukses_kontak')) ?>
                    </div>
                <?php endif; ?>

                <?php if ($this->session->flashdata('gagal_kontak')) : ?>
                    <div class="cab-alert cab-alert-danger">
                        <i class="fa-solid fa-circle-exclamation me-1"></i>
                        <?= html_escape($this->session->flashdata('gagal_kontak')) ?>
                    </div>
                <?php endif; ?>

                <?php if (validation_errors() !== '') : ?>
                    <div class="cab-alert cab-alert-danger">
                        <?= validation_errors('<div>• ', '</div>') ?>
                    </div>
                <?php endif; ?>

                <?= form_open('kontak-kami/kirim') ?>
                    <div class="cab-form-row">
                        <div class="cab-form-group">
                            <label class="cab-form-label" for="nama">Nama Lengkap *</label>
                            <input type="text"
                                   id="nama"
                                   name="nama"
                                   class="cab-form-control"
                                   value="<?= set_value('nama') ?>"
                                   placeholder="Masukkan nama Anda"
                                   required>
                        </div>

                        <div class="cab-form-group">
                            <label class="cab-form-label" for="email">Email *</label>
                            <input type="email"
                                   id="email"
                                   name="email"
                                   class="cab-form-control"
                                   value="<?= set_value('email') ?>"
                                   placeholder="nama@email.com"
                                   required>
                        </div>
                    </div>

                    <div class="cab-form-row">
                        <div class="cab-form-group">
                            <label class="cab-form-label" for="nomor_telepon">Nomor Telepon / WhatsApp</label>
                            <input type="text"
                                   id="nomor_telepon"
                                   name="nomor_telepon"
                                   class="cab-form-control"
                                   value="<?= set_value('nomor_telepon') ?>"
                                   placeholder="08xx-xxxx-xxxx">
                        </div>

                        <div class="cab-form-group">
                            <label class="cab-form-label" for="subjek">Subjek Pesan *</label>
                            <input type="text"
                                   id="subjek"
                                   name="subjek"
                                   class="cab-form-control"
                                   value="<?= set_value('subjek') ?>"
                                   placeholder="Contoh: Kerja Sama / Pemesanan"
                                   required>
                        </div>
                    </div>

                    <div class="cab-form-group">
                        <label class="cab-form-label" for="pesan">Isi Pesan *</label>
                        <textarea id="pesan"
                                  name="pesan"
                                  class="cab-form-control"
                                  placeholder="Tuliskan pertanyaan atau kebutuhan Anda secara lengkap..."
                                  required><?= set_value('pesan') ?></textarea>
                    </div>

                    <label class="cab-privacy-check">
                        <input type="checkbox"
                               name="persetujuan_privasi"
                               value="1"
                               <?= set_checkbox('persetujuan_privasi', '1') ?>
                               required>
                        <span>
                            Saya menyetujui data yang dikirimkan melalui formulir ini digunakan oleh
                            PT Citra Abadi Bermartabat untuk keperluan tindak lanjut komunikasi.
                        </span>
                    </label>

                    <button type="submit" class="cab-submit-btn" id="cabKontakSubmitBtn">
                        <i class="fa-solid fa-paper-plane"></i>
                        <span>Kirim Pesan Sekarang</span>
                    </button>
                <?= form_close() ?>
            </div>
        </div>
    </div>
</main>

<script>
document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.cab-copy-btn').forEach(function (btn) {
        btn.addEventListener('click', function () {
            var val = this.getAttribute('data-copy') || '';
            if (!val) return;
            if (navigator.clipboard && navigator.clipboard.writeText) {
                navigator.clipboard.writeText(val).then(function () {
                    if (window.CABUI) window.CABUI.toast('Berhasil disalin: ' + val, 'success');
                });
            } else {
                var ta = document.createElement('textarea');
                ta.value = val;
                document.body.appendChild(ta);
                ta.select();
                document.execCommand('copy');
                ta.remove();
                if (window.CABUI) window.CABUI.toast('Berhasil disalin: ' + val, 'success');
            }
        });
    });

    var form = document.querySelector('#form-kontak form');
    var submitBtn = document.getElementById('cabKontakSubmitBtn');
    if (form && submitBtn) {
        form.addEventListener('submit', function () {
            submitBtn.disabled = true;
            submitBtn.style.opacity = '0.75';
            var span = submitBtn.querySelector('span');
            if (span) span.textContent = 'Mengirim Pesan...';
        });
    }
});
</script>
