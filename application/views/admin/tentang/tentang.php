
<?php include(APPPATH . 'views/layout/head.php'); ?>

<style>
.tentang-content{padding:0 30px 30px}
.tentang-header{padding:28px 32px;margin-bottom:22px;border-radius:12px;color:#fff;background:linear-gradient(110deg,rgba(10,47,108,.96),rgba(10,47,108,.78)),url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='120' height='120' viewBox='0 0 120 120'%3E%3Cg fill='none' stroke='%2393C5FD' stroke-opacity='.4' stroke-width='1.3'%3E%3Cellipse cx='60' cy='43' rx='8' ry='14'/%3E%3Cellipse cx='60' cy='43' rx='8' ry='14' transform='rotate(72 60 60)'/%3E%3Cellipse cx='60' cy='43' rx='8' ry='14' transform='rotate(144 60 60)'/%3E%3Cellipse cx='60' cy='43' rx='8' ry='14' transform='rotate(216 60 60)'/%3E%3Cellipse cx='60' cy='43' rx='8' ry='14' transform='rotate(288 60 60)'/%3E%3C/g%3E%3C/svg%3E");background-size:auto,120px 120px}
.tentang-header h1{font-size:24px;font-weight:700;margin:0 0 7px}
.tentang-header p{font-size:13px;margin:0;color:#dbeafe;line-height:1.7}
.tentang-card{background:#fff;border:1px solid #edf0f5;border-radius:12px;box-shadow:0 4px 14px rgba(15,23,42,.05);overflow:hidden}
.tentang-card-head{padding:22px 25px;border-bottom:1px solid #edf0f5}
.tentang-card-head h2{font-size:17px;font-weight:700;color:#1e293b;margin:0 0 5px}
.tentang-card-head p{font-size:12px;color:#64748b;margin:0;line-height:1.6}
.tentang-form{padding:25px}
.form-label{font-size:13px;font-weight:700;color:#243b5a;margin-bottom:7px}
.form-help{font-size:12px;color:#64748b;line-height:1.6;margin:0 0 9px}
.form-control{border:1px solid #dbe3ef;border-radius:8px;padding:11px 13px;font-size:13px}
.form-control:focus{border-color:#1565c0;box-shadow:0 0 0 3px rgba(21,101,192,.1)}
textarea.form-control{resize:vertical;min-height:145px}
.btn-simpan{background:#f59e0b;color:#172554;border:0;border-radius:8px;padding:11px 22px;font-size:13px;font-weight:700}
.btn-simpan:hover{background:#fbbf24}
.alert{padding:12px 16px;border-radius:8px;margin-bottom:18px;font-size:13px}
.alert-green{background:#ecfdf5;color:#047857;border:1px solid #a7f3d0}
.alert-red{background:#fef2f2;color:#b91c1c;border:1px solid #fecaca}
@media(max-width:768px){.tentang-content{padding:0 15px 20px}.tentang-header{padding:22px}.tentang-form{padding:18px}}
</style>

<div class="tentang-content">
    <div class="tentang-header">
        <h1>Kelola Tentang Kami</h1>
        <p>Atur informasi pengenalan dan sejarah PT Citra Abadi Bermartabat yang akan ditampilkan kepada pengunjung website.</p>
    </div>

    <?= $this->session->flashdata('alert'); ?>

    <div class="tentang-card">
        <div class="tentang-card-head">
            <h2>Informasi Tentang Kami</h2>
            <p>Isi bagian berikut dengan informasi perusahaan. Informasi ini akan ditampilkan pada halaman Tentang Kami di website.</p>
        </div>

        <form action="<?= base_url('admin/tentang/update_tentang'); ?>" method="post" class="tentang-form">
            <div class="mb-4">
                <label class="form-label" for="deskripsi">Deskripsi Perusahaan</label>
                <p class="form-help">Tuliskan pengenalan singkat mengenai perusahaan, bidang usaha, lokasi, kegiatan utama, dan hal yang ingin diketahui pengunjung tentang PT CAB.</p>
                <textarea class="form-control" id="deskripsi" name="deskripsi" rows="6" placeholder="Contoh: PT Citra Abadi Bermartabat merupakan perusahaan yang bergerak di bidang pengolahan dan distribusi beras..." required><?= html_escape($profil['deskripsi'] ?? ''); ?></textarea>
            </div>

            <div class="mb-4">
                <label class="form-label" for="sejarah">Sejarah Perusahaan</label>
                <p class="form-help">Ceritakan awal berdirinya perusahaan, perkembangan usaha, dan perjalanan perusahaan hingga saat ini. Jika belum memiliki informasi sejarah, bagian ini boleh dikosongkan.</p>
                <textarea class="form-control" id="sejarah" name="sejarah" rows="6" placeholder="Tuliskan sejarah dan perjalanan PT CAB..." ><?= html_escape($profil['sejarah'] ?? ''); ?></textarea>
            </div>

            <button type="submit" class="btn-simpan">Simpan Perubahan</button>
        </form>
    </div>
</div>

<?php include(APPPATH . 'views/layout/foot.php'); ?>
