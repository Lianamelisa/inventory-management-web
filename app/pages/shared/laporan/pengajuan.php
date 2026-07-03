<?php

require_once __DIR__ . '/../../../bootstrap.php';

$user = require_level(['admin', 'bendahara', 'kepala_bagian']);
$GLOBALS['activeMenu'] = 'laporan';
$title = 'Laporan Pengajuan';
$pageTitle = 'Laporan Pengajuan';

$nowYear = (int) date('Y');
$nowMonth = (int) date('n');
$selYear = max(2000, min(2100, (int) ($_GET['tahun'] ?? $nowYear)));
$selMonth = max(1, min(12, (int) ($_GET['bulan'] ?? $nowMonth)));
$status = trim((string) ($_GET['status'] ?? ''));
if ($status !== '' && !in_array($status, procurement_statuses(), true)) { $status = ''; }

$start = sprintf('%04d-%02d-01', $selYear, $selMonth);
$end = date('Y-m-t', strtotime($start));

$rows = report_pengajuan($start, $end . ' 23:59:59', $status);
$periodLabel = indonesian_month_full($selMonth) . ' ' . $selYear;

$availableYears = [];
for ($y = $nowYear; $y >= $nowYear - 4; $y--) { $availableYears[] = $y; }

require APP_ROOT . '/app/partials/head.php';
require APP_ROOT . '/app/partials/sidebar.php';
require APP_ROOT . '/app/partials/topbar.php';
?>

<main class="app-main">
    <div class="app-detail-actions print:hidden">
        <a class="app-btn app-btn--secondary" href="<?= page_url('shared/laporan/index.php') ?>">
            <i class="ti ti-arrow-left"></i> Kembali
        </a>
        <form method="get" class="dash-filter">
            <select name="bulan" class="dash-filter__select" onchange="this.form.submit()" aria-label="Bulan">
                <?php for ($m = 1; $m <= 12; $m++): ?>
                    <option value="<?= $m ?>" <?= $m === $selMonth ? 'selected' : '' ?>><?= e(indonesian_month_full($m)) ?></option>
                <?php endfor; ?>
            </select>
            <select name="tahun" class="dash-filter__select" onchange="this.form.submit()" aria-label="Tahun">
                <?php foreach ($availableYears as $y): ?>
                    <option value="<?= $y ?>" <?= $y === $selYear ? 'selected' : '' ?>><?= $y ?></option>
                <?php endforeach; ?>
            </select>
            <select name="status" class="dash-filter__select" onchange="this.form.submit()" aria-label="Status">
                <option value="">Semua</option>
                <?php foreach (procurement_statuses() as $item): ?>
                    <option value="<?= e($item) ?>" <?= selected($status === $item) ?>><?= e(status_label($item)) ?></option>
                <?php endforeach; ?>
            </select>
        </form>
        <button class="app-btn app-btn--primary" onclick="window.print()">
            <i class="ti ti-printer"></i> Cetak
        </button>
    </div>

    <section class="print-report dash-panel" style="padding:2rem">
        <div class="print-kop">
            <h2 class="print-kop__instansi"><?= e(app_config('institution')) ?></h2>
            <p class="print-kop__sub">Laporan Pengajuan Pengadaan</p>
        </div>

        <div class="print-meta">
            <div class="print-meta__item">
                <span class="print-meta__label">Periode</span>
                <span class="print-meta__value"><?= e($periodLabel) ?></span>
            </div>
            <?php if ($status !== ''): ?>
                <div class="print-meta__item">
                    <span class="print-meta__label">Filter Status</span>
                    <span class="print-meta__value"><?= e(status_label($status)) ?></span>
                </div>
            <?php endif; ?>
            <div class="print-meta__item">
                <span class="print-meta__label">Tanggal Cetak</span>
                <span class="print-meta__value"><?= e(format_indonesian_date()) ?></span>
            </div>
            <div class="print-meta__item">
                <span class="print-meta__label">Dicetak Oleh</span>
                <span class="print-meta__value"><?= e($user['nama_lengkap']) ?></span>
            </div>
        </div>

        <p class="print-body">Berikut rekap pengajuan pengadaan barang pada periode <?= e($periodLabel) ?><?= $status !== '' ? ' dengan status ' . status_label($status) : '' ?>.</p>

        <div class="app-table-wrap">
            <table class="app-table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nomor</th>
                        <th>Judul</th>
                        <th>Pengaju</th>
                        <th>Status</th>
                        <th>Tanggal</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($rows)): ?>
                        <tr><td colspan="6" class="text-center" style="padding:2rem;color:oklch(0.45 0.018 255)">Tidak ada pengajuan pada bulan ini.</td></tr>
                    <?php endif; ?>
                    <?php foreach ($rows as $i => $row): ?>
                        <tr>
                            <td><?= $i + 1 ?></td>
                            <td><code class="app-code"><?= e($row['nomor_pengajuan']) ?></code></td>
                            <td class="font-semibold"><?= e($row['judul']) ?></td>
                            <td><?= e($row['nama_pengaju']) ?></td>
                            <td><span class="<?= status_badge_class($row['status']) ?>"><?= e(status_label($row['status'])) ?></span></td>
                            <td><?= e(format_indonesian_date($row['created_at'], false)) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
                <?php if (count($rows) > 0): ?>
                    <tfoot>
                        <tr>
                            <td colspan="6" class="font-semibold">Total: <?= count($rows) ?> pengajuan</td>
                        </tr>
                    </tfoot>
                <?php endif; ?>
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
