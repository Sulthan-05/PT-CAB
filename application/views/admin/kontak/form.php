<?php include(APPPATH . 'views/layout/head.php'); ?>

<?php
$presetIcons = [
    ['label' => 'WhatsApp', 'platform' => 'WhatsApp', 'icon' => 'fa-brands fa-whatsapp', 'hint' => 'https://wa.me/6281229080618'],
    ['label' => 'Instagram', 'platform' => 'Instagram', 'icon' => 'fa-brands fa-instagram', 'hint' => 'https://instagram.com/username'],
    ['label' => 'Facebook', 'platform' => 'Facebook', 'icon' => 'fa-brands fa-facebook', 'hint' => 'https://facebook.com/halaman'],
    ['label' => 'LinkedIn', 'platform' => 'LinkedIn', 'icon' => 'fa-brands fa-linkedin', 'hint' => 'https://linkedin.com/company/...'],
    ['label' => 'YouTube', 'platform' => 'YouTube', 'icon' => 'fa-brands fa-youtube', 'hint' => 'https://youtube.com/@channel'],
    ['label' => 'TikTok', 'platform' => 'TikTok', 'icon' => 'fa-brands fa-tiktok', 'hint' => 'https://tiktok.com/@username'],
    ['label' => 'Discord', 'platform' => 'Discord', 'icon' => 'fa-brands fa-discord', 'hint' => 'https://discord.gg/...'],
    ['label' => 'Telegram', 'platform' => 'Telegram', 'icon' => 'fa-brands fa-telegram', 'hint' => 'https://t.me/username'],
    ['label' => 'Email', 'platform' => 'Email', 'icon' => 'fa-solid fa-envelope', 'hint' => 'mailto:email@perusahaan.com'],
    ['label' => 'Telepon', 'platform' => 'Telepon', 'icon' => 'fa-solid fa-phone', 'hint' => 'tel:+6281229080618'],
    ['label' => 'Website', 'platform' => 'Website', 'icon' => 'fa-solid fa-globe', 'hint' => 'https://...'],
    ['label' => 'Shopee / Toko', 'platform' => 'Shopee', 'icon' => 'fa-solid fa-bag-shopping', 'hint' => 'https://shopee.co.id/...'],
];
$currentIcon = !empty($kontak['ikon']) ? $kontak['ikon'] : 'fa-brands fa-whatsapp';
?>

<style>
.kontak-form-content{padding:0 30px 30px;color:#17345f}
.kontak-form-header{color:#fff;padding:28px 35px;border-radius:16px;margin-bottom:24px;display:flex;align-items:center;justify-content:space-between;gap:16px;flex-wrap:wrap;box-shadow:0 8px 24px rgba(10,47,108,.14)}
.kontak-form-header h1{font-size:24px;font-weight:700;margin:0 0 6px;color:#fff}
.kontak-form-header p{font-size:13px;color:rgba(255,255,255,.85);margin:0}
.kontak-form-card{background:#fff;border:1px solid #e2e8f0;border-radius:16px;padding:28px;box-shadow:0 8px 24px rgba(10,47,108,.05);width:100%}
.kontak-form-group{margin-bottom:18px}
.kontak-form-group label{display:block;font-size:12px;font-weight:700;color:#0a2f6c;margin-bottom:8px}
.kontak-control{width:100%;border:1px solid #cbd5e1;border-radius:10px;padding:11px 14px;font-size:13px;color:#1e293b;outline:none;background:#fff}
.kontak-control:focus{border-color:#0d47a1;box-shadow:0 0 0 3px rgba(13,71,161,.12)}
.kontak-form-hint{color:#64748b;font-size:11px;margin-top:6px}
.kontak-form-alert{padding:13px 17px;border-radius:10px;margin-bottom:20px;font-size:13px;background:#fef2f2;color:#991b1b;border:1px solid #fecaca}

.icon-picker-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(125px,1fr));gap:10px;margin-bottom:12px}
.icon-pick-btn{display:flex;align-items:center;gap:9px;padding:10px 12px;border:1.5px solid #e2e8f0;border-radius:10px;background:#f8fafc;color:#334155;font-size:12px;font-weight:600;cursor:pointer;transition:all .18s ease;text-align:left}
.icon-pick-btn i{font-size:16px;color:#0a2f6c;width:20px;text-align:center}
.icon-pick-btn:hover{border-color:#0d47a1;background:#eff6ff;color:#0a2f6c}
.icon-pick-btn.active{border-color:#fbbf24;background:#fffbeb;color:#0a2f6c;font-weight:700;box-shadow:0 4px 12px rgba(251,191,36,.2)}
.icon-pick-btn.active i{color:#d97706}

.kontak-preview-box{background:linear-gradient(135deg,#f8fafc,#eff6ff);border:1px dashed #cbd5e1;border-radius:14px;padding:18px;margin-top:10px}
.kontak-preview-card{background:#fff;border:1px solid #e2e8f0;border-radius:14px;padding:18px;max-width:320px;box-shadow:0 8px 20px rgba(10,47,108,.06)}
.kontak-preview-head{display:flex;align-items:center;gap:12px;margin-bottom:10px}
.kontak-preview-icon{width:44px;height:44px;border-radius:12px;background:linear-gradient(135deg,#0a2f6c,#0d47a1);color:#fbbf24;display:inline-flex;align-items:center;justify-content:center;font-size:20px;flex-shrink:0}
.kontak-preview-head strong{display:block;color:#0a2f6c;font-size:14px;font-weight:800}
.kontak-preview-head span{display:block;color:#0d47a1;font-size:12px;font-weight:600}
.kontak-preview-desc{margin:0;color:#64748b;font-size:12px;line-height:1.5}

.kontak-form-actions{display:flex;justify-content:flex-end;gap:10px;border-top:1px solid #f1f5f9;padding-top:20px;margin-top:12px}
.btn-form{border:0;border-radius:10px;padding:11px 20px;font-size:13px;font-weight:700;text-decoration:none;cursor:pointer}
.btn-primary{background:#0a2f6c;color:#fff}
.btn-primary:hover{background:#0d47a1;color:#fff}
.btn-secondary{background:#f1f5f9;color:#475569}
@media(max-width:768px){.kontak-form-content{padding:0 15px 20px}.kontak-form-header{padding:22px 20px}.kontak-form-card{padding:18px}.kontak-form-actions{flex-direction:column}.btn-form{text-align:center}}
</style>

<div class="kontak-form-content">
    <div class="kontak-form-header">
        <div>
            <h1><?= html_escape($judul_form) ?></h1>
            <p>Pilih ikon platform dengan mudah dan lengkapi detail kontak resmi perusahaan.</p>
        </div>
        <a href="<?= base_url('admin/kontak') ?>" class="btn btn-light fw-bold btn-sm px-3 py-2">
            <i class="fa-solid fa-arrow-left me-1"></i> Kembali
        </a>
    </div>

    <?php if ($this->session->flashdata('error')): ?>
        <div class="kontak-form-alert">
            <i class="fa-solid fa-circle-exclamation me-1"></i>
            <?= html_escape($this->session->flashdata('error')) ?>
        </div>
    <?php endif; ?>

    <div class="kontak-form-card">
        <form method="post" action="<?= $aksi === 'tambah' ? base_url('admin/kontak/simpan') : base_url('admin/kontak/update/'.$kontak['id_kontak']) ?>">

            <div class="kontak-form-group">
                <label>Pilih Ikon Platform (Tinggal Klik)</label>
                <div class="icon-picker-grid" id="kontakIconPicker">
                    <?php foreach ($presetIcons as $p): ?>
                        <button type="button"
                                class="icon-pick-btn <?= $currentIcon === $p['icon'] ? 'active' : '' ?>"
                                data-icon="<?= html_escape($p['icon']) ?>"
                                data-platform="<?= html_escape($p['platform']) ?>"
                                data-hint="<?= html_escape($p['hint']) ?>">
                            <i class="<?= html_escape($p['icon']) ?>"></i>
                            <span><?= html_escape($p['label']) ?></span>
                        </button>
                    <?php endforeach; ?>
                </div>
                <input type="text" id="inputIkon" name="ikon" class="kontak-control" placeholder="fa-brands fa-whatsapp" value="<?= html_escape($currentIcon) ?>">
                <div class="kontak-form-hint">Klik salah satu tombol di atas, atau isi manual jika menggunakan ikon Font Awesome lainnya.</div>
            </div>

            <div class="row g-3">
                <div class="col-md-6">
                    <div class="kontak-form-group">
                        <label>Nama Platform *</label>
                        <input type="text" id="inputPlatform" name="nama_platform" class="kontak-control" placeholder="Contoh: WhatsApp" value="<?= html_escape($kontak['nama_platform']) ?>" required>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="kontak-form-group">
                        <label>Nama Akun / Nomor *</label>
                        <input type="text" id="inputAkun" name="nama_akun" class="kontak-control" placeholder="Contoh: +62 812-2908-0618" value="<?= html_escape($kontak['nama_akun']) ?>" required>
                    </div>
                </div>
            </div>

            <div class="row g-3">
                <div class="col-md-8">
                    <div class="kontak-form-group">
                        <label>URL / Tautan</label>
                        <input type="url" id="inputUrl" name="url" class="kontak-control" placeholder="https://wa.me/6281229080618" value="<?= html_escape($kontak['url']) ?>">
                        <div class="kontak-form-hint" id="hintUrl">Tautan yang dibuka saat kartu kontak diklik oleh pengunjung.</div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="kontak-form-group">
                        <label>Status</label>
                        <select name="status" class="kontak-control" required>
                            <option value="Aktif" <?= $kontak['status'] === 'Aktif' ? 'selected' : '' ?>>Aktif (Tampilkan)</option>
                            <option value="Nonaktif" <?= $kontak['status'] === 'Nonaktif' ? 'selected' : '' ?>>Nonaktif (Sembunyikan)</option>
                        </select>
                    </div>
                </div>
            </div>

            <div class="kontak-form-group">
                <label>Keterangan Singkat</label>
                <textarea id="inputInfo" name="informasi" class="kontak-control" rows="3" placeholder="Keterangan singkat yang muncul di kartu kontak..."><?= html_escape($kontak['informasi']) ?></textarea>
            </div>

            <div class="kontak-preview-box">
                <div class="small fw-bold text-muted mb-2">Pratinjau Tampilan di Halaman Publik:</div>
                <div class="kontak-preview-card">
                    <div class="kontak-preview-head">
                        <div class="kontak-preview-icon"><i id="prevIcon" class="<?= html_escape($currentIcon) ?>"></i></div>
                        <div>
                            <strong id="prevPlatform"><?= html_escape($kontak['nama_platform'] ?: 'WhatsApp') ?></strong>
                            <span id="prevAkun"><?= html_escape($kontak['nama_akun'] ?: '+62 812-2908-0618') ?></span>
                        </div>
                    </div>
                    <p class="kontak-preview-desc" id="prevInfo"><?= html_escape($kontak['informasi'] ?: 'Hubungi kami melalui kanal resmi PT Citra Abadi Bermartabat.') ?></p>
                </div>
            </div>

            <div class="kontak-form-actions">
                <a href="<?= base_url('admin/kontak') ?>" class="btn-form btn-secondary">Batal</a>
                <button type="submit" class="btn-form btn-primary">
                    <i class="fa-solid fa-floppy-disk me-1"></i>
                    <?= $aksi === 'tambah' ? 'Simpan Kontak' : 'Simpan Perubahan' ?>
                </button>
            </div>

        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const picker = document.getElementById('kontakIconPicker');
    const inIkon = document.getElementById('inputIkon');
    const inPlatform = document.getElementById('inputPlatform');
    const inAkun = document.getElementById('inputAkun');
    const inUrl = document.getElementById('inputUrl');
    const inInfo = document.getElementById('inputInfo');

    const prevIcon = document.getElementById('prevIcon');
    const prevPlatform = document.getElementById('prevPlatform');
    const prevAkun = document.getElementById('prevAkun');
    const prevInfo = document.getElementById('prevInfo');

    function syncPreview() {
        if (prevIcon && inIkon) prevIcon.className = inIkon.value.trim() || 'fa-solid fa-link';
        if (prevPlatform && inPlatform) prevPlatform.textContent = inPlatform.value.trim() || 'Nama Platform';
        if (prevAkun && inAkun) prevAkun.textContent = inAkun.value.trim() || 'Nama Akun / Nomor';
        if (prevInfo && inInfo) prevInfo.textContent = inInfo.value.trim() || 'Keterangan singkat kontak...';
    }

    if (picker) {
        picker.addEventListener('click', function (e) {
            const btn = e.target.closest('.icon-pick-btn');
            if (!btn) return;
            picker.querySelectorAll('.icon-pick-btn').forEach(b => b.classList.remove('active'));
            btn.classList.add('active');

            const icon = btn.getAttribute('data-icon') || '';
            const platform = btn.getAttribute('data-platform') || '';
            const hint = btn.getAttribute('data-hint') || '';

            if (inIkon) inIkon.value = icon;
            if (inPlatform && (!inPlatform.value.trim() || <?= $aksi === 'tambah' ? 'true' : 'false' ?>)) {
                inPlatform.value = platform;
            }
            if (inUrl && hint) inUrl.placeholder = hint;
            syncPreview();
        });
    }

    [inIkon, inPlatform, inAkun, inInfo].forEach(function (el) {
        if (el) el.addEventListener('input', syncPreview);
    });
});
</script>

<?php include(APPPATH . 'views/layout/foot.php'); ?>
