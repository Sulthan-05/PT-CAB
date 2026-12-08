
<?php
defined('BASEPATH') OR exit('No direct script access allowed');

$cabGetFooter = function ($data, $key, $default = '') {
    if (is_array($data)) {
        return isset($data[$key]) ? $data[$key] : $default;
    }

    if (is_object($data)) {
        return isset($data->$key) ? $data->$key : $default;
    }

    return $default;
};

$cabFooterName = $cabGetFooter(
    $header ?? null,
    'nama_perusahaan',
    'PT Citra Abadi Bermartabat'
);

$cabFooterLogo = $cabGetFooter(
    $header ?? null,
    'logo',
    'assets/images/logo-cab.webp'
);

$cabFooterLogoUrl = $cabFooterLogo;

if (!empty($cabFooterLogoUrl) && !preg_match('/^https?:\/\//i', $cabFooterLogoUrl)) {
    $cabFooterLogoUrl = base_url(ltrim($cabFooterLogoUrl, '/'));
}

$cabFooterDescription = $cabGetFooter(
    $footer ?? null,
    'deskripsi',
    'PT Citra Abadi Bermartabat merupakan perusahaan yang bergerak di bidang pengolahan dan distribusi beras.'
);

$cabFooterAddress = $cabGetFooter($footer ?? null, 'alamat', '');
$cabFooterPhone = $cabGetFooter($footer ?? null, 'telepon', '+62 812-9238-7700');
$cabFooterEmail = $cabGetFooter($footer ?? null, 'email', '');
$cabFooterCopyright = $cabGetFooter($footer ?? null, 'copyright', 'PT Citra Abadi Bermartabat');

$cabFooterInstagram = $cabGetFooter($footer ?? null, 'instagram_url', '');
$cabFooterFacebook = $cabGetFooter($footer ?? null, 'facebook_url', '');
$cabFooterYoutube = $cabGetFooter($footer ?? null, 'youtube_url', '');

$cabFooterMapQuery = !empty($cabFooterAddress)
    ? urlencode($cabFooterAddress)
    : urlencode('PT Citra Abadi Bermartabat Indonesia');
?>

<style>
    .cab-footer {
        position: relative;
        overflow: hidden;
        padding: 58px 0 0;
        color: #fff;
        background: linear-gradient(135deg, #082653 0%, #0A2F6C 55%, #0D47A1 100%);
        border-top: 5px solid #fbbf24;
    }

    .cab-footer-container {
        width: min(1200px, calc(100% - 48px));
        margin: 0 auto;
    }

    .cab-footer-grid {
        display: grid;
        grid-template-columns: 1.35fr 1fr 1fr 1.2fr;
        gap: 38px;
        padding-bottom: 45px;
    }

    .cab-footer-brand {
        display: flex;
        align-items: center;
        gap: 12px;
        margin-bottom: 19px;
    }

    .cab-footer-brand img {
        width: 53px;
        height: 53px;
        object-fit: contain;
        padding: 4px;
        border-radius: 10px;
        background: #fff;
        flex-shrink: 0;
    }

    .cab-footer-brand strong {
        display: block;
        color: #fff;
        font-size: 14px;
        font-weight: 800;
        line-height: 1.5;
    }

    .cab-footer-brand small {
        display: block;
        margin-top: 3px;
        color: #fcd34d;
        font-size: 9px;
        font-weight: 700;
        letter-spacing: 1px;
    }

    .cab-footer-description {
        max-width: 310px;
        margin: 0;
        color: rgba(255,255,255,.72);
        font-size: 11px;
        line-height: 1.9;
    }

    .cab-footer-heading {
        margin: 3px 0 21px;
        padding-bottom: 12px;
        color: #fcd34d;
        font-size: 13px;
        font-weight: 800;
        position: relative;
    }

    .cab-footer-heading::after {
        content: "";
        position: absolute;
        left: 0;
        bottom: 0;
        width: 35px;
        height: 2px;
        border-radius: 5px;
        background: #fbbf24;
    }

    .cab-footer-list {
        display: flex;
        flex-direction: column;
        gap: 13px;
        margin: 0;
        padding: 0;
        list-style: none;
    }

    .cab-footer-list li {
        display: flex;
        align-items: flex-start;
        gap: 10px;
        color: rgba(255,255,255,.76);
        font-size: 11px;
        line-height: 1.8;
    }

    .cab-footer-list i {
        width: 14px;
        margin-top: 3px;
        color: #fbbf24;
        text-align: center;
        flex-shrink: 0;
    }

    .cab-footer-list a {
        color: rgba(255,255,255,.76);
        text-decoration: none;
        transition: color .2s ease;
        overflow-wrap: anywhere;
    }

    .cab-footer-list a:hover {
        color: #fcd34d;
    }

    .cab-footer-social {
        display: flex;
        align-items: center;
        gap: 9px;
        margin-top: 21px;
    }

    .cab-footer-social a {
        width: 34px;
        height: 34px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border: 1px solid rgba(255,255,255,.22);
        border-radius: 8px;
        color: #fff;
        text-decoration: none;
        font-size: 13px;
        transition: all .2s ease;
    }

    .cab-footer-social a:hover {
        border-color: #fbbf24;
        color: #082653;
        background: #fbbf24;
        transform: translateY(-2px);
    }

    .cab-footer-map {
        width: 100%;
        height: 165px;
        overflow: hidden;
        border: 1px solid rgba(255,255,255,.2);
        border-radius: 10px;
        background: rgba(255,255,255,.08);
    }

    .cab-footer-map iframe {
        width: 100%;
        height: 100%;
        display: block;
        border: 0;
    }

    .cab-footer-bottom {
        min-height: 62px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 15px;
        border-top: 1px solid rgba(255,255,255,.14);
    }

    .cab-footer-bottom p {
        margin: 0;
        color: rgba(255,255,255,.62);
        font-size: 10px;
        line-height: 1.7;
    }

    .cab-footer-bottom-links {
        display: flex;
        align-items: center;
        gap: 18px;
    }

    .cab-footer-bottom-links a {
        color: rgba(255,255,255,.7);
        font-size: 10px;
        text-decoration: none;
    }

    .cab-footer-bottom-links a:hover {
        color: #fcd34d;
    }

    @media (max-width: 992px) {
        .cab-footer-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 35px;
        }
    }

    @media (max-width: 576px) {
        .cab-footer {
            padding-top: 42px;
        }

        .cab-footer-container {
            width: calc(100% - 34px);
        }

        .cab-footer-grid {
            grid-template-columns: 1fr;
            gap: 30px;
            padding-bottom: 35px;
        }

        .cab-footer-bottom {
            padding: 17px 0;
            align-items: flex-start;
            flex-direction: column;
        }

        .cab-footer-bottom-links {
            flex-wrap: wrap;
            gap: 13px;
        }
    }
</style>

<footer class="cab-footer">
    <div class="cab-footer-container">

        <div class="cab-footer-grid">

            <!-- PROFIL PERUSAHAAN -->
            <div>
                <div class="cab-footer-brand">
                    <img src="<?= html_escape($cabFooterLogoUrl) ?>"
                         alt="Logo PT CAB"
                         onerror="this.src='<?= base_url('assets/images/logo-cab.webp') ?>'">

                    <div>
                        <strong><?= html_escape($cabFooterName) ?></strong>
                        <small>RICE MILLING & DISTRIBUTION</small>
                    </div>
                </div>

                <p class="cab-footer-description">
                    <?= nl2br(html_escape($cabFooterDescription)) ?>
                </p>
            </div>

            <!-- LOKASI -->
            <div>
                <h3 class="cab-footer-heading">Lokasi Perusahaan</h3>

                <ul class="cab-footer-list">
                    <li>
                        <i class="fa-solid fa-location-dot"></i>
                        <span>
                            <?= !empty($cabFooterAddress)
                                ? nl2br(html_escape($cabFooterAddress))
                                : 'Alamat perusahaan belum diatur.' ?>
                        </span>
                    </li>
                </ul>
            </div>

            <!-- KONTAK -->
            <div>
                <h3 class="cab-footer-heading">Hubungi Kami</h3>

                <ul class="cab-footer-list">
                    <?php if (!empty($cabFooterPhone)) : ?>
                        <li>
                            <i class="fa-brands fa-whatsapp"></i>
                            <a href="https://wa.me/<?= preg_replace('/[^0-9]/', '', $cabFooterPhone) ?>"
                               target="_blank" rel="noopener">
                                <?= html_escape($cabFooterPhone) ?>
                            </a>
                        </li>
                    <?php endif; ?>

                    <?php if (!empty($cabFooterEmail)) : ?>
                        <li>
                            <i class="fa-regular fa-envelope"></i>
                            <a href="mailto:<?= html_escape($cabFooterEmail) ?>">
                                <?= html_escape($cabFooterEmail) ?>
                            </a>
                        </li>
                    <?php endif; ?>
                </ul>

                <div class="cab-footer-social">
                    <?php if (!empty($cabFooterFacebook)) : ?>
                        <a href="<?= html_escape($cabFooterFacebook) ?>"
                           target="_blank" rel="noopener" aria-label="Facebook">
                            <i class="fa-brands fa-facebook-f"></i>
                        </a>
                    <?php endif; ?>

                    <?php if (!empty($cabFooterInstagram)) : ?>
                        <a href="<?= html_escape($cabFooterInstagram) ?>"
                           target="_blank" rel="noopener" aria-label="Instagram">
                            <i class="fa-brands fa-instagram"></i>
                        </a>
                    <?php endif; ?>

                    <?php if (!empty($cabFooterYoutube)) : ?>
                        <a href="<?= html_escape($cabFooterYoutube) ?>"
                           target="_blank" rel="noopener" aria-label="Youtube">
                            <i class="fa-brands fa-youtube"></i>
                        </a>
                    <?php endif; ?>
                </div>
            </div>

            <!-- PETA -->
            <div>
                <h3 class="cab-footer-heading">Temukan Lokasi Kami</h3>

                <div class="cab-footer-map">
                    <iframe
                        src="https://www.google.com/maps?q=<?= $cabFooterMapQuery ?>&output=embed"
                        loading="lazy"
                        referrerpolicy="no-referrer-when-downgrade"
                        allowfullscreen>
                    </iframe>
                </div>
            </div>

        </div>

        <!-- COPYRIGHT -->
        <div class="cab-footer-bottom">
            <p>
                &copy; <?= date('Y') ?>
                <?= html_escape($cabFooterCopyright) ?>.
                All Rights Reserved.
            </p>

            <div class="cab-footer-bottom-links">
                <a href="<?= base_url() ?>">Beranda</a>
                <a href="<?= base_url('tentang') ?>">Tentang Kami</a>
                <a href="<?= base_url('kontak') ?>">Kontak</a>
            </div>
        </div>

    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
