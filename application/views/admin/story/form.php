<?php include(APPPATH . 'views/layout/head.php'); ?>

<style>
    .story-content { padding: 0 30px 30px; color: #17345f; }
    .story-header {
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
    .story-header h1 { margin: 0 0 6px; font-size: 24px; font-weight: 700; color: #fff; }
    .story-header p { margin: 0; font-size: 13px; color: rgba(255,255,255,.85); }
    .story-form-card {
        background: #fff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 28px;
        box-shadow: 0 8px 24px rgba(15,23,42,.04);
        max-width: 760px;
    }
    @media (max-width: 768px) {
        .story-content { padding: 0 16px 24px; }
        .story-header { padding: 22px 20px; }
        .story-form-card { padding: 20px; }
    }
</style>

<div class="story-content">
    <div class="story-header">
        <div>
            <h1><?= html_escape($judul) ?></h1>
            <p>Unggah foto atau video pendek (MP4) yang akan tampil di Story Beranda selama 24 jam.</p>
        </div>
        <a href="<?= base_url('admin/story') ?>" class="btn btn-light fw-bold btn-sm px-3 py-2">
            <i class="fa-solid fa-arrow-left me-1"></i> Kembali
        </a>
    </div>

    <?php if ($this->session->flashdata('error')) : ?>
        <div id="alertMessage" class="alert alert-danger rounded-3 mb-3">
            <?= html_escape($this->session->flashdata('error')) ?>
        </div>
    <?php endif; ?>

    <div class="story-form-card">
        <?= form_open_multipart('admin/story/' . $aksi) ?>
            <div class="mb-3">
                <label class="form-label fw-bold">Judul Story *</label>
                <input type="text"
                       name="judul"
                       class="form-control"
                       value="<?= html_escape($story['judul'] ?? '') ?>"
                       placeholder="Contoh: Panen Raya Padi Karanganyar"
                       required>
            </div>

            <div class="mb-3">
                <label class="form-label fw-bold">Caption / Keterangan</label>
                <textarea name="caption"
                          rows="3"
                          class="form-control"
                          placeholder="Tulis keterangan singkat yang muncul di bawah story..."><?= html_escape($story['caption'] ?? '') ?></textarea>
            </div>

            <div class="mb-3">
                <label class="form-label fw-bold">
                    Media Story (JPG, PNG, WEBP, atau MP4) <?= empty($story) ? '*' : '' ?>
                </label>
                <input type="file"
                       name="media"
                       class="form-control"
                       accept=".jpg,.jpeg,.png,.webp,.mp4"
                       <?= empty($story) ? 'required' : '' ?>>
                <?php if (!empty($story['media'])) : ?>
                    <div class="mt-2 small text-muted">
                        Media saat ini: <strong><?= html_escape($story['media']) ?></strong>
                    </div>
                <?php endif; ?>
            </div>

            <div class="mb-3">
                <label class="form-label fw-bold">Status</label>
                <select name="status" class="form-select">
                    <option value="Aktif" <?= (($story['status'] ?? 'Aktif') === 'Aktif') ? 'selected' : '' ?>>Aktif (Tampilkan)</option>
                    <option value="Nonaktif" <?= (($story['status'] ?? '') === 'Nonaktif') ? 'selected' : '' ?>>Nonaktif (Sembunyikan)</option>
                </select>
            </div>

            <?php if (!empty($story)) : ?>
                <div class="form-check mb-3">
                    <input class="form-check-input" type="checkbox" name="reset_24jam" value="1" id="reset24">
                    <label class="form-check-label" for="reset24">
                        Perpanjang masa tayang 24 jam mulai dari sekarang
                    </label>
                </div>
            <?php endif; ?>

            <button type="submit" class="btn btn-primary fw-bold px-4 py-2" style="background:#0a2f6c;border-color:#0a2f6c;">
                <i class="fa-solid fa-save me-1"></i> Simpan Story
            </button>
        <?= form_close() ?>
    </div>
</div>

<?php include(APPPATH . 'views/layout/foot.php'); ?>
