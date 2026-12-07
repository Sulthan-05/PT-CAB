
<?php include(APPPATH . 'views/layout/head.php'); ?>

<style>
.kontak-content{padding:0 30px 30px;color:#17345f}
.kontak-header{background:linear-gradient(120deg,#0b3479,#164b9b);color:#fff;padding:28px 35px;border-radius:16px;margin-bottom:25px;display:flex;align-items:center;justify-content:space-between;gap:20px;box-shadow:0 5px 15px rgba(11,52,121,.12)}
.kontak-header h1{font-size:24px;font-weight:700;margin:0 0 7px}
.kontak-header p{font-size:13px;color:#e1eaff;margin:0}
.btn-kontak-tambah{background:#ffa412;color:#102e5c;padding:12px 19px;border-radius:9px;font-size:13px;font-weight:700;text-decoration:none;white-space:nowrap;transition:.2s}
.btn-kontak-tambah:hover{background:#ffb52e;color:#102e5c;transform:translateY(-2px)}
.kontak-alert{padding:13px 17px;border-radius:9px;margin-bottom:20px;font-size:13px}
.kontak-alert.success{background:#e9f9ef;color:#168044;border:1px solid #bce8cb}
.kontak-alert.error{background:#fff0f0;color:#c52b35;border:1px solid #f3c5c5}
.kontak-tabs{display:flex;gap:10px;margin-bottom:22px;flex-wrap:wrap}
.kontak-tab{padding:11px 17px;border-radius:9px;text-decoration:none;font-size:12px;font-weight:700;background:#fff;color:#536b89;border:1px solid #e1e8f1}
.kontak-tab.active{background:#0b3479;color:#fff;border-color:#0b3479}
.kontak-toolbar{display:flex;align-items:center;justify-content:space-between;gap:15px;margin-bottom:22px;flex-wrap:wrap}
.kontak-toolbar h2{font-size:18px;font-weight:700;margin:0}
.kontak-search{height:42px;width:250px;border:1px solid #dce5f1;background:#fff;border-radius:9px;padding:0 13px;outline:none;color:#334b6e;font-size:12px}
.kontak-search:focus{border-color:#2360b4;box-shadow:0 0 0 3px rgba(35,96,180,.09)}
.kontak-grid{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:22px}
.kontak-card{background:#fff;border:1px solid #e7edf5;border-radius:14px;overflow:hidden;box-shadow:0 4px 13px rgba(20,48,86,.045);transition:.2s;display:flex;flex-direction:column;min-width:0}
.kontak-card:hover{transform:translateY(-4px);box-shadow:0 9px 22px rgba(20,48,86,.10)}
.kontak-card-body{padding:22px;display:flex;flex-direction:column;flex:1}
.kontak-card-icon{width:54px;height:54px;border-radius:13px;background:#e8f0ff;color:#1750a0;display:flex;align-items:center;justify-content:center;font-size:25px;margin-bottom:17px}
.kontak-card h3{font-size:17px;font-weight:700;color:#17345f;margin:0 0 7px}
.kontak-card .akun{font-size:13px;font-weight:600;color:#315b91;margin-bottom:9px}
.kontak-card p{font-size:12px;line-height:1.7;color:#75849a;margin:0 0 15px;min-height:40px}
.kontak-status{font-size:10px;font-weight:700;border-radius:20px;padding:5px 10px;display:inline-flex;align-self:flex-start;margin-bottom:15px}
.kontak-status.aktif{background:#e5f7ed;color:#21804c}
.kontak-status.nonaktif{background:#fff0f0;color:#c52b35}
.kontak-url{font-size:11px;color:#285da9;word-break:break-all;margin-bottom:15px}
.kontak-actions{display:flex;gap:8px;margin-top:auto;padding-top:13px;border-top:1px solid #edf1f6}
.btn-card{flex:1;display:inline-flex;justify-content:center;align-items:center;gap:6px;padding:9px 10px;border-radius:8px;font-size:11px;font-weight:700;text-decoration:none;border:0;cursor:pointer;transition:.2s}
.btn-edit{background:#e8f0ff;color:#1750a0}
.btn-edit:hover{background:#1750a0;color:#fff}
.btn-delete{background:#fff0f0;color:#d33a42}
.btn-delete:hover{background:#d33a42;color:#fff}
.kontak-empty{grid-column:1/-1;background:#fff;border:1px dashed #cbd8e9;border-radius:14px;text-align:center;padding:55px 20px}
.kontak-empty i{font-size:43px;color:#b8c7db;margin-bottom:14px}
.kontak-empty h3{color:#345274;font-size:16px;font-weight:700;margin-bottom:7px}
.kontak-empty p{color:#8796aa;font-size:12px;margin:0}
@media(max-width:1100px){.kontak-grid{grid-template-columns:repeat(2,minmax(0,1fr))}}
@media(max-width:768px){.kontak-content{padding:0 20px 25px}.kontak-header{padding:23px 20px;align-items:flex-start;flex-direction:column}.btn-kontak-tambah{width:100%;text-align:center}.kontak-toolbar{align-items:flex-start;flex-direction:column}.kontak-search{width:100%}}
@media(max-width:560px){.kontak-grid{grid-template-columns:1fr}.kontak-header h1{font-size:21px}.kontak-content{padding:0 15px 20px}}
</style>

<div class="kontak-content">

    <div class="kontak-header">
        <div>
            <h1>Kelola Informasi Kontak</h1>
            <p>Atur informasi WhatsApp dan media sosial resmi PT Citra Abadi Bermartabat.</p>
        </div>

        <a href="<?= base_url('admin/kontak/tambah') ?>" class="btn-kontak-tambah">
            <i class="fa-solid fa-plus"></i> Tambah Kontak
        </a>
    </div>

    <?php if ($this->session->flashdata('success')): ?>
        <div class="kontak-alert success">
            <i class="fa-solid fa-circle-check"></i>
            <?= html_escape($this->session->flashdata('success')) ?>
        </div>
    <?php endif; ?>

    <?php if ($this->session->flashdata('error')): ?>
        <div class="kontak-alert error">
            <i class="fa-solid fa-circle-exclamation"></i>
            <?= html_escape($this->session->flashdata('error')) ?>
        </div>
    <?php endif; ?>

    <div class="kontak-tabs">
        <a href="<?= base_url('admin/kontak') ?>" class="kontak-tab active">
            <i class="fa-solid fa-address-book"></i> Informasi Kontak
        </a>
        <a href="<?= base_url('admin/kontak/pesan') ?>" class="kontak-tab">
            <i class="fa-solid fa-inbox"></i> Pesan Masuk
        </a>
    </div>

    <div class="kontak-toolbar">
        <h2>Daftar Kontak Perusahaan</h2>
        <input type="text" id="cariKontak" class="kontak-search" placeholder="Cari platform atau akun...">
    </div>

    <div class="kontak-grid" id="kontakGrid">

        <?php if (!empty($kontak)): ?>

            <?php foreach ($kontak as $item): ?>

                <article class="kontak-card" data-cari="<?= html_escape(strtolower($item['nama_platform'].' '.$item['nama_akun'].' '.$item['informasi'])) ?>">

                    <div class="kontak-card-body">

                        <div class="kontak-card-icon">
                            <i class="<?= html_escape($item['ikon'] ?: 'fa-solid fa-address-book') ?>"></i>
                        </div>

                        <h3><?= html_escape($item['nama_platform']) ?></h3>

                        <div class="akun"><?= html_escape($item['nama_akun']) ?></div>

                        <p><?= html_escape($item['informasi'] ?: 'Belum ada keterangan kontak.') ?></p>

                        <span class="kontak-status <?= $item['status'] === 'Aktif' ? 'aktif' : 'nonaktif' ?>">
                            <?= html_escape($item['status']) ?>
                        </span>

                        <div class="kontak-url">
                            <?= html_escape($item['url']) ?>
                        </div>

                        <div class="kontak-actions">
                            <a href="<?= base_url('admin/kontak/edit/'.$item['id_kontak']) ?>" class="btn-card btn-edit">
                                <i class="fa-solid fa-pen"></i> Edit
                            </a>

                            <form method="post" action="<?= base_url('admin/kontak/hapus/'.$item['id_kontak']) ?>" style="flex:1" onsubmit="return confirm('Yakin ingin menghapus kontak ini?')">
                                <button type="submit" class="btn-card btn-delete" style="width:100%">
                                    <i class="fa-solid fa-trash"></i> Hapus
                                </button>
                            </form>
                        </div>

                    </div>
                </article>

            <?php endforeach; ?>

        <?php else: ?>

            <div class="kontak-empty">
                <i class="fa-regular fa-address-book"></i>
                <h3>Belum Ada Informasi Kontak</h3>
                <p>Tambahkan kontak perusahaan melalui tombol Tambah Kontak.</p>
            </div>

        <?php endif; ?>

    </div>

    <div id="kontakTidakDitemukan" class="kontak-empty" style="display:none;margin-top:20px">
        <i class="fa-solid fa-magnifying-glass"></i>
        <h3>Kontak Tidak Ditemukan</h3>
        <p>Coba gunakan kata pencarian lainnya.</p>
    </div>

</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const cari = document.getElementById('cariKontak');
    const kartu = document.querySelectorAll('.kontak-card');
    const kosong = document.getElementById('kontakTidakDitemukan');

    cari.addEventListener('input', function () {
        const kata = cari.value.toLowerCase().trim();
        let tampil = 0;

        kartu.forEach(function (item) {
            const cocok = (item.dataset.cari || '').includes(kata);
            item.style.display = cocok ? '' : 'none';
            if (cocok) tampil++;
        });

        kosong.style.display = (kartu.length > 0 && tampil === 0) ? 'block' : 'none';
    });
});
</script>

<?php include(APPPATH . 'views/layout/foot.php'); ?>
