<?php
$is_edit = !empty($anggota);
$aksi = $is_edit
    ? base_url('admin/anggota_struktur/update/' . $anggota->id_anggota)
    : base_url('admin/anggota_struktur/simpan');
?>

<style>
.anggota-form-content {
    padding: 0 30px 30px;
    color: #17345f;
}
.anggota-form-header {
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
.anggota-form-header h1 {
    font-size: 24px;
    font-weight: 700;
    margin: 0 0 6px;
    color: #fff;
}
.anggota-form-header p {
    font-size: 13px;
    color: rgba(255,255,255,.85);
    margin: 0;
}
.anggota-form-alert {
    padding: 13px 17px;
    border-radius: 10px;
    margin-bottom: 20px;
    background: #fef2f2;
    color: #991b1b;
    border: 1px solid #fecaca;
    font-size: 13px;
}
.anggota-form-card {
    background: #fff;
    border: 1px solid #e2e8f0;
    border-radius: 16px;
    padding: 28px;
    box-shadow: 0 8px 24px rgba(10,47,108,.05);
    max-width: 860px;
}
.anggota-form-label {
    display: block;
    color: #0a2f6c;
    font-size: 12px;
    font-weight: 700;
    margin-bottom: 8px;
}
.anggota-form-label span { color: #dc2626; }
.anggota-form-control {
    width: 100%;
    border: 1px solid #cbd5e1;
    background: #fff;
    border-radius: 10px;
    padding: 11px 13px;
    outline: none;
    color: #1e293b;
    font-size: 13px;
}
.anggota-form-control:focus {
    border-color: #0d47a1;
    box-shadow: 0 0 0 3px rgba(13,71,161,.12);
}
.anggota-form-hint {
    display: block;
    color: #64748b;
    font-size: 11px;
    margin-top: 6px;
}
.anggota-preview img {
    width: 110px;
    height: 110px;
    object-fit: cover;
    border-radius: 12px;
    border: 1px solid #e2e8f0;
    margin-top: 10px;
}
.anggota-form-actions {
    display: flex;
    justify-content: flex-end;
    gap: 10px;
    margin-top: 24px;
    padding-top: 18px;
    border-top: 1px solid #f1f5f9;
}
@media (max-width: 768px) {
    .anggota-form-content { padding: 0 16px 24px; }
    .anggota-form-header { padding: 22px 20px; }
    .anggota-form-card { padding: 20px; }
}
</style>

<div class="anggota-form-content">
    <div class="anggota-form-header">
        <div>
            <h1><?= html_escape($judul) ?></h1>
            <p>Tentukan level posisi, divisi, dan atasan langsung agar bagan struktur di website tersusun rapi otomatis.</p>
        </div>
        <a href="<?= base_url('admin/anggota_struktur') ?>" class="btn btn-light fw-bold btn-sm px-3 py-2">
            <i class="fa-solid fa-arrow-left me-1"></i> Kembali
        </a>
    </div>

    <?php if ($this->session->flashdata('error')) : ?>
        <div class="anggota-form-alert">
            <?= html_escape($this->session->flashdata('error')) ?>
        </div>
    <?php endif; ?>

    <div class="anggota-form-card">
        <?= form_open_multipart($aksi) ?>
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="anggota-form-label">Nama Lengkap <span>*</span></label>
                    <input type="text"
                           name="nama"
                           class="anggota-form-control"
                           value="<?= html_escape($anggota->nama ?? '') ?>"
                           placeholder="Contoh: Cahyo"
                           required>
                </div>

                <div class="col-md-6">
                    <label class="anggota-form-label">Jabatan <span>*</span></label>
                    <input type="text"
                           name="jabatan"
                           class="anggota-form-control"
                           value="<?= html_escape($anggota->jabatan ?? '') ?>"
                           placeholder="Contoh: Direktur Utama"
                           required>
                </div>

                <div class="col-md-4">
                    <label class="anggota-form-label">Level Posisi di Bagan</label>
                    <select name="level" class="anggota-form-control">
                        <?php foreach ($level_list as $lvlKey => $lvlLabel) : ?>
                            <option value="<?= (int) $lvlKey ?>"
                                    <?= ((int) ($anggota->level ?? 1) === (int) $lvlKey) ? 'selected' : '' ?>>
                                <?= html_escape($lvlLabel) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="col-md-4">
                    <label class="anggota-form-label">Divisi / Bagian</label>
                    <select name="divisi" class="anggota-form-control">
                        <?php foreach ($divisi_list as $div) : ?>
                            <option value="<?= html_escape($div) ?>"
                                    <?= (($anggota->divisi ?? 'Direksi') === $div) ? 'selected' : '' ?>>
                                <?= html_escape($div) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="col-md-4">
                    <label class="anggota-form-label">Atasan Langsung</label>
                    <select name="id_atasan" class="anggota-form-control">
                        <option value="0">— Pimpinan Tertinggi (Tidak Ada) —</option>
                        <?php if (!empty($atasan_list)) : ?>
                            <?php foreach ($atasan_list as $atasan) : ?>
                                <option value="<?= (int) $atasan->id_anggota ?>"
                                        <?= ((int) ($anggota->id_atasan ?? 0) === (int) $atasan->id_anggota) ? 'selected' : '' ?>>
                                    <?= html_escape($atasan->nama) ?> (<?= html_escape($atasan->jabatan) ?>)
                                </option>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </select>
                </div>

                <div class="col-md-4">
                    <label class="anggota-form-label">Urutan Tampil</label>
                    <input type="number"
                           name="urutan"
                           class="anggota-form-control"
                           value="<?= (int) ($anggota->urutan ?? 0) ?>"
                           min="0">
                    <small class="anggota-form-hint">Angka terkecil tampil lebih dulu (0, 1, 2...).</small>
                </div>

                <div class="col-md-8">
                    <label class="anggota-form-label">Foto Profil (JPG, PNG, WEBP, maks 2MB)</label>
                    <input type="file"
                           name="foto"
                           class="anggota-form-control"
                           accept=".jpg,.jpeg,.png,.webp">
                    <?php if (!empty($anggota->foto)) : ?>
                        <div class="anggota-preview">
                            <img src="<?= base_url('assets/uploads/anggota_struktur/' . $anggota->foto) ?>" alt="Foto saat ini">
                        </div>
                    <?php endif; ?>
                </div>

                <div class="col-12">
                    <label class="anggota-form-label">Deskripsi / Profil Singkat</label>
                    <textarea name="deskripsi"
                              rows="3"
                              class="anggota-form-control"
                              placeholder="Tuliskan latar belakang, tugas, atau pengalaman singkat..."><?= html_escape($anggota->deskripsi ?? '') ?></textarea>
                </div>
            </div>

            <div class="anggota-form-actions">
                <a href="<?= base_url('admin/anggota_struktur') ?>" class="btn btn-light fw-bold px-4">Batal</a>
                <button type="submit" class="btn btn-primary fw-bold px-4" style="background:#0a2f6c;border-color:#0a2f6c;">
                    <i class="fa-solid fa-save me-1"></i>
                    <?= $is_edit ? 'Simpan Perubahan' : 'Tambahkan ke Struktur' ?>
                </button>
            </div>
        <?= form_close() ?>
    </div>
</div>
