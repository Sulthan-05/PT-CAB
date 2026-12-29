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
    .gambar-form-card {
        background: #fff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 28px;
        box-shadow: 0 8px 24px rgba(15,23,42,.04);
        max-width: 760px;
    }
    @media (max-width: 768px) {
        .gambar-content { padding: 0 16px 24px; }
        .gambar-header { padding: 22px 20px; }
        .gambar-form-card { padding: 20px; }
    }
</style>

<div class="gambar-content">
    <div class="gambar-header">
        <div>
            <h1><?= html_escape($judul) ?></h1>
            <p>Pilih halaman tujuan dan unggah gambar banner yang ingin ditampilkan di slider publik.</p>
        </div>
        <a href="<?= base_url('admin/gambar?halaman=' . urlencode($default_halaman)) ?>"
           class="btn btn-light fw-bold btn-sm px-3 py-2">
            <i class="fa-solid fa-arrow-left me-1"></i> Kembali
        </a>
    </div>

    <?php if ($this->session->flashdata('error')) : ?>
        <div id="alertMessage" class="alert alert-danger rounded-3 mb-3">
            <?= html_escape($this->session->flashdata('error')) ?>
        </div>
    <?php endif; ?>

    <div class="gambar-form-card">
        <?= form_open_multipart('admin/gambar/' . $aksi) ?>
            <div class="mb-3">
                <label class="form-label fw-bold">Untuk Halaman *</label>
                <select name="halaman" class="form-select" required>
                    <?php foreach ($halaman_list as $key => $label) : ?>
                        <option value="<?= html_escape($key) ?>"
                                <?= ($default_halaman === $key) ? 'selected' : '' ?>>
                            <?= html_escape($label) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label fw-bold">Judul / Keterangan Gambar</label>
                <input type="text"
                       name="judul"
                       class="form-control"
                       value="<?= html_escape($item['judul'] ?? '') ?>"
                       placeholder="Contoh: Area Penggilingan Padi Modern">
            </div>

            <div class="mb-3">
                <label class="form-label fw-bold">
                    File Gambar (JPG, PNG, WEBP, maks 5MB) <?= empty($item) ? '*' : '' ?>
                </label>
                <input type="file"
                       name="gambar"
                       class="form-control"
                       accept=".jpg,.jpeg,.png,.webp"
                       <?= empty($item) ? 'required' : '' ?>>
                <?php if (!empty($item['gambar'])) : ?>
                    <div class="mt-2">
                        <img src="<?= base_url('assets/uploads/banner/' . $item['gambar']) ?>"
                             alt="Preview"
                             style="max-width:220px;border-radius:10px;border:1px solid #e2e8f0;">
                    </div>
                <?php endif; ?>
            </div>

            <div class="row g-3 mb-3">
                <div class="col-md-6">
                    <label class="form-label fw-bold">Urutan Tampil</label>
                    <input type="number"
                           name="urutan"
                           class="form-control"
                           value="<?= (int) ($item['urutan'] ?? 0) ?>"
                           min="0">
                    <small class="text-muted">Angka terkecil tampil lebih dulu (0, 1, 2, ...).</small>
                </div>
                <div class="col-md-6 d-flex align-items-end">
                    <div class="form-check mb-2">
                        <input class="form-check-input"
                               type="checkbox"
                               name="is_active"
                               value="1"
                               id="isActiveCheck"
                               <?= (!isset($item['is_active']) || !empty($item['is_active'])) ? 'checked' : '' ?>>
                        <label class="form-check-label fw-bold" for="isActiveCheck">
                            Aktif (Tampilkan di Website)
                        </label>
                    </div>
                </div>
            </div>

            <button type="submit" class="btn btn-primary fw-bold px-4 py-2" style="background:#0a2f6c;border-color:#0a2f6c;">
                <i class="fa-solid fa-save me-1"></i> Simpan Gambar
            </button>
        <?= form_close() ?>
    </div>
</div>

<?php include(APPPATH . 'views/layout/foot.php'); ?>
