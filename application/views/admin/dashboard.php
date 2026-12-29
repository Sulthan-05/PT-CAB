<?php include(APPPATH . 'views/layout/head.php'); ?>
<div class="content-area">
    <div class="banner">
        <span style="display:inline-block;margin-bottom:10px;padding:5px 12px;border-radius:999px;background:rgba(251,191,36,.18);border:1px solid rgba(251,191,36,.5);color:#fcd34d;font-size:11px;font-weight:700;letter-spacing:1px;text-transform:uppercase;">
            Panel Administrasi
        </span>
        <h1>Selamat Datang Di Sistem Pengelolaan PT Citra Abadi Bermartabat</h1>
    </div>

    <div class="stats-grid">
        <div class="stat-item">
            <div class="stat-info">
                <span class="stat-title">Total Fasilitas</span>
                <span class="stat-value" data-count="<?= (int) ($total_fasilitas ?? 0) ?>"><?= (int) ($total_fasilitas ?? 0) ?></span>
            </div>
            <div class="stat-icon icon-fasilitas">
                <i class="fa-solid fa-industry"></i>
            </div>
        </div>

        <div class="stat-item">
            <div class="stat-info">
                <span class="stat-title">Total Informasi</span>
                <span class="stat-value" data-count="<?= (int) ($total_informasi ?? 0) ?>"><?= (int) ($total_informasi ?? 0) ?></span>
            </div>
            <div class="stat-icon icon-informasi">
                <i class="fa-solid fa-newspaper"></i>
            </div>
        </div>

        <div class="stat-item">
            <div class="stat-info">
                <span class="stat-title">Total Kontak</span>
                <span class="stat-value" data-count="<?= (int) ($total_kontak ?? 0) ?>"><?= (int) ($total_kontak ?? 0) ?></span>
            </div>
            <div class="stat-icon icon-contact">
                <i class="fa-solid fa-address-book"></i>
            </div>
        </div>

        <div class="stat-item">
            <div class="stat-info">
                <span class="stat-title">Total Produk</span>
                <span class="stat-value" data-count="<?= (int) ($total_produk ?? 0) ?>"><?= (int) ($total_produk ?? 0) ?></span>
            </div>
            <div class="stat-icon icon-produk">
                <i class="fa-solid fa-wheat-awn"></i>
            </div>
        </div>

        <div class="stat-item">
            <div class="stat-info">
                <span class="stat-title">Pesan Masuk Baru</span>
                <span class="stat-value" data-count="<?= (int) ($pesan_baru ?? 0) ?>"><?= (int) ($pesan_baru ?? 0) ?></span>
            </div>
            <div class="stat-icon" style="background:#fef3c7;color:#b45309;">
                <i class="fa-solid fa-envelope-open-text"></i>
            </div>
        </div>

        <div class="stat-item">
            <div class="stat-info">
                <span class="stat-title">Anggota Struktur</span>
                <span class="stat-value" data-count="<?= (int) ($total_struktur ?? 0) ?>"><?= (int) ($total_struktur ?? 0) ?></span>
            </div>
            <div class="stat-icon" style="background:#dbeafe;color:#1d4ed8;">
                <i class="fa-solid fa-users"></i>
            </div>
        </div>
    </div>
</div>
<?php include(APPPATH . 'views/layout/foot.php'); ?>
