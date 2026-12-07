
<?php include(APPPATH . 'views/layout/head.php'); ?>

<?php
$nomorWA = preg_replace('/\D+/', '', $pesan['nomor_telepon']);

if (substr($nomorWA, 0, 1) === '0') {
    $nomorWA = '62' . substr($nomorWA, 1);
} elseif (substr($nomorWA, 0, 2) !== '62') {
    $nomorWA = '62' . $nomorWA;
}

$linkWA = 'https://wa.me/' . $nomorWA . '?text=' . rawurlencode(
    'Halo ' . $pesan['nama'] . ', kami dari PT Citra Abadi Bermartabat. Kami menghubungi Anda terkait pertanyaan yang telah dikirimkan melalui website kami.'
);
?>

<style>
.detail-pesan-content{padding:0 30px 30px;color:#17345f}
.detail-pesan-header{background:linear-gradient(120deg,#0b3479,#164b9b);color:#fff;padding:28px 35px;border-radius:16px;margin-bottom:25px}
.detail-pesan-header h1{font-size:24px;font-weight:700;margin:0 0 7px}
.detail-pesan-header p{font-size:13px;color:#e1eaff;margin:0}
.detail-pesan-card{background:#fff;border:1px solid #e7edf5;border-radius:14px;padding:25px;box-shadow:0 4px 13px rgba(20,48,86,.045)}
.detail-pesan-grid{display:grid;grid-template-columns:1fr 1fr;gap:20px}
.detail-pesan-item{margin-bottom:20px}
.detail-pesan-item label{display:block;font-size:11px;font-weight:700;color:#8796aa;margin-bottom:7px;text-transform:uppercase}
.detail-pesan-item div{font-size:13px;color:#17345f;font-weight:600;overflow-wrap:anywhere}
.detail-pesan-message{background:#f6f8fc;border:1px solid #e7edf5;border-radius:10px;padding:18px;font-size:13px;line-height:1.8;color:#526783;white-space:pre-wrap;overflow-wrap:anywhere}
.detail-pesan-actions{display:flex;gap:10px;flex-wrap:wrap;margin-top:22px;padding-top:20px;border-top:1px solid #edf1f6}
.detail-btn{display:inline-flex;align-items:center;justify-content:center;gap:7px;padding:11px 17px;border:0;border-radius:8px;text-decoration:none;font-size:12px;font-weight:700;cursor:pointer}
.detail-btn-wa{background:#168b58;color:#fff}
.detail-btn-wa:hover{background:#107447;color:#fff}
.detail-btn-back{background:#edf2f8;color:#526783}
.detail-btn-primary{background:#ffa412;color:#102e5c}
.detail-btn-primary:hover{background:#ffb52e;color:#102e5c}
.detail-status{width:100%;max-width:260px;border:1px solid #dce5f1;border-radius:8px;padding:10px;font-size:12px;color:#334b6e}
@media(max-width:768px){.detail-pesan-content{padding:0 15px 20px}.detail-pesan-header{padding:23px 20px}.detail-pesan-card{padding:18px}.detail-pesan-grid{grid-template-columns:1fr}.detail-pesan-actions{flex-direction:column}.detail-btn{width:100%}}
</style>

<div class="detail-pesan-content">

    <div class="detail-pesan-header">
        <h1>Detail Pesan Masuk</h1>
        <p>Baca pertanyaan dan tindak lanjuti pesan dari pengunjung.</p>
    </div>

    <?php if ($this->session->flashdata('success')): ?>
        <div class="pesan-alert success">
            <?= html_escape($this->session->flashdata('success')) ?>
        </div>
    <?php endif; ?>

    <div class="detail-pesan-card">

        <div class="detail-pesan-grid">

            <div class="detail-pesan-item">
                <label>Nama Pengirim</label>
                <div><?= html_escape($pesan['nama']) ?></div>
            </div>

            <div class="detail-pesan-item">
                <label>Email</label>
                <div><?= html_escape($pesan['email']) ?></div>
            </div>

            <div class="detail-pesan-item">
                <label>Nomor WhatsApp</label>
                <div><?= html_escape($pesan['nomor_telepon']) ?></div>
            </div>

            <div class="detail-pesan-item">
                <label>Waktu Pengiriman</label>
                <div>
                    <?= !empty($pesan['dikirim_pada'])
                        ? date('d F Y, H:i', strtotime($pesan['dikirim_pada']))
                        : '-' ?>
                </div>
            </div>

        </div>

        <div class="detail-pesan-item">
            <label>Subjek Pertanyaan</label>
            <div><?= html_escape($pesan['subjek']) ?></div>
        </div>

        <div class="detail-pesan-item">
            <label>Isi Pesan</label>
            <div class="detail-pesan-message"><?= html_escape($pesan['pesan']) ?></div>
        </div>

        <div class="detail-pesan-item">
            <label>Status Pesan</label>

            <form method="post" action="<?= base_url('admin/kontak/update_status/'.$pesan['id_pesan']) ?>">

                <select name="status" class="detail-status">
                    <?php foreach (['Baru', 'Dibaca', 'Ditindaklanjuti', 'Selesai'] as $status): ?>
                        <option value="<?= $status ?>" <?= $pesan['status'] === $status ? 'selected' : '' ?>>
                            <?= $status ?>
                        </option>
                    <?php endforeach; ?>
                </select>

                <button type="submit" class="detail-btn detail-btn-primary" style="margin-top:10px">
                    <i class="fa-solid fa-floppy-disk"></i> Simpan Status
                </button>

            </form>
        </div>

        <div class="detail-pesan-actions">

            <?php if (!empty($nomorWA)): ?>
                <a
                    href="<?= html_escape($linkWA) ?>"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="detail-btn detail-btn-wa"
                >
                    <i class="fa-brands fa-whatsapp"></i>
                    Hubungi via WhatsApp
                </a>
            <?php endif; ?>

            <a href="<?= base_url('admin/kontak/pesan') ?>" class="detail-btn detail-btn-back">
                <i class="fa-solid fa-arrow-left"></i> Kembali
            </a>

            <form method="post" action="<?= base_url('admin/kontak/hapus_pesan/'.$pesan['id_pesan']) ?>" onsubmit="return confirm('Yakin ingin menghapus pesan ini?')">
                <button type="submit" class="detail-btn" style="background:#fff0f0;color:#d33a42">
                    <i class="fa-solid fa-trash"></i> Hapus Pesan
                </button>
            </form>

        </div>

    </div>
</div>

<?php include(APPPATH . 'views/layout/foot.php'); ?>
