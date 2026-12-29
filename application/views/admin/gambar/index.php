<?php include(APPPATH . 'views/layout/head.php'); ?>

<style>
    .gambar-content { padding: 0 30px 30px; color: #17345f; }
    .gambar-header {
        color: #fff;
        padding: 28px 35px;
        border-radius: 16px;
        margin-bottom: 24px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        flex-wrap: wrap;
        box-shadow: 0 8px 24px rgba(10,47,108,.14);
    }
    .gambar-header h1 { margin: 0 0 6px; font-size: 24px; font-weight: 700; color: #fff; }
    .gambar-header p { margin: 0; font-size: 13px; color: rgba(255,255,255,.85); }
    .btn-gambar-add {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 11px 20px;
        border-radius: 10px;
        background: #fbbf24;
        color: #0a2f6c;
        font-size: 13px;
        font-weight: 700;
        text-decoration: none;
        flex-shrink: 0;
    }
    .btn-gambar-add:hover { background: #fcd34d; color: #0a2f6c; }
    .gambar-tabs {
        display: flex;
        gap: 10px;
        flex-wrap: wrap;
        margin-bottom: 20px;
    }
    .gambar-tab {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 10px 16px;
        border-radius: 12px;
        background: #fff;
        border: 1px solid #e2e8f0;
        color: #334155;
        font-size: 12px;
        font-weight: 700;
        text-decoration: none;
        transition: all .2s ease;
    }
    .gambar-tab:hover { border-color: #0d47a1; color: #0a2f6c; }
    .gambar-tab.active { background: #0a2f6c; border-color: #0a2f6c; color: #fff; }
    .gambar-tab-count {
        padding: 2px 8px;
        border-radius: 999px;
        font-size: 10px;
        font-weight: 800;
        background: rgba(10,47,108,.08);
        color: #0a2f6c;
    }
    .gambar-tab.active .gambar-tab-count { background: #fbbf24; color: #0a2f6c; }
    .gambar-card {
        background: #fff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 24px;
        box-shadow: 0 8px 24px rgba(15,23,42,.04);
    }
    .gambar-preview {
        width: 140px;
        height: 76px;
        object-fit: cover;
        border-radius: 10px;
        border: 1px solid #e2e8f0;
        background: #0a2f6c;
    }
    @media (max-width: 768px) {
        .gambar-content { padding: 0 16px 24px; }
        .gambar-header { padding: 22px 20px; }
    }
</style>

<div class="gambar-content">
    <div class="gambar-header">
        <div>
            <h1>Kelola Gambar &amp; Banner Halaman</h1>
            <p>Atur gambar slider/banner secara terpisah untuk masing-masing halaman publik (Beranda hingga Kontak Kami).</p>
        </div>
        <a href="<?= base_url('admin/gambar/tambah?halaman=' . urlencode($halaman_aktif)) ?>" class="btn-gambar-add">
            <i class="fa-solid fa-plus"></i>
            Tambah Gambar <?= html_escape($halaman_list[$halaman_aktif] ?? '') ?>
        </a>
    </div>

    <?php if ($this->session->flashdata('success')) : ?>
        <div id="alertMessage" class="alert alert-success rounded-3 mb-3">
            <?= html_escape($this->session->flashdata('success')) ?>
        </div>
    <?php endif; ?>
    <?php if ($this->session->flashdata('error')) : ?>
        <div id="alertMessage" class="alert alert-danger rounded-3 mb-3">
            <?= html_escape($this->session->flashdata('error')) ?>
        </div>
    <?php endif; ?>

    <div class="gambar-tabs">
        <?php foreach ($halaman_list as $key => $label) : ?>
            <a href="<?= base_url('admin/gambar?halaman=' . urlencode($key)) ?>"
               class="gambar-tab <?= $halaman_aktif === $key ? 'active' : '' ?>">
                <span><?= html_escape($label) ?></span>
                <span class="gambar-tab-count"><?= (int) ($jumlah_per_halaman[$key] ?? 0) ?></span>
            </a>
        <?php endforeach; ?>
    </div>

    <div class="gambar-card">
        <div class="d-flex align-items-center justify-content-between mb-3 flex-wrap gap-2">
            <div>
                <h5 class="mb-1 fw-bold" style="color:#0a2f6c;">
                    Daftar Gambar: <?= html_escape($halaman_list[$halaman_aktif] ?? '') ?>
                </h5>
                <small class="text-muted">
                    Jika ditambahkan lebih dari 1 gambar aktif, slider di halaman publik akan bergeser otomatis dan bisa digeser manual.
                </small>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead>
                    <tr>
                        <th style="width:60px;">No</th>
                        <th style="width:160px;">Preview</th>
                        <th>Judul / Keterangan</th>
                        <th style="width:90px;">Urutan</th>
                        <th style="width:110px;">Status</th>
                        <th style="width:160px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($gambar_list)) : ?>
                        <?php foreach ($gambar_list as $i => $row) : ?>
                            <tr>
                                <td><?= $i + 1 ?></td>
                                <td>
                                    <img src="<?= base_url('assets/uploads/banner/' . $row['gambar']) ?>"
                                         alt="<?= html_escape($row['judul'] ?: 'Banner') ?>"
                                         class="gambar-preview">
                                </td>
                                <td>
                                    <strong style="color:#0a2f6c;">
                                        <?= !empty($row['judul']) ? html_escape($row['judul']) : 'Tanpa Judul' ?>
                                    </strong>
                                    <div class="text-muted small"><?= html_escape($row['gambar']) ?></div>
                                </td>
                                <td><span class="badge bg-light text-dark border"><?= (int) $row['urutan'] ?></span></td>
                                <td>
                                    <?php if (!empty($row['is_active'])) : ?>
                                        <span class="badge bg-success-subtle text-success">Aktif</span>
                                    <?php else : ?>
                                        <span class="badge bg-secondary-subtle text-secondary">Nonaktif</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <div class="d-flex gap-1">
                                        <a href="<?= base_url('admin/gambar/edit/' . (int) $row['id_gambar']) ?>"
                                           class="btn btn-sm btn-outline-primary">
                                            <i class="fa-solid fa-pen"></i> Edit
                                        </a>
                                        <a href="<?= base_url('admin/gambar/hapus/' . (int) $row['id_gambar']) ?>"
                                           class="btn btn-sm btn-outline-danger"
                                           onclick="return confirm('Hapus gambar banner ini?')">
                                            <i class="fa-solid fa-trash"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else : ?>
                        <tr>
                            <td colspan="6" class="text-center py-5 text-muted">
                                Belum ada gambar khusus untuk halaman <strong><?= html_escape($halaman_list[$halaman_aktif] ?? '') ?></strong>
                                (sementara memakai gambar default pabrik).
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include(APPPATH . 'views/layout/foot.php'); ?>
