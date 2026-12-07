
<?php include(APPPATH . 'views/layout/head.php'); ?>

<style>
.pesan-content{padding:0 30px 30px;color:#17345f}
.pesan-header{background:linear-gradient(120deg,#0b3479,#164b9b);color:#fff;padding:28px 35px;border-radius:16px;margin-bottom:25px;display:flex;justify-content:space-between;align-items:center;gap:20px}
.pesan-header h1{font-size:24px;font-weight:700;margin:0 0 7px}
.pesan-header p{font-size:13px;color:#e1eaff;margin:0}
.pesan-tabs{display:flex;gap:10px;margin-bottom:22px;flex-wrap:wrap}
.pesan-tab{padding:11px 17px;border-radius:9px;text-decoration:none;font-size:12px;font-weight:700;background:#fff;color:#536b89;border:1px solid #e1e8f1}
.pesan-tab.active{background:#0b3479;color:#fff;border-color:#0b3479}
.pesan-alert{padding:13px 17px;border-radius:9px;margin-bottom:20px;font-size:13px}
.pesan-alert.success{background:#e9f9ef;color:#168044;border:1px solid #bce8cb}
.pesan-alert.error{background:#fff0f0;color:#c52b35;border:1px solid #f3c5c5}
.pesan-toolbar{display:flex;justify-content:space-between;align-items:center;gap:15px;flex-wrap:wrap;margin-bottom:20px}
.pesan-toolbar h2{font-size:18px;font-weight:700;margin:0}
.pesan-filter{display:flex;gap:10px;flex-wrap:wrap}
.pesan-search,.pesan-select{height:42px;border:1px solid #dce5f1;background:#fff;border-radius:9px;padding:0 13px;outline:none;color:#334b6e;font-size:12px}
.pesan-search{width:230px}
.pesan-select{min-width:160px}
.pesan-search:focus,.pesan-select:focus{border-color:#2360b4;box-shadow:0 0 0 3px rgba(35,96,180,.09)}
.pesan-summary{display:flex;align-items:center;gap:9px;margin-bottom:17px;font-size:12px;color:#74849b}
.pesan-summary strong{color:#17345f}
.pesan-table-wrap{background:#fff;border:1px solid #e7edf5;border-radius:14px;overflow-x:auto;box-shadow:0 4px 13px rgba(20,48,86,.045)}
.pesan-table{width:100%;border-collapse:collapse;min-width:760px}
.pesan-table th{background:#f5f8fc;color:#526783;font-size:11px;text-align:left;padding:15px 16px;font-weight:700;white-space:nowrap}
.pesan-table td{padding:15px 16px;border-top:1px solid #edf1f6;font-size:12px;color:#526783;vertical-align:middle}
.pesan-table td strong{color:#17345f;font-size:12px}
.pesan-subject{max-width:210px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
.pesan-status{display:inline-flex;padding:5px 10px;border-radius:20px;font-size:10px;font-weight:700;white-space:nowrap}
.status-baru{background:#e8efff;color:#2456b2}
.status-dibaca{background:#fff3df;color:#c27b08}
.status-ditindaklanjuti{background:#e5f7ed;color:#21804c}
.status-selesai{background:#edf0f5;color:#64748b}
.pesan-action{display:inline-flex;align-items:center;gap:6px;padding:8px 11px;border-radius:8px;background:#e8f0ff;color:#1750a0;text-decoration:none;font-size:11px;font-weight:700;white-space:nowrap}
.pesan-action:hover{background:#1750a0;color:#fff}
.pesan-empty{text-align:center;padding:55px 20px;color:#8796aa}
.pesan-empty i{font-size:42px;color:#b8c7db;margin-bottom:13px}
.pesan-empty h3{font-size:16px;color:#345274;font-weight:700}
.pesan-empty p{font-size:12px;margin:0}
@media(max-width:768px){.pesan-content{padding:0 20px 25px}.pesan-header{padding:23px 20px;align-items:flex-start;flex-direction:column}.pesan-toolbar{align-items:flex-start;flex-direction:column}.pesan-filter{width:100%}.pesan-search,.pesan-select{flex:1;min-width:0;width:100%}}
@media(max-width:560px){.pesan-content{padding:0 15px 20px}.pesan-header h1{font-size:21px}.pesan-filter{flex-direction:column}}
</style>

<div class="pesan-content">

    <div class="pesan-header">
        <div>
            <h1>Pesan Masuk</h1>
            <p>Kelola pertanyaan dan pesan dari pengunjung website PT Citra Abadi Bermartabat.</p>
        </div>
    </div>

    <?php if ($this->session->flashdata('success')): ?>
        <div class="pesan-alert success">
            <i class="fa-solid fa-circle-check"></i>
            <?= html_escape($this->session->flashdata('success')) ?>
        </div>
    <?php endif; ?>

    <?php if ($this->session->flashdata('error')): ?>
        <div class="pesan-alert error">
            <i class="fa-solid fa-circle-exclamation"></i>
            <?= html_escape($this->session->flashdata('error')) ?>
        </div>
    <?php endif; ?>

    <div class="pesan-tabs">
        <a href="<?= base_url('admin/kontak') ?>" class="pesan-tab">
            <i class="fa-solid fa-address-book"></i> Informasi Kontak
        </a>
        <a href="<?= base_url('admin/kontak/pesan') ?>" class="pesan-tab active">
            <i class="fa-solid fa-inbox"></i> Pesan Masuk
        </a>
    </div>

    <div class="pesan-toolbar">
        <h2>Daftar Pertanyaan Pengunjung</h2>

        <form method="get" action="<?= base_url('admin/kontak/pesan') ?>" class="pesan-filter">
            <input
                type="text"
                name="cari"
                class="pesan-search"
                placeholder="Cari nama, nomor, subjek..."
                value="<?= html_escape($cari) ?>"
            >

            <select name="status" class="pesan-select" onchange="this.form.submit()">
                <option value="">Semua Status</option>
                <option value="Baru" <?= $status_filter === 'Baru' ? 'selected' : '' ?>>Baru</option>
                <option value="Dibaca" <?= $status_filter === 'Dibaca' ? 'selected' : '' ?>>Dibaca</option>
                <option value="Ditindaklanjuti" <?= $status_filter === 'Ditindaklanjuti' ? 'selected' : '' ?>>Ditindaklanjuti</option>
                <option value="Selesai" <?= $status_filter === 'Selesai' ? 'selected' : '' ?>>Selesai</option>
            </select>

            <button type="submit" class="pesan-action">
                <i class="fa-solid fa-magnifying-glass"></i> Cari
            </button>
        </form>
    </div>

    <div class="pesan-summary">
        <i class="fa-solid fa-envelope"></i>
        Total pesan: <strong><?= count($pesan) ?></strong>
        <span>|</span>
        Pesan baru: <strong><?= (int) $jumlah_baru ?></strong>
    </div>

    <div class="pesan-table-wrap">

        <?php if (!empty($pesan)): ?>

            <table class="pesan-table">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Pengirim</th>
                        <th>Nomor WhatsApp</th>
                        <th>Subjek</th>
                        <th>Tanggal</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    <?php foreach ($pesan as $i => $item): ?>

                        <?php
                            $status = $item['status'] ?: 'Baru';
                            $statusClass = 'status-baru';

                            if ($status === 'Dibaca') {
                                $statusClass = 'status-dibaca';
                            } elseif ($status === 'Ditindaklanjuti') {
                                $statusClass = 'status-ditindaklanjuti';
                            } elseif ($status === 'Selesai') {
                                $statusClass = 'status-selesai';
                            }
                        ?>

                        <tr>
                            <td><?= $i + 1 ?></td>

                            <td>
                                <strong><?= html_escape($item['nama']) ?></strong><br>
                                <small><?= html_escape($item['email']) ?></small>
                            </td>

                            <td><?= html_escape($item['nomor_telepon']) ?></td>

                            <td>
                                <div class="pesan-subject">
                                    <?= html_escape($item['subjek']) ?>
                                </div>
                            </td>

                            <td>
                                <?= !empty($item['dikirim_pada'])
                                    ? date('d M Y H:i', strtotime($item['dikirim_pada']))
                                    : '-' ?>
                            </td>

                            <td>
                                <span class="pesan-status <?= $statusClass ?>">
                                    <?= html_escape($status) ?>
                                </span>
                            </td>

                            <td>
                                <a href="<?= base_url('admin/kontak/detail/'.$item['id_pesan']) ?>" class="pesan-action">
                                    <i class="fa-solid fa-eye"></i> Detail
                                </a>
                            </td>
                        </tr>

                    <?php endforeach; ?>
                </tbody>
            </table>

        <?php else: ?>

            <div class="pesan-empty">
                <i class="fa-regular fa-envelope-open"></i>
                <h3>Belum Ada Pesan Masuk</h3>
                <p>Pesan dari pengunjung akan muncul di halaman ini.</p>
            </div>

        <?php endif; ?>

    </div>

</div>

<?php include(APPPATH . 'views/layout/foot.php'); ?>
