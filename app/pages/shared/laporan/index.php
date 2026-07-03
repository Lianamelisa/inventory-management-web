<?php

require_once __DIR__ . '/../../../bootstrap.php';

$user = require_level(['admin', 'bendahara', 'kepala_bagian']);
$GLOBALS['activeMenu'] = 'laporan';
$title = 'Laporan';
$pageTitle = 'Laporan';
$flash = flash_get();
$reports = [
    ['title' => 'Stok Barang', 'desc' => 'Daftar stok saat ini', 'url' => page_url('shared/laporan/stok.php'), 'icon' => 'ti-package'],
    ['title' => 'Barang Masuk', 'desc' => 'Rekap per bulan', 'url' => page_url('shared/laporan/barang-masuk.php'), 'icon' => 'ti-arrow-down-to-arc'],
    ['title' => 'Barang Keluar', 'desc' => 'Rekap per bulan', 'url' => page_url('shared/laporan/barang-keluar.php'), 'icon' => 'ti-arrow-up-from-arc'],
    ['title' => 'Pengajuan', 'desc' => 'Rekap dan status', 'url' => page_url('shared/laporan/pengajuan.php'), 'icon' => 'ti-file-analytics'],
];

require APP_ROOT . '/app/partials/head.php';
require APP_ROOT . '/app/partials/sidebar.php';
require APP_ROOT . '/app/partials/topbar.php';
?>

<main class="app-main">
    <?php if ($flash): ?>
        <div data-flash-type="<?= e($flash['type']) ?>" data-flash-message="<?= e($flash['message']) ?>"></div>
    <?php endif; ?>

    <section class="dash-panel">
        <div class="dash-panel__head">
            <div>
                <span class="dash-panel__eyebrow">Arsip</span>
                <h3 class="dash-panel__title">Pilih Laporan</h3>
            </div>
        </div>

        <div class="app-report-grid">
            <?php foreach ($reports as $report): ?>
                <a href="<?= e($report['url']) ?>" class="app-report-card">
                    <i class="ti <?= e($report['icon']) ?> app-report-card__icon"></i>
                    <div>
                        <div class="app-report-card__title"><?= e($report['title']) ?></div>
                        <div class="app-report-card__desc"><?= e($report['desc']) ?></div>
                    </div>
                    <i class="ti ti-arrow-narrow-right app-report-card__arrow"></i>
                </a>
            <?php endforeach; ?>
        </div>
    </section>
</main>

<?php require APP_ROOT . '/app/partials/footer.php'; ?>
