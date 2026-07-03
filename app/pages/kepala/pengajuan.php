<?php

require_once __DIR__ . '/../../bootstrap.php';

$user = require_level(['kepala_bagian']);
$GLOBALS['activeMenu'] = 'pengajuan';
$title = 'Pengajuan';
$pageTitle = 'Pengajuan';
$flash = flash_get();

$nowYear = (int) date('Y');
$nowMonth = (int) date('n');
$selYear = max(2000, min(2100, (int) ($_GET['tahun'] ?? $nowYear)));
$selMonth = max(1, min(12, (int) ($_GET['bulan'] ?? $nowMonth)));

$start = sprintf('%04d-%02d-01 00:00:00', $selYear, $selMonth);
$end = date('Y-m-t', strtotime(sprintf('%04d-%02d-01', $selYear, $selMonth))) . ' 23:59:59';

$allRows = fetch_pengajuan($user);
$rows = array_filter($allRows, static function ($row) use ($start, $end) {
    return $row['created_at'] >= $start && $row['created_at'] <= $end;
});

$availableYears = [];
for ($y = $nowYear; $y >= $nowYear - 4; $y--) { $availableYears[] = $y; }

require APP_ROOT . '/app/partials/head.php';
require APP_ROOT . '/app/partials/sidebar.php';
require APP_ROOT . '/app/partials/topbar.php';
?>

<main class="app-main" x-data="{ tolak:null }">
    <?php if ($flash): ?>
        <div data-flash-type="<?= e($flash['type']) ?>" data-flash-message="<?= e($flash['message']) ?>"></div>
    <?php endif; ?>

    <section class="dash-panel">
        <div class="dash-panel__head">
            <div>
                <span class="dash-panel__eyebrow">Keputusan</span>
                <h3 class="dash-panel__title">Daftar Pengajuan — <?= e(indonesian_month_full($selMonth)) ?> <?= $selYear ?></h3>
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
                        <th>Nomor</th>
                        <th>Pengaju</th>
                        <th>Judul</th>
                        <th>Status</th>
                        <th class="text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($rows)): ?>
                        <tr><td colspan="5" class="text-center" style="padding:2rem;color:oklch(0.45 0.018 255)">Tidak ada pengajuan pada bulan ini.</td></tr>
                    <?php endif; ?>
                    <?php foreach ($rows as $row): ?>
                        <tr>
                            <td><code class="app-code"><?= e($row['nomor_pengajuan']) ?></code></td>
                            <td><?= e($row['nama_pengaju']) ?></td>
                            <td class="font-semibold"><?= e($row['judul']) ?></td>
                            <td><span class="<?= status_badge_class($row['status']) ?>"><?= e(status_label($row['status'])) ?></span></td>
                            <td>
                                <div class="app-actions">
                                    <a class="app-btn app-btn--ghost" href="<?= page_url('shared/pengajuan-detail.php?id=' . (int) $row['id_pengajuan']) ?>">Detail</a>
                                    <?php if ($row['status'] === 'diteruskan'): ?>
                                        <form method="post" action="<?= base_url('actions/pengajuan/update_status.php') ?>" class="js-confirm-form" data-confirm-text="Pengajuan akan diterima dan masuk ke daftar surat bendahara.">
                                            <input type="hidden" name="id_pengajuan" value="<?= (int) $row['id_pengajuan'] ?>">
                                            <input type="hidden" name="status" value="disetujui">
                                            <input type="hidden" name="catatan" value="Pengajuan diterima.">
                                            <button class="app-btn app-btn--primary" style="height:30px">Terima</button>
                                        </form>
                                        <button type="button" class="app-btn app-btn--danger-ghost" style="height:30px" @click="tolak=<?= (int) $row['id_pengajuan'] ?>">Tolak</button>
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
        <?php if ($row['status'] === 'diteruskan'): ?>
            <div x-show="tolak===<?= (int) $row['id_pengajuan'] ?>" x-cloak class="app-overlay">
                <form method="post" action="<?= base_url('actions/pengajuan/update_status.php') ?>" class="app-modal" @click.outside="tolak=null">
                    <div class="app-modal__head">
                        <h3 class="app-modal__title">Alasan Penolakan</h3>
                        <button type="button" class="app-modal__close" @click="tolak=null"><i class="ti ti-x"></i></button>
                    </div>
                    <div class="app-modal__body">
                        <input type="hidden" name="id_pengajuan" value="<?= (int) $row['id_pengajuan'] ?>">
                        <input type="hidden" name="status" value="ditolak">
                        <label class="app-field app-field--span">
                            <span class="app-field__label">Alasan Tolak</span>
                            <textarea class="app-field__input" name="catatan" rows="4" required placeholder="Tuliskan alasan agar pegawai dapat mengetahuinya."></textarea>
                        </label>
                    </div>
                    <div class="app-modal__foot">
                        <button type="button" class="app-btn app-btn--secondary" @click="tolak=null">Batal</button>
                        <button class="app-btn app-btn--danger-ghost" type="submit">Tolak Pengajuan</button>
                    </div>
                </form>
            </div>
        <?php endif; ?>
    <?php endforeach; ?>
</main>

<?php require APP_ROOT . '/app/partials/footer.php'; ?>
