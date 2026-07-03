<?php

require_once __DIR__ . '/../../../bootstrap.php';

$user = require_level(['admin', 'bendahara', 'kepala_bagian']);
$GLOBALS['activeMenu'] = 'laporan';
$title = 'Laporan Stok';
$pageTitle = 'Laporan Stok';
$rows = report_stok();

require APP_ROOT . '/app/partials/head.php';
require APP_ROOT . '/app/partials/sidebar.php';
require APP_ROOT . '/app/partials/topbar.php';
?>

<main class="app-main">
    <div class="app-detail-actions print:hidden">
        <a class="app-btn app-btn--secondary" href="<?= page_url('shared/laporan/index.php') ?>">
            <i class="ti ti-arrow-left"></i> Kembali
        </a>
        <button class="app-btn app-btn--primary" onclick="window.print()">
            <i class="ti ti-printer"></i> Cetak
        </button>
    </div>

    <section class="print-report dash-panel" style="padding:2rem">
        <div class="print-kop">
            <h2 class="print-kop__instansi"><?= e(app_config('institution')) ?></h2>
            <p class="print-kop__sub">Laporan Stok Barang</p>
        </div>

        <div class="print-meta">
            <div class="print-meta__item">
                <span class="print-meta__label">Tanggal Cetak</span>
                <span class="print-meta__value"><?= e(format_indonesian_date()) ?></span>
            </div>
            <div class="print-meta__item">
                <span class="print-meta__label">Dicetak Oleh</span>
                <span class="print-meta__value"><?= e($user['nama_lengkap']) ?></span>
            </div>
        </div>

        <p class="print-body">Berikut daftar stok barang operasional yang tercatat dalam sistem pada saat laporan ini dicetak.</p>

        <div class="app-table-wrap">
            <table class="app-table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Kode</th>
                        <th>Barang</th>
                        <th>Kategori</th>
                        <th>Satuan</th>
                        <th>Stok</th>
                        <th>Minimum</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($rows as $i => $row): ?>
                        <tr>
                            <td><?= $i + 1 ?></td>
                            <td><code class="app-code"><?= e($row['kode_barang']) ?></code></td>
                            <td class="font-semibold"><?= e($row['nama_barang']) ?></td>
                            <td><?= e($row['nama_kategori']) ?></td>
                            <td><?= e($row['nama_satuan']) ?></td>
                            <td><?= (int) $row['stok'] ?></td>
                            <td><?= (int) $row['stok_minimum'] ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <div class="print-ttd">
            <div class="print-ttd__block">
                <div class="print-ttd__role">Mengetahui,</div>
                <div class="print-ttd__space"></div>
                <div class="print-ttd__name">Kepala Bagian Umum</div>
            </div>
        </div>
    </section>
</main>

<?php require APP_ROOT . '/app/partials/footer.php'; ?>
