<?php
defined('BASEPATH') OR exit('No direct script access allowed');

$slides = [];
if (!empty($banner_slides) && is_array($banner_slides)) {
    foreach ($banner_slides as $s) {
        if (!empty($s['gambar'])) {
            $slides[] = [
                'url' => base_url('assets/uploads/banner/' . ltrim((string) $s['gambar'], '/')),
                'judul' => trim((string) ($s['judul'] ?? ''))
            ];
        }
    }
}

if (empty($slides)) {
    return;
}

$sliderId = 'cabPageSlider_' . uniqid();
?>
<section style="background:#0A2F6C;position:relative;overflow:hidden;">
    <div style="width:100%;height:clamp(220px, 30vw, 370px);position:relative;overflow:hidden;">
        <?php if (count($slides) > 1) : ?>
            <div id="<?= $sliderId ?>"
                 class="carousel slide h-100"
                 data-bs-ride="carousel"
                 data-bs-interval="2500">
                <div class="carousel-indicators" style="margin-bottom:14px;">
                    <?php foreach ($slides as $idx => $sl) : ?>
                        <button type="button"
                                data-bs-target="#<?= $sliderId ?>"
                                data-bs-slide-to="<?= $idx ?>"
                                class="<?= $idx === 0 ? 'active' : '' ?>"
                                style="width:22px;height:4px;border:0;border-radius:4px;"
                                aria-label="Slide <?= $idx + 1 ?>"></button>
                    <?php endforeach; ?>
                </div>
                <div class="carousel-inner h-100">
                    <?php foreach ($slides as $idx => $sl) : ?>
                        <div class="carousel-item h-100 <?= $idx === 0 ? 'active' : '' ?>" style="position:relative;">
                            <img src="<?= html_escape($sl['url']) ?>"
                                 alt="<?= !empty($sl['judul']) ? html_escape($sl['judul']) : 'PT Citra Abadi Bermartabat' ?>"
                                 style="width:100%;height:100%;object-fit:cover;display:block;"
                                 loading="<?= $idx === 0 ? 'eager' : 'lazy' ?>">
                            <?php if (!empty($sl['judul'])) : ?>
                                <div style="position:absolute;inset:0;display:flex;align-items:flex-end;padding:28px 0 36px;background:linear-gradient(0deg,rgba(6,26,66,.80) 0%,rgba(6,26,66,.30) 50%,transparent 100%);pointer-events:none;">
                                    <div style="width:min(1200px,calc(100% - 48px));margin:0 auto;">
                                        <span style="display:inline-block;margin-bottom:6px;color:#fcd34d;font-size:11px;font-weight:800;letter-spacing:2px;text-transform:uppercase;">PT Citra Abadi Bermartabat</span>
                                        <h2 style="max-width:760px;margin:0;color:#fff;font-size:clamp(20px,3.2vw,34px);font-weight:800;line-height:1.2;text-shadow:0 2px 12px rgba(0,0,0,.35);"><?= html_escape($sl['judul']) ?></h2>
                                    </div>
                                </div>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                </div>
                <button class="carousel-control-prev" type="button" data-bs-target="#<?= $sliderId ?>" data-bs-slide="prev" style="width:7%;">
                    <span class="carousel-control-prev-icon" aria-hidden="true" style="width:36px;height:36px;border-radius:50%;background-color:rgba(10,47,108,.75);background-size:48%;"></span>
                    <span class="visually-hidden">Sebelumnya</span>
                </button>
                <button class="carousel-control-next" type="button" data-bs-target="#<?= $sliderId ?>" data-bs-slide="next" style="width:7%;">
                    <span class="carousel-control-next-icon" aria-hidden="true" style="width:36px;height:36px;border-radius:50%;background-color:rgba(10,47,108,.75);background-size:48%;"></span>
                    <span class="visually-hidden">Selanjutnya</span>
                </button>
            </div>
        <?php else : ?>
            <img src="<?= html_escape($slides[0]['url']) ?>"
                 alt="<?= !empty($slides[0]['judul']) ? html_escape($slides[0]['judul']) : 'PT Citra Abadi Bermartabat' ?>"
                 style="width:100%;height:100%;object-fit:cover;display:block;"
                 loading="eager">
            <?php if (!empty($slides[0]['judul'])) : ?>
                <div style="position:absolute;inset:0;display:flex;align-items:flex-end;padding:28px 0 36px;background:linear-gradient(0deg,rgba(6,26,66,.80) 0%,rgba(6,26,66,.30) 50%,transparent 100%);pointer-events:none;">
                    <div style="width:min(1200px,calc(100% - 48px));margin:0 auto;">
                        <span style="display:inline-block;margin-bottom:6px;color:#fcd34d;font-size:11px;font-weight:800;letter-spacing:2px;text-transform:uppercase;">PT Citra Abadi Bermartabat</span>
                        <h2 style="max-width:760px;margin:0;color:#fff;font-size:clamp(20px,3.2vw,34px);font-weight:800;line-height:1.2;text-shadow:0 2px 12px rgba(0,0,0,.35);"><?= html_escape($slides[0]['judul']) ?></h2>
                    </div>
                </div>
            <?php endif; ?>
        <?php endif; ?>
    </div>
</section>
