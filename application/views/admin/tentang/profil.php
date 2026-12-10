
<?php include(APPPATH . 'views/layout/head.php'); ?>

<?php
$logo = $profil['logo'] ?? 'assets/images/logo-cab.webp';

if (!empty($logo) && !preg_match('/^https?:\/\//i', $logo)) {
    $logoUrl = base_url(ltrim($logo, '/'));
} else {
    $logoUrl = $logo;
}
?>

<style>
.profil-content{padding:0 30px 30px}
.profil-header{padding:28px 32px;margin-bottom:22px;border-radius:12px;color:#fff;background:linear-gradient(110deg,rgba(10,47,108,.96),rgba(10,47,108,.78)),url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='120' height='120' viewBox='0 0 120 120'%3E%3Cg fill='none' stroke='%2393C5FD' stroke-opacity='.4' stroke-width='1.3'%3E%3Cellipse cx='60' cy='43' rx='8' ry='14'/%3E%3Cellipse cx='60' cy='43' rx='8' ry='14' transform='rotate(72 60 60)'/%3E%3Cellipse cx='60' cy='43' rx='8' ry='14' transform='rotate(144 60 60)'/%3E%3Cellipse cx='60' cy='43' rx='8' ry='14' transform='rotate(216 60 60)'/%3E%3Cellipse cx='60' cy='43' rx='8' ry='14' transform='rotate(288 60 60)'/%3E%3C/g%3E%3C/svg%3E");background-size:auto,120px 120px}
.profil-header h1{font-size:24px;font-weight:700;margin:0 0 7px}
.profil-header p{font-size:13px;margin:0;color:#dbeafe;line-height:1.7}
.profil-card{background:#fff;border:1px solid #edf0f5;border-radius:12px;box-shadow:0 4px 14px rgba(15,23,42,.05);overflow:hidden}
.profil-card-head{padding:22px 25px;border-bottom:1px solid #edf0f5}
.profil-card-head h2{font-size:17px;font-weight:700;color:#1e293b;margin:0 0 5px}
.profil-card-head p{font-size:12px;color:#64748b;margin:0;line-height:1.6}
.profil-form{padding:25px}
.form-label{font-size:13px;font-weight:700;color:#243b5a;margin-bottom:7px}
.form-help{font-size:12px;color:#64748b;line-height:1.6;margin:0 0 9px}
.form-control{border:1px solid #dbe3ef;border-radius:8px;padding:11px 13px;font-size:13px}
.form-control:focus{border-color:#1565c0;box-shadow:0 0 0 3px rgba(21,101,192,.1)}
textarea.form-control{resize:vertical;min-height:95px}
.logo-area{display:flex;align-items:center;gap:22px;flex-wrap:wrap;padding:17px;border:1px solid #e5eaf2;border-radius:10px;background:#f8fafc}
.logo-preview{width:125px;height:125px;display:flex;align-items:center;justify-content:center;background:#fff;border:1px solid #e2e8f0;border-radius:10px;padding:12px}
.logo-preview img{max-width:100%;max-height:100%;object-fit:contain}
.logo-upload{flex:1;min-width:220px}
.logo-upload input{font-size:12px}
.logo-upload small{display:block;margin-top:8px;color:#64748b;font-size:11px;line-height:1.6}
.btn-simpan{background:#f59e0b;color:#172554;border:0;border-radius:8px;padding:11px 22px;font-size:13px;font-weight:700}
.btn-simpan:hover{background:#fbbf24}
.alert{padding:12px 16px;border-radius:8px;margin-bottom:18px;font-size:13px}
.alert-green{background:#ecfdf5;color:#047857;border:1px solid #a7f3d0}
.alert-red{background:#fef2f2;color:#b91c1c;border:1px solid #fecaca}
@media(max-width:768px){.profil-content{padding:0 15px 20px}.profil-header{padding:22px}.profil-form{padding:18px}.logo-area{align-items:flex-start}}
</style>

<div class="profil-content">
    <div class="profil-header">
        <h1>Profil Perusahaan</h1>
        <p>Kelola identitas dan informasi kontak PT Citra Abadi Bermartabat yang ditampilkan pada website.</p>
    </div>

    <?= $this->session->flashdata('alert'); ?>

    <div class="profil-card">
        <div class="profil-card-head">
            <h2>Data Identitas Perusahaan</h2>
            <p>Pastikan nama dan informasi kontak perusahaan sudah benar agar pengunjung website mendapatkan informasi yang sesuai.</p>
        </div>

        <form action="<?= base_url('admin/tentang/update_profil'); ?>" method="post" enctype="multipart/form-data" class="profil-form">
            <div class="mb-4">
                <label class="form-label" for="nama_perusahaan">Nama Lengkap Perusahaan</label>
                <p class="form-help">Masukkan nama resmi perusahaan sesuai identitas perusahaan.</p>
                <input type="text" class="form-control" id="nama_perusahaan" name="nama_perusahaan" value="<?= html_escape($profil['nama_perusahaan'] ?? ''); ?>" placeholder="Contoh: PT Citra Abadi Bermartabat" required>
            </div>

            <div class="mb-4">
                <label class="form-label" for="nama_singkat">Nama Singkat</label>
                <p class="form-help">Nama pendek atau singkatan perusahaan yang biasa digunakan, misalnya PT CAB.</p>
                <input type="text" class="form-control" id="nama_singkat" name="nama_singkat" value="<?= html_escape($profil['nama_singkat'] ?? ''); ?>" placeholder="Contoh: PT CAB">
            </div>

            <div class="mb-4">
                <label class="form-label" for="slogan">Slogan Perusahaan</label>
                <p class="form-help">Tuliskan kalimat singkat yang menggambarkan nilai atau komitmen perusahaan.</p>
                <input type="text" class="form-control" id="slogan" name="slogan" value="<?= html_escape($profil['slogan'] ?? ''); ?>" placeholder="Masukkan slogan perusahaan">
            </div>

            <div class="mb-4">
                <label class="form-label">Logo Perusahaan</label>
                <p class="form-help">Pilih gambar logo resmi perusahaan dari komputer. Format yang didukung: JPG, JPEG, PNG, atau WEBP. Ukuran maksimal 2 MB.</p>

                <div class="logo-area">
                    <div class="logo-preview">
                        <img id="previewLogo" src="<?= html_escape($logoUrl); ?>" alt="Logo Perusahaan" onerror="this.src='<?= base_url('assets/images/logo-cab.webp'); ?>'">
                    </div>

                    <div class="logo-upload">
                        <input type="file" class="form-control" id="logo" name="logo" accept=".jpg,.jpeg,.png,.webp">
                        <small>Logo saat ini akan tetap digunakan jika tidak memilih gambar baru.</small>
                    </div>
                </div>
            </div>

            <div class="mb-4">
                <label class="form-label" for="nomor_telepon">Nomor Telepon</label>
                <p class="form-help">Masukkan nomor telepon atau WhatsApp resmi yang dapat dihubungi pengunjung.</p>
                <input type="text" class="form-control" id="nomor_telepon" name="nomor_telepon" value="<?= html_escape($profil['nomor_telepon'] ?? ''); ?>" placeholder="Contoh: 0812xxxxxxxx">
            </div>

            <div class="mb-4">
                <label class="form-label" for="email">Email Perusahaan</label>
                <p class="form-help">Masukkan alamat email resmi perusahaan.</p>
                <input type="email" class="form-control" id="email" name="email" value="<?= html_escape($profil['email'] ?? ''); ?>" placeholder="Contoh: info@perusahaan.com">
            </div>

            <div class="mb-4">
                <label class="form-label" for="alamat">Alamat Perusahaan</label>
                <p class="form-help">Tuliskan alamat kantor atau pabrik yang ingin ditampilkan pada website.</p>
                <textarea class="form-control" id="alamat" name="alamat" rows="3" placeholder="Masukkan alamat lengkap perusahaan"><?= html_escape($profil['alamat'] ?? ''); ?></textarea>
            </div>

            <button type="submit" class="btn-simpan">Simpan Perubahan</button>
        </form>
    </div>
</div>

<script>
document.getElementById('logo').addEventListener('change', function(event) {
    const file = event.target.files[0];

    if (file) {
        document.getElementById('previewLogo').src = URL.createObjectURL(file);
    }
});
</script>

<?php include(APPPATH . 'views/layout/foot.php'); ?>
