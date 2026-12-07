
<?php include(APPPATH . 'views/layout/head.php'); ?>

<style>
/* =========================
   FORM FASILITAS
========================= */
.fasilitas-form-content {
    padding: 0 30px 30px;
    color: #17345f;
}

.fasilitas-form-header {
    background: linear-gradient(120deg, #0b3479, #164b9b);
    color: #fff;
    padding: 28px 35px;
    border-radius: 16px;
    margin-bottom: 25px;
    box-shadow: 0 5px 15px rgba(11, 52, 121, .12);
}

.fasilitas-form-header h1 {
    font-size: 24px;
    font-weight: 700;
    margin: 0 0 7px;
}

.fasilitas-form-header p {
    font-size: 13px;
    color: #e1eaff;
    margin: 0;
}

.fasilitas-form-alert {
    padding: 13px 17px;
    border-radius: 9px;
    margin-bottom: 20px;
    font-size: 13px;
    background: #fff0f0;
    color: #c52b35;
    border: 1px solid #f3c5c5;
}

.fasilitas-form-card {
    background: #fff;
    border: 1px solid #e7edf5;
    border-radius: 14px;
    padding: 25px;
    box-shadow: 0 4px 13px rgba(20, 48, 86, .045);
}

.fasilitas-form-group {
    margin-bottom: 20px;
}

.fasilitas-form-group label {
    display: block;
    font-size: 13px;
    font-weight: 700;
    color: #17345f;
    margin-bottom: 8px;
}

.fasilitas-form-control {
    width: 100%;
    border: 1px solid #dce5f1;
    border-radius: 9px;
    padding: 12px 14px;
    font-size: 13px;
    color: #334b6e;
    outline: none;
    background: #fff;
}

.fasilitas-form-control:focus {
    border-color: #2360b4;
    box-shadow: 0 0 0 3px rgba(35, 96, 180, .09);
}

textarea.fasilitas-form-control {
    min-height: 130px;
    resize: vertical;
}

.fasilitas-form-hint {
    color: #8796aa;
    font-size: 11px;
    margin-top: 7px;
}

.fasilitas-preview {
    width: 190px;
    height: 125px;
    object-fit: cover;
    border-radius: 10px;
    border: 1px solid #e7edf5;
    display: block;
    margin-bottom: 10px;
}

.fasilitas-form-actions {
    display: flex;
    justify-content: flex-end;
    gap: 10px;
    border-top: 1px solid #edf1f6;
    padding-top: 20px;
}

.btn-form {
    border: none;
    border-radius: 8px;
    padding: 11px 18px;
    font-size: 12px;
    font-weight: 700;
    text-decoration: none;
    cursor: pointer;
    transition: .2s;
}

.btn-form-primary {
    background: #ffa412;
    color: #102e5c;
}

.btn-form-primary:hover {
    background: #ffb52e;
    color: #102e5c;
}

.btn-form-secondary {
    background: #edf2f8;
    color: #526783;
}

.btn-form-secondary:hover {
    background: #dfe8f3;
    color: #334b6e;
}

@media (max-width:768px) {
    .fasilitas-form-content {
        padding: 0 15px 20px;
    }

    .fasilitas-form-header {
        padding: 23px 20px;
    }

    .fasilitas-form-card {
        padding: 18px;
    }

    .fasilitas-form-actions {
        flex-direction: column;
    }

    .btn-form {
        text-align: center;
    }
}
</style>

<div class="fasilitas-form-content">

    <!-- HEADER -->
    <div class="fasilitas-form-header">
        <h1><?= html_escape($judul_form) ?></h1>

        <p>
            <?= $aksi === 'tambah'
                ? 'Tambahkan fasilitas perusahaan PT Citra Abadi Bermartabat.'
                : 'Perbarui informasi fasilitas PT Citra Abadi Bermartabat.' ?>
        </p>
    </div>

    <!-- NOTIFIKASI -->
    <?php if ($this->session->flashdata('error')): ?>
        <div class="fasilitas-form-alert">
            <i class="fa-solid fa-circle-exclamation"></i>
            <?= html_escape($this->session->flashdata('error')) ?>
        </div>
    <?php endif; ?>

    <!-- FORM -->
    <div class="fasilitas-form-card">

        <form
            method="post"
            action="<?= $aksi === 'tambah'
                ? base_url('admin/fasilitas/simpan')
                : base_url('admin/fasilitas/update/' . $fasilitas['id_fasilitas']) ?>"
            enctype="multipart/form-data"
        >

            <?php if ($this->config->item('csrf_protection')): ?>
                <input
                    type="hidden"
                    name="<?= $this->security->get_csrf_token_name() ?>"
                    value="<?= $this->security->get_csrf_hash() ?>"
                >
            <?php endif; ?>

            <!-- NAMA FASILITAS -->
            <div class="fasilitas-form-group">

                <label>Nama Fasilitas</label>

                <input
                    type="text"
                    name="nama_fasilitas"
                    class="fasilitas-form-control"
                    placeholder="Contoh: Area Produksi, Pecah Kulit, Katalog Produk"
                    value="<?= html_escape($fasilitas['nama_fasilitas']) ?>"
                    required
                >

            </div>

            <!-- KATEGORI -->
            <div class="fasilitas-form-group">

                <label>Kategori Fasilitas</label>

                <select
                    name="kategori"
                    class="fasilitas-form-control"
                    required
                >
                    <option
                        value="Umum"
                        <?= $fasilitas['kategori'] === 'Umum' ? 'selected' : '' ?>
                    >
                        Umum
                    </option>

                    <option
                        value="Supplier"
                        <?= $fasilitas['kategori'] === 'Supplier' ? 'selected' : '' ?>
                    >
                        Supplier
                    </option>

                    <option
                        value="Customer"
                        <?= $fasilitas['kategori'] === 'Customer' ? 'selected' : '' ?>
                    >
                        Customer
                    </option>
                </select>

                <div class="fasilitas-form-hint">
                    Umum untuk fasilitas perusahaan, Supplier untuk layanan pemasok,
                    dan Customer untuk layanan pembeli.
                </div>

            </div>

            <!-- DESKRIPSI -->
            <div class="fasilitas-form-group">

                <label>Deskripsi Fasilitas</label>

                <textarea
                    name="deskripsi"
                    class="fasilitas-form-control"
                    placeholder="Tuliskan penjelasan mengenai fasilitas..."
                ><?= html_escape($fasilitas['deskripsi']) ?></textarea>

            </div>

            <!-- FOTO LAMA -->
            <?php if ($aksi === 'edit'): ?>

                <div class="fasilitas-form-group">

                    <label>Foto Saat Ini</label>

                    <?php if (
                        !empty($fasilitas['foto']) &&
                        file_exists(FCPATH . 'assets/uploads/fasilitas/' . $fasilitas['foto'])
                    ): ?>

                        <img
                            src="<?= base_url('assets/uploads/fasilitas/' . rawurlencode($fasilitas['foto'])) ?>"
                            class="fasilitas-preview"
                            alt="Foto fasilitas"
                        >

                    <?php else: ?>

                        <p class="fasilitas-form-hint">
                            Belum ada foto yang diunggah.
                        </p>

                    <?php endif; ?>

                </div>

            <?php endif; ?>

            <!-- UPLOAD FOTO -->
            <div class="fasilitas-form-group">

                <label>
                    <?= $aksi === 'tambah'
                        ? 'Foto Fasilitas'
                        : 'Ganti Foto (Opsional)' ?>
                </label>

                <input
                    type="file"
                    name="foto"
                    class="fasilitas-form-control"
                    accept=".jpg,.jpeg,.png,.webp"
                >

                <div class="fasilitas-form-hint">
                    Format JPG, JPEG, PNG, atau WEBP. Maksimal 3 MB.

                    <?php if ($aksi === 'edit'): ?>
                        Kosongkan jika tidak ingin mengganti foto.
                    <?php endif; ?>
                </div>

            </div>

            <!-- TOMBOL -->
            <div class="fasilitas-form-actions">

                <a
                    href="<?= base_url('admin/fasilitas') ?>"
                    class="btn-form btn-form-secondary"
                >
                    <i class="fa-solid fa-arrow-left"></i>
                    Kembali
                </a>

                <button
                    type="submit"
                    class="btn-form btn-form-primary"
                >
                    <i class="fa-solid fa-floppy-disk"></i>

                    <?= $aksi === 'tambah'
                        ? 'Simpan Fasilitas'
                        : 'Simpan Perubahan' ?>
                </button>

            </div>

        </form>

    </div>

</div>

<?php include(APPPATH . 'views/layout/foot.php'); ?>
