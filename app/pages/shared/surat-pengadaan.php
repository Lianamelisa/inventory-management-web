<?php

require_once __DIR__ . '/../../bootstrap.php';

$user = require_level(['admin', 'bendahara', 'kepala_bagian']);
$GLOBALS['activeMenu'] = 'surat';
$title = 'Surat Pengadaan';
$pageTitle = 'Surat Pengadaan';
$flash = flash_get();

$nowYear = (int) date('Y');
$nowMonth = (int) date('n');
$selYear = max(2000, min(2100, (int) ($_GET['tahun'] ?? $nowYear)));
$selMonth = max(1, min(12, (int) ($_GET['bulan'] ?? $nowMonth)));

$start = sprintf('%04d-%02d-01', $selYear, $selMonth);
$end = date('Y-m-t', strtotime($start));

// Fetch all surat, filter by month
$allRows = fetch_surat();
$rows = array_filter($allRows, static function ($row) use ($start, $end) {
    return $row['tanggal_surat'] >= $start && $row['tanggal_surat'] <= $end;
});

$availableYears = [];
for ($y = $nowYear; $y >= $nowYear - 4; $y--) { $availableYears[] = $y; }

require APP_ROOT . '/app/partials/head.php';
require APP_ROOT . '/app/partials/sidebar.php';
require APP_ROOT . '/app/partials/topbar.php';
?>

<main class="app-main" x-data="{ arsip:null }">
    <?php if ($flash): ?>
        <div data-flash-type="<?= e($flash['type']) ?>" data-flash-message="<?= e($flash['message']) ?>"></div>
    <?php endif; ?>

    <section class="dash-panel">
        <div class="dash-panel__head">
            <div>
                <span class="dash-panel__eyebrow">Arsip</span>
                <h3 class="dash-panel__title">Surat Pengadaan — <?= e(indonesian_month_full($selMonth)) ?> <?= $selYear ?></h3>
            </div>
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
            </form>
        </div>

        <div class="app-table-wrap">
            <table class="app-table">
                <thead>
                    <tr>
                        <th>Nomor Surat</th>
                        <th>Pengajuan</th>
                        <th>Tanggal</th>
                        <th>Status Arsip</th>
                        <th class="text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($rows)): ?>
                        <tr><td colspan="5" class="text-center" style="padding:2rem;color:oklch(0.45 0.018 255)">Tidak ada surat pada bulan ini.</td></tr>
                    <?php endif; ?>
                    <?php foreach ($rows as $row): ?>
                        <tr>
                            <td><code class="app-code"><?= e($row['nomor_surat']) ?></code></td>
                            <td>
                                <div class="font-semibold"><?= e($row['judul']) ?></div>
                                <div class="app-meta"><?= e($row['nomor_pengajuan']) ?></div>
                            </td>
                            <td><?= e(format_indonesian_date($row['tanggal_surat'], false)) ?></td>
                            <td>
                                <span class="<?= $row['status_arsip'] === 'diarsipkan' ? 'ui-badge bg-emerald-50 text-emerald-700' : 'ui-badge bg-amber-50 text-amber-700' ?>">
                                    <?= e($row['status_arsip'] === 'diarsipkan' ? 'Diarsipkan' : 'Belum diarsipkan') ?>
                                </span>
                            </td>
                            <td>
                                <div class="app-actions">
                                    <a class="app-btn app-btn--ghost" href="<?= page_url('shared/surat-detail.php?id=' . (int) $row['id_surat']) ?>">Detail</a>
                                    <?php if ($row['status_arsip'] !== 'diarsipkan' && in_array($user['level'], ['admin', 'bendahara'], true)): ?>
                                        <button type="button" class="app-btn app-btn--primary" style="height:30px" @click="arsip=<?= (int) $row['id_surat'] ?>">Arsipkan</button>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </section>

    <?php foreach ($rows as $row): ?>
        <?php if ($row['status_arsip'] !== 'diarsipkan' && in_array($user['level'], ['admin', 'bendahara'], true)): ?>
            <div x-show="arsip===<?= (int) $row['id_surat'] ?>" x-cloak class="app-overlay">
                <form method="post" action="<?= base_url('actions/surat/archive.php') ?>" class="app-modal" @click.outside="arsip=null">
                    <div class="app-modal__head">
                        <h3 class="app-modal__title">Perihal Surat</h3>
                        <button type="button" class="app-modal__close" @click="arsip=null"><i class="ti ti-x"></i></button>
                    </div>
                    <div class="app-modal__body">
                        <input type="hidden" name="id_surat" value="<?= (int) $row['id_surat'] ?>">
                        <label class="app-field app-field--span">
                            <span class="app-field__label">Perihal Surat</span>
                            <input class="app-field__input" name="perihal" value="<?= e($row['perihal'] ?: 'Pengadaan Barang Operasional') ?>" required>
                        </label>
                    </div>
                    <div class="app-modal__foot">
                        <button type="button" class="app-btn app-btn--secondary" @click="arsip=null">Batal</button>
                        <button class="app-btn app-btn--primary" type="submit">Simpan Arsip</button>
                    </div>
                </form>
            </div>
        <?php endif; ?>
    <?php endforeach; ?>
</main>

<?php require APP_ROOT . '/app/partials/footer.php'; ?>
