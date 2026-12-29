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
    .btn-story-add {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 11px 20px;
        border-radius: 10px;
        background: #fbbf24;
        color: #0a2f6c;
        font-size: 13px;
        font-weight: 700;
        text-decoration: none;
        flex-shrink: 0;
    }
    .btn-story-add:hover { background: #fcd34d; color: #0a2f6c; }
    .story-card {
        background: #fff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 24px;
        box-shadow: 0 8px 24px rgba(15,23,42,.04);
    }
    .story-thumb {
        width: 58px;
        height: 58px;
        border-radius: 50%;
        object-fit: cover;
        border: 3px solid #fbbf24;
        padding: 2px;
        background: #fff;
    }
    .badge-live {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 5px 10px;
        border-radius: 999px;
        font-size: 11px;
        font-weight: 700;
        background: #ecfdf5;
        color: #065f46;
    }
    .badge-expired {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 5px 10px;
        border-radius: 999px;
        font-size: 11px;
        font-weight: 700;
        background: #fef2f2;
        color: #991b1b;
    }
    .badge-off {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 5px 10px;
        border-radius: 999px;
        font-size: 11px;
        font-weight: 700;
        background: #f1f5f9;
        color: #475569;
    }
    @media (max-width: 768px) {
        .story-content { padding: 0 16px 24px; }
        .story-header { padding: 22px 20px; }
    }
</style>

<div class="story-content">
    <div class="story-header">
        <div>
            <h1>Kelola Story (24 Jam)</h1>
            <p>Story yang aktif akan tampil di halaman Beranda seperti Story WhatsApp dan otomatis hilang setelah 24 jam.</p>
        </div>
        <a href="<?= base_url('admin/story/tambah') ?>" class="btn-story-add">
            <i class="fa-solid fa-plus"></i>
            Tambah Story
        </a>
    </div>

    <?php if ($this->session->flashdata('success')) : ?>
        <div id="alertMessage" class="alert alert-success rounded-3 mb-3">
            <?= html_escape($this->session->flashdata('success')) ?>
        </div>
    <?php endif; ?>
    <?php if ($this->session->flashdata('error')) : ?>
        <div id="alertMessage" class="alert alert-danger rounded-3 mb-3">
            <?= html_escape($this->session->flashdata('error')) ?>
        </div>
    <?php endif; ?>

    <div class="story-card">
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead>
                    <tr>
                        <th style="width:60px;">No</th>
                        <th style="width:80px;">Media</th>
                        <th>Judul &amp; Caption</th>
                        <th>Masa Tayang (24 Jam)</th>
                        <th>Status</th>
                        <th style="width:230px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($story_list)) : ?>
                        <?php foreach ($story_list as $i => $row) :
                            $nowTs = time();
                            $expTs = strtotime($row['expires_at']);
                            $sisaDetik = $expTs - $nowTs;
                            $isExpired = $sisaDetik <= 0;
                            $sisaJam = $isExpired ? 0 : floor($sisaDetik / 3600);
                            $sisaMenit = $isExpired ? 0 : floor(($sisaDetik % 3600) / 60);
                        ?>
                            <tr>
                                <td><?= $i + 1 ?></td>
                                <td>
                                    <?php if (($row['tipe_media'] ?? 'image') === 'video') : ?>
                                        <span class="badge bg-primary">Video</span>
                                    <?php else : ?>
                                        <img src="<?= base_url('assets/uploads/story/' . $row['media']) ?>"
                                             alt="<?= html_escape($row['judul']) ?>"
                                             class="story-thumb">
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <strong style="color:#0a2f6c;"><?= html_escape($row['judul']) ?></strong>
                                    <?php if (!empty($row['caption'])) : ?>
                                        <div class="text-muted small mt-1"><?= html_escape(character_limiter($row['caption'], 90)) ?></div>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if ($isExpired) : ?>
                                        <span class="badge-expired"><i class="fa-regular fa-clock"></i> Kedaluwarsa</span>
                                    <?php else : ?>
                                        <span class="badge-live"><i class="fa-regular fa-clock"></i> Sisa <?= $sisaJam ?>j <?= $sisaMenit ?>m</span>
                                    <?php endif; ?>
                                    <div class="text-muted" style="font-size:11px;margin-top:4px;">
                                        Berakhir: <?= date('d M Y H:i', $expTs) ?>
                                    </div>
                                </td>
                                <td>
                                    <?php if ($row['status'] === 'Aktif' && !$isExpired) : ?>
                                        <span class="badge-live">Tayang</span>
                                    <?php elseif ($row['status'] === 'Nonaktif') : ?>
                                        <span class="badge-off">Nonaktif</span>
                                    <?php else : ?>
                                        <span class="badge-expired">Selesai (24j)</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <div class="d-flex gap-1 flex-wrap">
                                        <a href="<?= base_url('admin/story/perpanjang/' . (int) $row['id_story']) ?>"
                                           class="btn btn-sm btn-outline-success"
                                           title="Perpanjang 24 Jam">
                                            <i class="fa-solid fa-rotate-right"></i> +24j
                                        </a>
                                        <a href="<?= base_url('admin/story/edit/' . (int) $row['id_story']) ?>"
                                           class="btn btn-sm btn-outline-primary">
                                            <i class="fa-solid fa-pen"></i> Edit
                                        </a>
                                        <a href="<?= base_url('admin/story/hapus/' . (int) $row['id_story']) ?>"
                                           class="btn btn-sm btn-outline-danger"
                                           onclick="return confirm('Hapus story ini?')">
                                            <i class="fa-solid fa-trash"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else : ?>
                        <tr>
                            <td colspan="6" class="text-center py-5 text-muted">
                                Belum ada story. Klik <strong>Tambah Story</strong> untuk membuat story 24 jam pertama.
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include(APPPATH . 'views/layout/foot.php'); ?>
