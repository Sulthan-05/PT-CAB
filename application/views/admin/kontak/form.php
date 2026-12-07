
<?php include(APPPATH . 'views/layout/head.php'); ?>

<style>
.kontak-form-content{padding:0 30px 30px;color:#17345f}
.kontak-form-header{background:linear-gradient(120deg,#0b3479,#164b9b);color:#fff;padding:28px 35px;border-radius:16px;margin-bottom:25px}
.kontak-form-header h1{font-size:24px;font-weight:700;margin:0 0 7px}
.kontak-form-header p{font-size:13px;color:#e1eaff;margin:0}
.kontak-form-card{background:#fff;border:1px solid #e7edf5;border-radius:14px;padding:25px;box-shadow:0 4px 13px rgba(20,48,86,.045)}
.kontak-form-group{margin-bottom:20px}
.kontak-form-group label{display:block;font-size:13px;font-weight:700;color:#17345f;margin-bottom:8px}
.kontak-control{width:100%;border:1px solid #dce5f1;border-radius:9px;padding:12px 14px;font-size:13px;color:#334b6e;outline:none;background:#fff}
.kontak-control:focus{border-color:#2360b4;box-shadow:0 0 0 3px rgba(35,96,180,.09)}
.kontak-form-hint{color:#8796aa;font-size:11px;margin-top:7px}
.kontak-form-alert{padding:13px 17px;border-radius:9px;margin-bottom:20px;font-size:13px;background:#fff0f0;color:#c52b35;border:1px solid #f3c5c5}
.kontak-form-actions{display:flex;justify-content:flex-end;gap:10px;border-top:1px solid #edf1f6;padding-top:20px}
.btn-form{border:0;border-radius:8px;padding:11px 18px;font-size:12px;font-weight:700;text-decoration:none;cursor:pointer}
.btn-primary{background:#ffa412;color:#102e5c}
.btn-primary:hover{background:#ffb52e;color:#102e5c}
.btn-secondary{background:#edf2f8;color:#526783}
@media(max-width:768px){.kontak-form-content{padding:0 15px 20px}.kontak-form-header{padding:23px 20px}.kontak-form-card{padding:18px}.kontak-form-actions{flex-direction:column}.btn-form{text-align:center}}
</style>

<div class="kontak-form-content">

    <div class="kontak-form-header">
        <h1><?= html_escape($judul_form) ?></h1>
        <p>Lengkapi informasi kontak resmi perusahaan.</p>
    </div>

    <?php if ($this->session->flashdata('error')): ?>
        <div class="kontak-form-alert">
            <i class="fa-solid fa-circle-exclamation"></i>
            <?= html_escape($this->session->flashdata('error')) ?>
        </div>
    <?php endif; ?>

    <div class="kontak-form-card">

        <form method="post" action="<?= $aksi === 'tambah' ? base_url('admin/kontak/simpan') : base_url('admin/kontak/update/'.$kontak['id_kontak']) ?>">

            <div class="kontak-form-group">
                <label>Nama Platform</label>
                <input type="text" name="nama_platform" class="kontak-control" placeholder="Contoh: WhatsApp" value="<?= html_escape($kontak['nama_platform']) ?>" required>
            </div>

            <div class="kontak-form-group">
                <label>Nama Akun / Nomor</label>
                <input type="text" name="nama_akun" class="kontak-control" placeholder="Contoh: 0812-9238-7700" value="<?= html_escape($kontak['nama_akun']) ?>" required>
            </div>

            <div class="kontak-form-group">
                <label>Keterangan</label>
                <textarea name="informasi" class="kontak-control" rows="4" placeholder="Keterangan kontak perusahaan..."><?= html_escape($kontak['informasi']) ?></textarea>
            </div>

            <div class="kontak-form-group">
                <label>URL / Tautan</label>
                <input type="url" name="url" class="kontak-control" placeholder="https://..." value="<?= html_escape($kontak['url']) ?>">
                <div class="kontak-form-hint">Masukkan tautan WhatsApp, Instagram, Facebook, atau LinkedIn.</div>
            </div>

            <div class="kontak-form-group">
                <label>Ikon Font Awesome</label>
                <input type="text" name="ikon" class="kontak-control" placeholder="Contoh: fa-brands fa-whatsapp" value="<?= html_escape($kontak['ikon']) ?>">
                <div class="kontak-form-hint">Contoh: fa-brands fa-instagram, fa-brands fa-facebook, fa-brands fa-linkedin.</div>
            </div>

            <div class="kontak-form-group">
                <label>Status</label>
                <select name="status" class="kontak-control" required>
                    <option value="Aktif" <?= $kontak['status'] === 'Aktif' ? 'selected' : '' ?>>Aktif</option>
                    <option value="Nonaktif" <?= $kontak['status'] === 'Nonaktif' ? 'selected' : '' ?>>Nonaktif</option>
                </select>
            </div>

            <div class="kontak-form-actions">
                <a href="<?= base_url('admin/kontak') ?>" class="btn-form btn-secondary">Kembali</a>
                <button type="submit" class="btn-form btn-primary">
                    <i class="fa-solid fa-floppy-disk"></i>
                    <?= $aksi === 'tambah' ? 'Simpan Kontak' : 'Simpan Perubahan' ?>
                </button>
            </div>

        </form>

    </div>
</div>

<?php include(APPPATH . 'views/layout/foot.php'); ?>
