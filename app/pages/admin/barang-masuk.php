<?php

require_once __DIR__ . '/../../bootstrap.php';

$user = require_level(['admin']);
$GLOBALS['activeMenu'] = 'barang_masuk';
$title = 'Barang Masuk';
$pageTitle = 'Barang Masuk';
$flash = flash_get();
$barang = fetch_barang('aktif');
$rows = fetch_barang_masuk();
$pengajuan = array_filter(fetch_pengajuan(['level' => 'admin', 'id_user' => $user['id_user']]), static fn ($row) => in_array($row['status'], ['disetujui'], true));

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
                <h3 class="dash-panel__title">Barang Masuk</h3>
            </div>
            <button class="app-btn app-btn--primary" @click="modal=true">
                <i class="ti ti-plus"></i> Tambah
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
                        <th>Sumber</th>
                        <th>Pengajuan</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($rows)): ?>
                        <tr><td colspan="5" class="text-center" style="padding:2rem;color:oklch(0.45 0.018 255)">Belum ada data barang masuk.</td></tr>
                    <?php endif; ?>
                    <?php foreach ($rows as $row): ?>
                        <tr>
                            <td><?= e(format_indonesian_date($row['tanggal_masuk'], false)) ?></td>
                            <td>
                                <div class="font-semibold"><?= e($row['nama_barang']) ?></div>
                                <div class="app-meta"><?= e($row['kode_barang']) ?></div>
                            </td>
                            <td><?= (int) $row['jumlah'] ?> <?= e($row['nama_satuan']) ?></td>
                            <td><?= e($row['sumber'] ?: '-') ?></td>
                            <td>
                                <?php if (!empty($row['id_pengajuan'])): ?>
                                    <a href="<?= page_url('shared/pengajuan-detail.php?id=' . (int) $row['id_pengajuan']) ?>" class="app-link">
                                        Lihat pengajuan
                                    </a>
                                <?php else: ?>
                                    <span class="app-meta">Manual</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </section>

    <div x-show="modal" x-cloak class="app-overlay">
        <form method="post" action="<?= base_url('actions/stock/barang_masuk_save.php') ?>" class="app-modal app-modal--wide" @click.outside="modal=false">
            <div class="app-modal__head">
                <h3 class="app-modal__title">Tambah Barang Masuk</h3>
                <button type="button" class="app-modal__close" @click="modal=false"><i class="ti ti-x"></i></button>
            </div>
            <div class="app-modal__body app-modal__body--grid">
                <label class="app-field app-field--span">
                    <span class="app-field__label">Barang</span>
                    <select class="app-field__input js-select" name="id_barang" required>
                        <option value="">Pilih barang</option>
                        <?php foreach ($barang as $item): ?>
                            <option value="<?= (int) $item['id_barang'] ?>"><?= e($item['kode_barang'] . ' - ' . $item['nama_barang']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </label>
                <label class="app-field">
                    <span class="app-field__label">Tanggal</span>
                    <input class="app-field__input js-date" name="tanggal_masuk" value="<?= date('Y-m-d') ?>" required>
                </label>
                <label class="app-field">
                    <span class="app-field__label">Jumlah</span>
                    <input class="app-field__input" type="number" min="1" name="jumlah" required>
                </label>
                <label class="app-field app-field--span">
                    <span class="app-field__label">Pengajuan Disetujui</span>
                    <select class="app-field__input js-select" name="id_pengajuan">
                        <option value="">Tanpa pengajuan</option>
                        <?php foreach ($pengajuan as $p): ?>
                            <option value="<?= (int) $p['id_pengajuan'] ?>"><?= e($p['nomor_pengajuan'] . ' - ' . $p['judul']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </label>
                <label class="app-field">
                    <span class="app-field__label">Sumber</span>
                    <input class="app-field__input" name="sumber" placeholder="Pengadaan / stok awal">
                </label>
                <label class="app-field">
                    <span class="app-field__label">Keterangan</span>
                    <input class="app-field__input" name="keterangan">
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
