<style>
.anggota-content {
    padding: 0 30px 30px;
    color: #17345f;
}
.anggota-header {
    color: #fff;
    padding: 28px 35px;
    border-radius: 16px;
    margin-bottom: 24px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 20px;
    flex-wrap: wrap;
    box-shadow: 0 8px 24px rgba(10,47,108,.14);
}
.anggota-header h1 {
    font-size: 24px;
    font-weight: 700;
    margin: 0 0 6px;
    color: #fff;
}
.anggota-header p {
    font-size: 13px;
    color: rgba(255,255,255,.85);
    margin: 0;
}
.btn-tambah-anggota {
    background: #fbbf24;
    color: #0a2f6c;
    padding: 11px 20px;
    border-radius: 10px;
    font-size: 13px;
    font-weight: 700;
    text-decoration: none;
    white-space: nowrap;
    transition: .2s;
    display: inline-flex;
    align-items: center;
    gap: 8px;
}
.btn-tambah-anggota:hover {
    background: #fcd34d;
    color: #0a2f6c;
    transform: translateY(-2px);
}
.anggota-alert {
    padding: 13px 17px;
    border-radius: 10px;
    margin-bottom: 20px;
    font-size: 13px;
    font-weight: 500;
}
.anggota-alert.success { background: #ecfdf5; color: #065f46; border: 1px solid #a7f3d0; }
.anggota-alert.error { background: #fef2f2; color: #991b1b; border: 1px solid #fecaca; }

.anggota-toolbar {
    background: #fff;
    border: 1px solid #e2e8f0;
    border-radius: 14px;
    padding: 16px 20px;
    margin-bottom: 22px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 14px;
    flex-wrap: wrap;
    box-shadow: 0 4px 16px rgba(10,47,108,.04);
}
.anggota-tabs {
    display: flex;
    gap: 8px;
    flex-wrap: wrap;
}
.anggota-tab-btn {
    border: 1px solid #cbd5e1;
    background: #f8fafc;
    color: #334155;
    padding: 9px 16px;
    border-radius: 10px;
    font-size: 12px;
    font-weight: 700;
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    gap: 7px;
    transition: all .2s ease;
}
.anggota-tab-btn.active {
    background: #0a2f6c;
    border-color: #0a2f6c;
    color: #fff;
}
.anggota-filter-group {
    display: flex;
    gap: 10px;
    flex-wrap: wrap;
    align-items: center;
}
.anggota-search,
.anggota-select {
    height: 40px;
    border: 1px solid #cbd5e1;
    background: #fff;
    border-radius: 10px;
    padding: 0 13px;
    outline: none;
    color: #1e293b;
    font-size: 12px;
}
.anggota-search { width: 220px; }
.anggota-search:focus,
.anggota-select:focus {
    border-color: #0d47a1;
    box-shadow: 0 0 0 3px rgba(13,71,161,.1);
}

/* BAGAN HIERARKI PREVIEW */
.org-preview-card {
    background: #fff;
    border: 1px solid #e2e8f0;
    border-radius: 18px;
    padding: 28px 24px;
    box-shadow: 0 8px 26px rgba(10,47,108,.05);
    overflow-x: auto;
}
.org-level-section {
    margin-bottom: 28px;
    position: relative;
}
.org-level-section:last-child { margin-bottom: 0; }
.org-level-badge {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 5px 14px;
    border-radius: 999px;
    background: #eff6ff;
    color: #0a2f6c;
    font-size: 11px;
    font-weight: 700;
    margin-bottom: 14px;
    border: 1px solid #bfdbfe;
}
.org-nodes-row {
    display: flex;
    justify-content: center;
    flex-wrap: wrap;
    gap: 18px;
}
.org-node-card {
    width: 245px;
    background: #fff;
    border: 1.5px solid #e2e8f0;
    border-radius: 14px;
    padding: 16px;
    text-align: center;
    box-shadow: 0 6px 18px rgba(10,47,108,.06);
    position: relative;
    transition: transform .2s ease, border-color .2s ease;
}
.org-node-card.level-1 {
    border-color: #fbbf24;
    background: linear-gradient(180deg, #fffbeb 0%, #fff 45%);
}
.org-node-card:hover {
    transform: translateY(-3px);
    border-color: #0d47a1;
}
.org-node-avatar {
    width: 72px;
    height: 72px;
    border-radius: 50%;
    margin: 0 auto 10px;
    object-fit: cover;
    border: 3px solid #0a2f6c;
    background: #f1f5f9;
}
.org-node-placeholder {
    width: 72px;
    height: 72px;
    border-radius: 50%;
    margin: 0 auto 10px;
    background: #0a2f6c;
    color: #fbbf24;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 26px;
}
.org-node-jabatan {
    display: inline-block;
    padding: 3px 10px;
    border-radius: 999px;
    background: #fef3c7;
    color: #92400e;
    font-size: 10px;
    font-weight: 700;
    margin-bottom: 6px;
}
.org-node-card h4 {
    margin: 0 0 4px;
    font-size: 15px;
    font-weight: 700;
    color: #0a2f6c;
}
.org-node-meta {
    font-size: 11px;
    color: #64748b;
    margin-bottom: 10px;
}

/* GRID DAFTAR KELOLA */
.anggota-grid {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 20px;
}
.anggota-card {
    background: #fff;
    border: 1px solid #e2e8f0;
    border-radius: 16px;
    overflow: hidden;
    box-shadow: 0 6px 20px rgba(10,47,108,.05);
    display: flex;
    flex-direction: column;
    transition: transform .2s ease, box-shadow .2s ease;
}
.anggota-card:hover {
    transform: translateY(-3px);
    box-shadow: 0 12px 26px rgba(10,47,108,.10);
}
.anggota-image {
    height: 210px;
    background: linear-gradient(135deg, #0a2f6c, #0d47a1);
    display: flex;
    align-items: center;
    justify-content: center;
    overflow: hidden;
    position: relative;
}
.anggota-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    object-position: top center;
}
.anggota-level-pill {
    position: absolute;
    top: 12px;
    left: 12px;
    padding: 4px 10px;
    border-radius: 999px;
    background: #fbbf24;
    color: #0a2f6c;
    font-size: 10px;
    font-weight: 800;
}
.anggota-body {
    padding: 18px 20px;
    flex: 1;
    display: flex;
    flex-direction: column;
}
.anggota-body h3 {
    font-size: 17px;
    font-weight: 700;
    color: #0a2f6c;
    margin: 0 0 4px;
}
.anggota-role {
    font-size: 12px;
    font-weight: 700;
    color: #b45309;
    margin-bottom: 8px;
}
.anggota-info-row {
    font-size: 11px;
    color: #475569;
    margin-bottom: 4px;
}
.anggota-desc {
    font-size: 12px;
    color: #64748b;
    line-height: 1.6;
    margin: 8px 0 14px;
    flex: 1;
}
.anggota-actions {
    display: flex;
    gap: 8px;
    padding-top: 12px;
    border-top: 1px solid #f1f5f9;
}
@media (max-width: 992px) {
    .anggota-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
}
@media (max-width: 768px) {
    .anggota-content { padding: 0 16px 24px; }
    .anggota-header { padding: 22px 20px; }
    .anggota-grid { grid-template-columns: 1fr; }
    .anggota-search { width: 100%; }
}
</style>

<div class="anggota-content">
    <div class="anggota-header">
        <div>
            <h1>Jajaran Struktur Organisasi</h1>
            <p>Kelola susunan pimpinan, divisi, dan hubungan atasan–bawahan beserta pratinjau bagan yang tampil di website.</p>
        </div>
        <a href="<?= base_url('admin/anggota_struktur/tambah') ?>" class="btn-tambah-anggota">
            <i class="fa-solid fa-plus"></i>
            Tambah Anggota
        </a>
    </div>

    <?php if ($this->session->flashdata('success')) : ?>
        <div id="alertMessage" class="anggota-alert success">
            <?= html_escape($this->session->flashdata('success')) ?>
        </div>
    <?php endif; ?>
    <?php if ($this->session->flashdata('error')) : ?>
        <div id="alertMessage" class="anggota-alert error">
            <?= html_escape($this->session->flashdata('error')) ?>
        </div>
    <?php endif; ?>

    <div class="anggota-toolbar">
        <div class="anggota-tabs">
            <button type="button" class="anggota-tab-btn active" data-tab="bagan">
                <i class="fa-solid fa-sitemap"></i> Bagan Hierarki (Preview)
            </button>
            <button type="button" class="anggota-tab-btn" data-tab="daftar">
                <i class="fa-solid fa-address-card"></i> Daftar &amp; Kelola (<?= count($anggota) ?>)
            </button>
        </div>

        <div class="anggota-filter-group">
            <select id="filterDivisi" class="anggota-select">
                <option value="">Semua Divisi</option>
                <?php foreach ($divisi_list as $div) : ?>
                    <option value="<?= html_escape($div) ?>"><?= html_escape($div) ?></option>
                <?php endforeach; ?>
            </select>
            <input type="text" id="searchAnggota" class="anggota-search" placeholder="Cari nama atau jabatan...">
        </div>
    </div>

    <!-- TAB 1: PREVIEW BAGAN HIERARKI -->
    <div id="tabBagan" class="org-preview-card">
        <?php if (!empty($anggota)) : ?>
            <?php
            $byLevel = [1 => [], 2 => [], 3 => []];
            foreach ($anggota as $item) {
                $lvl = (int) ($item->level ?? 1);
                if (!isset($byLevel[$lvl])) $lvl = 1;
                $byLevel[$lvl][] = $item;
            }
            $levelTitles = [
                1 => 'Level 1 — Pimpinan Utama / Direksi',
                2 => 'Level 2 — Manajer / Kepala Divisi',
                3 => 'Level 3 — Koordinator / Tim Operasional'
            ];
            ?>
            <?php foreach ($byLevel as $lvl => $rows) : if (empty($rows)) continue; ?>
                <div class="org-level-section">
                    <span class="org-level-badge">
                        <i class="fa-solid fa-layer-group"></i>
                        <?= html_escape($levelTitles[$lvl]) ?>
                    </span>
                    <div class="org-nodes-row">
                        <?php foreach ($rows as $person) : ?>
                            <div class="org-node-card level-<?= $lvl ?>"
                                 data-search="<?= html_escape(strtolower($person->nama . ' ' . $person->jabatan . ' ' . ($person->divisi ?? ''))) ?>"
                                 data-divisi="<?= html_escape($person->divisi ?? '') ?>">
                                <?php if (!empty($person->foto)) : ?>
                                    <img src="<?= base_url('assets/uploads/anggota_struktur/' . $person->foto) ?>"
                                         alt="<?= html_escape($person->nama) ?>"
                                         class="org-node-avatar">
                                <?php else : ?>
                                    <div class="org-node-placeholder">
                                        <i class="fa-solid fa-user-tie"></i>
                                    </div>
                                <?php endif; ?>

                                <span class="org-node-jabatan"><?= html_escape($person->jabatan) ?></span>
                                <h4><?= html_escape($person->nama) ?></h4>
                                <div class="org-node-meta">
                                    <?= !empty($person->divisi) ? html_escape($person->divisi) : 'Direksi' ?>
                                    <?php if (!empty($person->nama_atasan)) : ?>
                                        <br><small>Di bawah: <strong><?= html_escape($person->nama_atasan) ?></strong></small>
                                    <?php endif; ?>
                                </div>
                                <div class="d-flex justify-content-center gap-1">
                                    <a href="<?= base_url('admin/anggota_struktur/edit/' . $person->id_anggota) ?>"
                                       class="btn btn-sm btn-outline-primary">
                                        <i class="fa-solid fa-pen"></i> Edit
                                    </a>
                                    <a href="<?= base_url('admin/anggota_struktur/hapus/' . $person->id_anggota) ?>"
                                       class="btn btn-sm btn-outline-danger"
                                       onclick="return confirm('Hapus anggota ini dari struktur?')">
                                        <i class="fa-solid fa-trash"></i>
                                    </a>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else : ?>
            <div class="text-center py-5 text-muted">
                Belum ada anggota struktur. Klik <strong>Tambah Anggota</strong> untuk mulai menyusun bagan.
            </div>
        <?php endif; ?>
    </div>

    <!-- TAB 2: DAFTAR & KELOLA -->
    <div id="tabDaftar" style="display:none;">
        <?php if (!empty($anggota)) : ?>
            <div class="anggota-grid">
                <?php foreach ($anggota as $person) : ?>
                    <article class="anggota-card"
                             data-search="<?= html_escape(strtolower($person->nama . ' ' . $person->jabatan . ' ' . ($person->divisi ?? ''))) ?>"
                             data-divisi="<?= html_escape($person->divisi ?? '') ?>">
                        <div class="anggota-image">
                            <?php if (!empty($person->foto)) : ?>
                                <img src="<?= base_url('assets/uploads/anggota_struktur/' . $person->foto) ?>"
                                     alt="<?= html_escape($person->nama) ?>">
                            <?php else : ?>
                                <i class="fa-solid fa-user-tie" style="font-size:48px;color:#fbbf24;"></i>
                            <?php endif; ?>
                            <span class="anggota-level-pill">Level <?= (int) ($person->level ?? 1) ?> • Urutan <?= (int) $person->urutan ?></span>
                        </div>

                        <div class="anggota-body">
                            <h3><?= html_escape($person->nama) ?></h3>
                            <div class="anggota-role"><?= html_escape($person->jabatan) ?></div>
                            <div class="anggota-info-row">
                                <i class="fa-solid fa-building-user me-1 text-primary"></i>
                                Divisi: <strong><?= html_escape($person->divisi ?: 'Direksi') ?></strong>
                            </div>
                            <?php if (!empty($person->nama_atasan)) : ?>
                                <div class="anggota-info-row">
                                    <i class="fa-solid fa-arrow-turn-up me-1 text-warning"></i>
                                    Atasan: <strong><?= html_escape($person->nama_atasan) ?></strong>
                                </div>
                            <?php endif; ?>
                            <?php if (!empty($person->deskripsi)) : ?>
                                <p class="anggota-desc"><?= html_escape($person->deskripsi) ?></p>
                            <?php else : ?>
                                <div style="flex:1;"></div>
                            <?php endif; ?>

                            <div class="anggota-actions">
                                <a href="<?= base_url('admin/anggota_struktur/edit/' . $person->id_anggota) ?>"
                                   class="btn btn-sm btn-outline-primary flex-fill">
                                    <i class="fa-solid fa-pen me-1"></i> Edit
                                </a>
                                <a href="<?= base_url('admin/anggota_struktur/hapus/' . $person->id_anggota) ?>"
                                   class="btn btn-sm btn-outline-danger"
                                   onclick="return confirm('Hapus anggota ini?')">
                                    <i class="fa-solid fa-trash"></i>
                                </a>
                            </div>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const tabBtns = document.querySelectorAll('.anggota-tab-btn');
    const tabBagan = document.getElementById('tabBagan');
    const tabDaftar = document.getElementById('tabDaftar');
    const searchInput = document.getElementById('searchAnggota');
    const filterDivisi = document.getElementById('filterDivisi');

    tabBtns.forEach(function (btn) {
        btn.addEventListener('click', function () {
            const target = this.getAttribute('data-tab');
            tabBtns.forEach(function (b) { b.classList.toggle('active', b === btn); });
            if (tabBagan) tabBagan.style.display = target === 'bagan' ? 'block' : 'none';
            if (tabDaftar) tabDaftar.style.display = target === 'daftar' ? 'block' : 'none';
        });
    });

    function applyFilter() {
        const q = (searchInput ? searchInput.value : '').trim().toLowerCase();
        const div = filterDivisi ? filterDivisi.value : '';
        document.querySelectorAll('.org-node-card, .anggota-card').forEach(function (card) {
            const matchQ = !q || (card.getAttribute('data-search') || '').includes(q);
            const matchDiv = !div || card.getAttribute('data-divisi') === div;
            card.style.display = (matchQ && matchDiv) ? '' : 'none';
        });
    }

    if (searchInput) searchInput.addEventListener('input', applyFilter);
    if (filterDivisi) filterDivisi.addEventListener('change', applyFilter);
});
</script>
