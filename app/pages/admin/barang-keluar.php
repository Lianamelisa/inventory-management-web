<?php

require_once __DIR__ . '/../../bootstrap.php';

$user = require_level(['admin']);
$GLOBALS['activeMenu'] = 'barang_keluar';
$title = 'Barang Keluar';
$pageTitle = 'Barang Keluar';
$flash = flash_get();
$barang = fetch_barang('aktif');
$rows = fetch_barang_keluar();

require APP_ROOT . '/app/partials/head.php';
require APP_ROOT . '/app/partials/sidebar.php';
require APP_ROOT . '/app/partials/topbar.php';
?>

<main class="app-main" x-data="{ modal:false }">
    <?php if ($flash): ?>
        <div data-flash-type="<?= e($flash['type']) ?>" data-flash-message="<?= e($flash['message']) ?>"></div>
    <?php endif; ?>

    <section class="dash-panel">
        <div class="dash-panel__head">
            <div>
                <span class="dash-panel__eyebrow">Transaksi</span>
                <h3 class="dash-panel__title">Barang Keluar</h3>
            </div>
            <button class="app-btn app-btn--primary" @click="modal=true">
                <i class="ti ti-plus"></i> Catat Keluar
            </button>
        </div>

        <div class="app-table-wrap" data-table-search data-per-page="15">
            <div class="app-search">
                <input type="text" class="app-search__input" data-search-input placeholder="Cari...">
            </div>
            <table class="app-table">
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>Barang</th>
                        <th>Jumlah</th>
                        <th>Pengambil</th>
                        <th>Keperluan</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($rows)): ?>
                        <tr><td colspan="5" class="text-center" style="padding:2rem;color:oklch(0.45 0.018 255)">Belum ada data barang keluar.</td></tr>
                    <?php endif; ?>
                    <?php foreach ($rows as $row): ?>
                        <tr>
                            <td><?= e(format_indonesian_date($row['tanggal_keluar'], false)) ?></td>
                            <td>
                                <div class="font-semibold"><?= e($row['nama_barang']) ?></div>
                                <div class="app-meta"><?= e($row['kode_barang']) ?></div>
                            </td>
                            <td><?= (int) $row['jumlah'] ?> <?= e($row['nama_satuan']) ?></td>
                            <td><?= e($row['nama_lengkap']) ?></td>
                            <td><?= e($row['keperluan']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </section>

    <div x-show="modal" x-cloak class="app-overlay">
        <form method="post" action="<?= base_url('actions/stock/barang_keluar_save.php') ?>" class="app-modal app-modal--wide" @click.outside="modal=false">
            <div class="app-modal__head">
                <h3 class="app-modal__title">Catat Barang Keluar</h3>
                <button type="button" class="app-modal__close" @click="modal=false"><i class="ti ti-x"></i></button>
            </div>
            <div class="app-modal__body app-modal__body--grid">
                <label class="app-field app-field--span">
                    <span class="app-field__label">Barang</span>
                    <select class="app-field__input js-select" name="id_barang" required>
                        <option value="">Pilih barang</option>
                        <?php foreach ($barang as $item): ?>
                            <option value="<?= (int) $item['id_barang'] ?>"><?= e($item['kode_barang'] . ' - ' . $item['nama_barang'] . ' (stok ' . $item['stok'] . ')') ?></option>
                        <?php endforeach; ?>
                    </select>
                </label>
                <label class="app-field">
                    <span class="app-field__label">Tanggal</span>
                    <input class="app-field__input js-date" name="tanggal_keluar" value="<?= date('Y-m-d') ?>" required>
                </label>
                <label class="app-field">
                    <span class="app-field__label">Jumlah</span>
                    <input class="app-field__input" type="number" min="1" name="jumlah" required>
                </label>
                <label class="app-field app-field--span">
                    <span class="app-field__label">Keperluan</span>
                    <textarea class="app-field__input" name="keperluan" rows="2" required></textarea>
                </label>
            </div>
            <div class="app-modal__foot">
                <button type="button" class="app-btn app-btn--secondary" @click="modal=false">Batal</button>
                <button class="app-btn app-btn--primary" type="submit">Simpan</button>
            </div>
        </form>
    </div>
</main>

<?php require APP_ROOT . '/app/partials/footer.php'; ?>
