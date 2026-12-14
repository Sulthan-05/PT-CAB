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
        background: #f8fafc;
        min-height: 100vh;
        padding-bottom: 80px;
    }

    .cab-product-hero {
        position: relative;
        overflow: hidden;
        padding: 75px 24px 80px;
        color: #fff;
        background:
            linear-gradient(115deg, rgba(5, 31, 75, .98), rgba(10, 47, 108, .94)),
            url("<?= base_url('assets/images/pabrik-cab.webp') ?>") center/cover;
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
        <div class="cab-product-hero-inner">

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

        <!-- JUDUL DAN PENCARIAN -->
        <div class="cab-product-toolbar">

            <div class="cab-product-toolbar-title">
                <h2>Katalog Produk</h2>
                <p>Pilih produk sesuai kebutuhan Anda.</p>
            </div>

            <form action="<?= base_url('produk') ?>"
                  method="get"
                  class="cab-product-search">

                <?php if (!empty($kategori_aktif)) : ?>
                    <input type="hidden"
                           name="kategori"
                           value="<?= (int) $kategori_aktif ?>">
                <?php endif; ?>

                <input type="text"
                       name="q"
                       value="<?= html_escape($keyword) ?>"
                       placeholder="Cari nama produk...">

                <button type="submit" aria-label="Cari produk">
                    <i class="fa-solid fa-magnifying-glass"></i>
                </button>

            </form>

        </div>

        <!-- FILTER KATEGORI -->
        <div class="cab-product-categories">

            <a href="<?= base_url('produk') ?>"
               class="cab-product-category <?= empty($kategori_aktif) ? 'active' : '' ?>">
                <i class="fa-solid fa-border-all"></i>
                Semua Produk
            </a>

            <?php foreach ($kategori as $kat) : ?>
                <a href="<?= html_escape($cabProdukKategoriUrl($kat['id_kategori'])) ?>"
                   class="cab-product-category <?= ((int) $kategori_aktif === (int) $kat['id_kategori']) ? 'active' : '' ?>">
                    <?= html_escape($kat['nama_kategori']) ?>
                </a>
            <?php endforeach; ?>

        </div>

        <!-- DAFTAR PRODUK -->
        <div class="cab-product-grid">

            <?php if (!empty($produk)) : ?>

                <?php foreach ($produk as $item) : ?>

                    <article class="cab-product-card">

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
        <section class="cab-product-cta">

            <div>
                <h3>Ingin Mengetahui Informasi Produk Lebih Lanjut?</h3>

                <p>
                    Hubungi tim PT Citra Abadi Bermartabat untuk mendapatkan
                    informasi mengenai produk dan kebutuhan pemesanan Anda.
                </p>
            </div>

            <a href="<?= base_url('kontak') ?>">
                Hubungi Kami
                <i class="fa-solid fa-arrow-right"></i>
            </a>

        </section>

    </div>

</main>
