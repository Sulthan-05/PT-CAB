<?php
defined('BASEPATH') OR exit('No direct script access allowed');

$cabProdukImage = function ($path) {
    $path = trim((string) $path);

    if ($path === '') {
        return base_url('assets/images/pabrik-cab.webp');
    }

    if (preg_match('/^https?:\/\//i', $path)) {
        return $path;
    }

    return base_url(ltrim($path, '/'));
};

$cabProdukDetailUrl = function ($produk) {
    $slug = trim((string) ($produk['slug'] ?? ''));

    if ($slug === '') {
        $slug = (string) $produk['id_produk'];
    }

    return base_url('produk/' . rawurlencode($slug));
};

$cabProdukKategoriUrl = function ($id) use ($keyword) {
    $url = base_url('produk') . '?kategori=' . (int) $id;

    if (!empty($keyword)) {
        $url .= '&q=' . rawurlencode($keyword);
    }

    return $url;
};
?>

<style>
    .cab-product-page {
        background: transparent;
        min-height: 100vh;
        padding-bottom: 80px;
    }

    .cab-product-hero {
        position: relative;
        overflow: hidden;
        padding: 75px 24px 80px;
        color: #fff;
        background-color: #0A2F6C;
        background-image:
            linear-gradient(115deg, rgba(5, 31, 75, .93), rgba(10, 47, 108, .86)),
            url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' xmlns:xlink='http://www.w3.org/1999/xlink' width='120' height='120' viewBox='0 0 120 120'%3E%3Cdefs%3E%3Cg id='f'%3E%3Cg fill='none' stroke='%2393C5FD' stroke-opacity='.55' stroke-width='1.3'%3E%3Cellipse cx='0' cy='-17' rx='8' ry='14'/%3E%3Cellipse cx='0' cy='-17' rx='8' ry='14' transform='rotate(72)'/%3E%3Cellipse cx='0' cy='-17' rx='8' ry='14' transform='rotate(144)'/%3E%3Cellipse cx='0' cy='-17' rx='8' ry='14' transform='rotate(216)'/%3E%3Cellipse cx='0' cy='-17' rx='8' ry='14' transform='rotate(288)'/%3E%3C/g%3E%3Cg fill='%23FBBF24' fill-opacity='.8'%3E%3Ccircle cx='0' cy='-21' r='1.7'/%3E%3Ccircle cx='0' cy='-21' r='1.7' transform='rotate(72)'/%3E%3Ccircle cx='0' cy='-21' r='1.7' transform='rotate(144)'/%3E%3Ccircle cx='0' cy='-21' r='1.7' transform='rotate(216)'/%3E%3Ccircle cx='0' cy='-21' r='1.7' transform='rotate(288)'/%3E%3Ccircle r='4.5'/%3E%3C/g%3E%3Ccircle r='8.5' fill='none' stroke='%23FBBF24' stroke-opacity='.65' stroke-width='1' stroke-dasharray='1.5 3'/%3E%3C/g%3E%3Cg id='l' fill='none' stroke='%2393C5FD' stroke-opacity='.5' stroke-width='1.2' stroke-linecap='round'%3E%3Cpath d='M0,-20 C11,-9 11,9 0,20 C-11,9 -11,-9 0,-20Z'/%3E%3Cpath d='M0,-15 L0,15'/%3E%3Cpath d='M0,-7 L6,-12 M0,1 L7,-4 M0,9 L5,5 M0,-7 L-6,-12 M0,1 L-7,-4 M0,9 L-5,5'/%3E%3C/g%3E%3C/defs%3E%3Cuse xlink:href='%23f' transform='translate(60 60)'/%3E%3Cuse xlink:href='%23f' transform='translate(0 0) scale(.62)'/%3E%3Cuse xlink:href='%23f' transform='translate(120 0) scale(.62)'/%3E%3Cuse xlink:href='%23f' transform='translate(0 120) scale(.62)'/%3E%3Cuse xlink:href='%23f' transform='translate(120 120) scale(.62)'/%3E%3Cuse xlink:href='%23l' transform='translate(30 30) rotate(-45)'/%3E%3Cuse xlink:href='%23l' transform='translate(90 30) rotate(45)'/%3E%3Cuse xlink:href='%23l' transform='translate(30 90) rotate(-135)'/%3E%3Cuse xlink:href='%23l' transform='translate(90 90) rotate(135)'/%3E%3Cg fill='%2393C5FD' fill-opacity='.45'%3E%3Ccircle cx='60' cy='14' r='1.5'/%3E%3Ccircle cx='60' cy='106' r='1.5'/%3E%3Ccircle cx='14' cy='60' r='1.5'/%3E%3Ccircle cx='106' cy='60' r='1.5'/%3E%3Ccircle cx='52' cy='8' r='1'/%3E%3Ccircle cx='68' cy='8' r='1'/%3E%3Ccircle cx='52' cy='112' r='1'/%3E%3Ccircle cx='68' cy='112' r='1'/%3E%3Ccircle cx='8' cy='52' r='1'/%3E%3Ccircle cx='8' cy='68' r='1'/%3E%3Ccircle cx='112' cy='52' r='1'/%3E%3Ccircle cx='112' cy='68' r='1'/%3E%3C/g%3E%3C/svg%3E"),
            url("<?= base_url('assets/images/pabrik-cab.webp') ?>");
        background-size: auto, 120px 120px, cover;
        background-position: center, 0 0, center;
        background-repeat: no-repeat, repeat, no-repeat;
    }

    .cab-product-hero::before {
        content: "";
        position: absolute;
        width: 350px;
        height: 350px;
        right: -90px;
        top: -150px;
        border: 1px solid rgba(255,255,255,.12);
        border-radius: 50%;
        box-shadow:
            0 0 0 35px rgba(255,255,255,.025),
            0 0 0 70px rgba(255,255,255,.025);
    }

    .cab-product-hero-inner {
        position: relative;
        z-index: 1;
        width: min(1200px, 100%);
        margin: auto;
    }

    .cab-product-eyebrow {
        display: inline-flex;
        align-items: center;
        gap: 9px;
        margin-bottom: 17px;
        color: #fcd34d;
        font-size: 11px;
        font-weight: 800;
        letter-spacing: 2px;
        text-transform: uppercase;
    }

    .cab-product-eyebrow::before {
        content: "";
        width: 28px;
        height: 2px;
        background: #fbbf24;
    }

    .cab-product-hero h1 {
        max-width: 700px;
        margin: 0 0 17px;
        color: #fff;
        font-size: clamp(32px, 5vw, 49px);
        font-weight: 800;
        line-height: 1.2;
        letter-spacing: -1.5px;
    }

    .cab-product-hero p {
        max-width: 610px;
        margin: 0;
        color: rgba(255,255,255,.78);
        font-size: 14px;
        line-height: 1.9;
    }

    .cab-product-breadcrumb {
        display: flex;
        align-items: center;
        gap: 10px;
        margin-top: 28px;
        color: rgba(255,255,255,.65);
        font-size: 11px;
    }

    .cab-product-breadcrumb a {
        color: #fcd34d;
    }

    .cab-product-container {
        width: min(1200px, calc(100% - 48px));
        margin: auto;
    }

    .cab-product-toolbar {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 20px;
        margin-top: 45px;
        margin-bottom: 27px;
    }

    .cab-product-toolbar-title h2 {
        margin: 0 0 7px;
        color: #0a2f6c;
        font-size: 23px;
        font-weight: 800;
    }

    .cab-product-toolbar-title p {
        margin: 0;
        color: #64748b;
        font-size: 12px;
    }

    .cab-product-search {
        display: flex;
        width: min(370px, 100%);
        min-height: 46px;
        padding: 5px;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        background: #fff;
        box-shadow: 0 4px 15px rgba(15,23,42,.035);
    }

    .cab-product-search input {
        width: 100%;
        min-width: 0;
        padding: 0 12px;
        border: 0;
        outline: none;
        color: #334155;
        background: transparent;
        font-family: inherit;
        font-size: 12px;
    }

    .cab-product-search button {
        width: 38px;
        height: 36px;
        flex-shrink: 0;
        border: 0;
        border-radius: 7px;
        color: #0a2f6c;
        background: #fbbf24;
    }

    .cab-product-categories {
        display: flex;
        align-items: center;
        gap: 10px;
        flex-wrap: wrap;
        margin-bottom: 32px;
    }

    .cab-product-category {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        min-height: 38px;
        padding: 0 16px;
        border: 1px solid #e2e8f0;
        border-radius: 30px;
        color: #475569;
        background: #fff;
        font-size: 11px;
        font-weight: 700;
        transition: all .2s ease;
    }

    .cab-product-category:hover,
    .cab-product-category.active {
        border-color: #0a2f6c;
        color: #fff;
        background: #0a2f6c;
    }

    .cab-product-category.active i {
        color: #fbbf24;
    }

    .cab-product-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 25px;
    }

    .cab-product-card {
        position: relative;
        overflow: hidden;
        border: 1px solid #e8edf4;
        border-radius: 15px;
        background: #fff;
        box-shadow: 0 7px 25px rgba(15,23,42,.045);
        transition: transform .25s ease, box-shadow .25s ease;
    }

    .cab-product-card:hover {
        transform: translateY(-6px);
        box-shadow: 0 16px 35px rgba(15,23,42,.10);
    }

    .cab-product-card-image {
        position: relative;
        height: 245px;
        overflow: hidden;
        background: #edf2f7;
    }

    .cab-product-card-image img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform .5s ease;
    }

    .cab-product-card:hover .cab-product-card-image img {
        transform: scale(1.06);
    }

    .cab-product-card-category {
        position: absolute;
        left: 15px;
        bottom: 15px;
        padding: 7px 12px;
        border-radius: 30px;
        color: #0a2f6c;
        background: #fff;
        font-size: 9px;
        font-weight: 800;
        box-shadow: 0 3px 10px rgba(0,0,0,.08);
    }

    .cab-product-featured {
        position: absolute;
        top: 15px;
        right: 15px;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 7px 11px;
        border-radius: 30px;
        color: #713f12;
        background: #fcd34d;
        font-size: 9px;
        font-weight: 800;
    }

    .cab-product-card-body {
        padding: 22px;
    }

    .cab-product-card-body h3 {
        margin: 0 0 10px;
        color: #0a2f6c;
        font-size: 17px;
        font-weight: 800;
        line-height: 1.5;
    }

    .cab-product-card-body p {
        display: -webkit-box;
        min-height: 62px;
        overflow: hidden;
        margin: 0 0 19px;
        color: #64748b;
        font-size: 11px;
        line-height: 1.8;
        -webkit-line-clamp: 3;
        -webkit-box-orient: vertical;
    }

    .cab-product-card-footer {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        padding-top: 15px;
        border-top: 1px solid #edf0f5;
    }

    .cab-product-card-footer small {
        color: #94a3b8;
        font-size: 10px;
    }

    .cab-product-detail-link {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        color: #0a2f6c;
        font-size: 11px;
        font-weight: 800;
    }

    .cab-product-detail-link i {
        color: #d99a00;
        transition: transform .2s;
    }

    .cab-product-detail-link:hover {
        color: #d99a00;
    }

    .cab-product-detail-link:hover i {
        transform: translateX(4px);
    }

    .cab-product-empty {
        grid-column: 1 / -1;
        padding: 65px 20px;
        border: 1px dashed #cbd5e1;
        border-radius: 15px;
        text-align: center;
        background: #fff;
    }

    .cab-product-empty i {
        margin-bottom: 15px;
        color: #cbd5e1;
        font-size: 38px;
    }

    .cab-product-empty h3 {
        margin: 0 0 8px;
        color: #0a2f6c;
        font-size: 17px;
        font-weight: 800;
    }

    .cab-product-empty p {
        margin: 0;
        color: #64748b;
        font-size: 12px;
    }

    .cab-product-cta {
        position: relative;
        overflow: hidden;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 25px;
        margin-top: 65px;
        padding: 35px 40px;
        border-radius: 15px;
        color: #fff;
        background: linear-gradient(110deg, #082653, #0d47a1);
    }

    .cab-product-cta::after {
        content: "";
        position: absolute;
        width: 220px;
        height: 220px;
        right: 15%;
        top: -140px;
        border: 1px solid rgba(255,255,255,.12);
        border-radius: 50%;
        box-shadow: 0 0 0 25px rgba(255,255,255,.025);
    }

    .cab-product-cta h3 {
        position: relative;
        z-index: 1;
        margin: 0 0 8px;
        color: #fff;
        font-size: 19px;
        font-weight: 800;
    }

    .cab-product-cta p {
        position: relative;
        z-index: 1;
        margin: 0;
        color: rgba(255,255,255,.72);
        font-size: 11px;
        line-height: 1.8;
    }

    .cab-product-cta a {
        position: relative;
        z-index: 1;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 9px;
        min-height: 44px;
        padding: 0 20px;
        border-radius: 8px;
        color: #0a2f6c;
        background: #fbbf24;
        font-size: 11px;
        font-weight: 800;
        white-space: nowrap;
        transition: .2s;
    }

    .cab-product-cta a:hover {
        background: #fcd34d;
        transform: translateY(-2px);
    }

    @media (max-width: 900px) {
        .cab-product-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 650px) {
        .cab-product-hero {
            padding: 55px 20px 60px;
        }

        .cab-product-container {
            width: calc(100% - 32px);
        }

        .cab-product-toolbar {
            align-items: stretch;
            flex-direction: column;
            margin-top: 35px;
        }

        .cab-product-search {
            width: 100%;
        }

        .cab-product-grid {
            grid-template-columns: 1fr;
            gap: 18px;
        }

        .cab-product-card-image {
            height: 230px;
        }

        .cab-product-cta {
            align-items: flex-start;
            flex-direction: column;
            padding: 28px 23px;
        }
    }
</style>

<main class="cab-product-page">

    <!-- HERO -->
    <section class="cab-product-hero">
        <div class="cab-product-hero-inner cab-hero-animate">

            <div class="cab-product-eyebrow">
                Produk PT CAB
            </div>

            <h1>Produk Beras Berkualitas untuk Kebutuhan Anda</h1>

            <p>
                Temukan berbagai pilihan produk beras dari PT Citra Abadi
                Bermartabat. Kami berkomitmen menghadirkan produk yang
                diproses dengan memperhatikan kualitas dan kebutuhan pelanggan.
            </p>

            <div class="cab-product-breadcrumb">
                <a href="<?= base_url() ?>">Beranda</a>
                <i class="fa-solid fa-chevron-right"></i>
                <span>Produk</span>
            </div>

        </div>
    </section>

    <div class="cab-product-container">

        <!-- JUDUL, DROPDOWN KATEGORI DAN PENCARIAN -->
        <div class="cab-product-toolbar" data-reveal>

            <div class="cab-product-toolbar-title">
                <h2>Katalog Produk</h2>
                <p>Pilih kategori dan produk sesuai kebutuhan Anda.</p>
            </div>

            <form action="<?= base_url('produk') ?>"
                  method="get"
                  id="cabProdukFilterForm"
                  style="display:flex;align-items:center;gap:10px;flex-wrap:wrap;">

                <select name="kategori"
                        id="cabProdukKategoriSelect"
                        aria-label="Pilih Kategori Produk"
                        onchange="this.form.submit()"
                        style="height:44px;padding:0 14px;border:1px solid #cbd5e1;border-radius:10px;background:#fff;color:#0a2f6c;font-size:13px;font-weight:700;outline:none;cursor:pointer;min-width:190px;">
                    <option value="">Semua Kategori</option>
                    <?php foreach ($kategori as $kat) : ?>
                        <option value="<?= (int) $kat['id_kategori'] ?>"
                                <?= ((int) $kategori_aktif === (int) $kat['id_kategori']) ? 'selected' : '' ?>>
                            <?= html_escape($kat['nama_kategori']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>

                <div class="cab-product-search">
                    <input type="text"
                           name="q"
                           value="<?= html_escape($keyword) ?>"
                           placeholder="Cari nama produk...">

                    <button type="submit" aria-label="Cari produk">
                        <i class="fa-solid fa-magnifying-glass"></i>
                    </button>
                </div>

            </form>

        </div>

        <!-- DAFTAR PRODUK -->
        <div class="cab-product-grid" id="cabProdukGrid">

            <?php if (!empty($produk)) : ?>

                <?php foreach ($produk as $idx => $item) : ?>

                    <article class="cab-product-card" data-reveal data-delay="<?= min($idx * 70, 350) ?>">

                        <a href="<?= html_escape($cabProdukDetailUrl($item)) ?>"
                           class="cab-product-card-image">

                            <img src="<?= html_escape($cabProdukImage($item['foto_utama'] ?? '')) ?>"
                                 alt="<?= html_escape($item['nama_produk']) ?>"
                                 loading="lazy"
                                 onerror="this.onerror=null;this.src='<?= base_url('assets/images/pabrik-cab.webp') ?>'">

                            <?php if (!empty($item['produk_unggulan'])) : ?>
                                <span class="cab-product-featured">
                                    <i class="fa-solid fa-star"></i>
                                    Produk Unggulan
                                </span>
                            <?php endif; ?>

                            <?php if (!empty($item['nama_kategori'])) : ?>
                                <span class="cab-product-card-category">
                                    <?= html_escape($item['nama_kategori']) ?>
                                </span>
                            <?php endif; ?>

                        </a>

                        <div class="cab-product-card-body">

                            <h3>
                                <?= html_escape($item['nama_produk']) ?>
                            </h3>

                            <p>
                                <?= !empty($item['deskripsi_singkat'])
                                    ? html_escape($item['deskripsi_singkat'])
                                    : 'Informasi produk dapat dilihat lebih lengkap pada halaman detail produk.' ?>
                            </p>

                            <div class="cab-product-card-footer">

                                <small>
                                    <i class="fa-solid fa-box-open"></i>
                                    Informasi Produk
                                </small>

                                <a href="<?= html_escape($cabProdukDetailUrl($item)) ?>"
                                   class="cab-product-detail-link">
                                    Lihat Detail
                                    <i class="fa-solid fa-arrow-right"></i>
                                </a>

                            </div>

                        </div>

                    </article>

                <?php endforeach; ?>

            <?php else : ?>

                <div class="cab-product-empty">
                    <i class="fa-solid fa-box-open"></i>

                    <h3>Produk Belum Ditemukan</h3>

                    <p>
                        <?php if (!empty($keyword)) : ?>
                            Tidak ada produk yang cocok dengan pencarian
                            "<?= html_escape($keyword) ?>".
                        <?php else : ?>
                            Belum ada produk yang tersedia pada kategori ini.
                        <?php endif; ?>
                    </p>
                </div>

            <?php endif; ?>

        </div>

        <!-- CTA -->
        <section class="cab-product-cta" data-reveal>

            <div>
                <h3>Ingin Mengetahui Informasi Produk Lebih Lanjut?</h3>

                <p>
                    Hubungi tim PT Citra Abadi Bermartabat untuk mendapatkan
                    informasi mengenai produk dan kebutuhan pemesanan Anda.
                </p>
            </div>

            <a href="<?= base_url('kontak-kami') ?>">
                Hubungi Kami
                <i class="fa-solid fa-arrow-right"></i>
            </a>

        </section>

    </div>

</main>

<script>
document.addEventListener('DOMContentLoaded', function () {
    var grid = document.getElementById('cabProdukGrid');
    if (grid && window.CABUI && window.CABUI.createPager) {
        window.CABUI.createPager(grid, '.cab-product-card', { perPage: 6 });
    }
});
</script>
