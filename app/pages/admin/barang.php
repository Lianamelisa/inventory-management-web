<?php

require_once __DIR__ . '/../../bootstrap.php';

$user = require_level(['admin']);
$GLOBALS['activeMenu'] = 'barang';
$title = 'Data Barang';
$pageTitle = 'Barang';
$flash = flash_get();
$rows = fetch_barang();
$categories = fetch_categories();
$units = fetch_units();

require APP_ROOT . '/app/partials/head.php';
require APP_ROOT . '/app/partials/sidebar.php';
require APP_ROOT . '/app/partials/topbar.php';
?>

<main class="app-main" x-data="{ modal:false, edit:{}, satBaru:false }">
    <?php if ($flash): ?>
        <div data-flash-type="<?= e($flash['type']) ?>" data-flash-message="<?= e($flash['message']) ?>"></div>
    <?php endif; ?>

    <section class="dash-panel">
        <div class="dash-panel__head">
            <div>
                <span class="dash-panel__eyebrow">Master Data</span>
                <h3 class="dash-panel__title">Daftar Barang</h3>
            </div>
            <button class="app-btn app-btn--primary" @click="edit={id_barang:'', kode_barang:'', nama_barang:'', id_kategori:'', id_satuan:'', stok:0, stok_minimum:0, keterangan:'', status:'aktif'}; satBaru=false; modal=true">
                <i class="ti ti-plus"></i> Tambah
            </button>
        </div>

        <div class="app-table-wrap" data-table-search data-per-page="15">
            <div class="app-search">
                <input type="text" class="app-search__input" data-search-input placeholder="Cari barang...">
            </div>
            <table class="app-table">
                <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Nama Barang</th>
                        <th>Kategori</th>
                        <th>Stok</th>
                        <th>Status</th>
                        <th class="text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($rows as $row): ?>
                        <tr>
                            <td><code class="app-code"><?= e($row['kode_barang']) ?></code></td>
                            <td>
                                <div class="font-semibold"><?= e($row['nama_barang']) ?></div>
                                <div class="app-meta"><?= e($row['nama_satuan']) ?></div>
                            </td>
                            <td><?= e($row['nama_kategori']) ?></td>
                            <td>
                                <span class="<?= stock_badge_class((int) $row['stok'], (int) $row['stok_minimum']) ?>">
                                    <?= (int) $row['stok'] ?> <?= e($row['nama_satuan']) ?>
                                </span>
                            </td>
                            <td><span class="<?= user_status_badge_class($row['status']) ?>"><?= e(ucfirst($row['status'])) ?></span></td>
                            <td>
                                <div class="app-actions">
                                    <button class="app-btn app-btn--ghost" @click='edit=<?= e(json_encode($row, JSON_UNESCAPED_UNICODE)) ?>; satBaru=false; modal=true'>Edit</button>
                                    <form method="post" action="<?= base_url('actions/master/barang_delete.php') ?>" class="js-delete-form">
                                        <input type="hidden" name="id_barang" value="<?= (int) $row['id_barang'] ?>">
                                        <button class="app-btn app-btn--danger-ghost">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </section>

    <div x-show="modal" x-cloak class="app-overlay">
        <form method="post" action="<?= base_url('actions/master/barang_save.php') ?>" class="app-modal app-modal--wide" @click.outside="modal=false">
            <div class="app-modal__head">
                <h3 class="app-modal__title" x-text="edit.id_barang ? 'Edit Barang' : 'Tambah Barang'"></h3>
                <button type="button" class="app-modal__close" @click="modal=false"><i class="ti ti-x"></i></button>
            </div>
            <input type="hidden" name="id_barang" x-model="edit.id_barang">
            <div class="app-modal__body app-modal__body--grid">
                <label class="app-field">
                    <span class="app-field__label">Kode Barang</span>
                    <input class="app-field__input" name="kode_barang" x-model="edit.kode_barang" required>
                </label>
                <label class="app-field">
                    <span class="app-field__label">Nama Barang</span>
                    <input class="app-field__input" name="nama_barang" x-model="edit.nama_barang" required>
                </label>
                <label class="app-field">
                    <span class="app-field__label">Kategori</span>
                    <select class="app-field__input" name="id_kategori" x-model="edit.id_kategori" required>
                        <option value="">Pilih</option>
                        <?php foreach ($categories as $item): ?>
                            <option value="<?= (int) $item['id_kategori'] ?>"><?= e($item['nama_kategori']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </label>
                <label class="app-field">
                    <span class="app-field__label">Satuan</span>
                    <select class="app-field__input" name="id_satuan" x-model="edit.id_satuan" @change="satBaru = ($event.target.value === 'new')" required>
                        <option value="">Pilih</option>
                        <?php foreach ($units as $item): ?>
                            <option value="<?= (int) $item['id_satuan'] ?>"><?= e($item['nama_satuan']) ?></option>
                        <?php endforeach; ?>
                        <option value="new">Lainnya...</option>
                    </select>
                </label>
                <label class="app-field" x-show="satBaru" x-cloak>
                    <span class="app-field__label">Satuan Baru</span>
                    <input class="app-field__input" name="nama_satuan_baru" placeholder="Contoh: Galon">
                </label>
                <label class="app-field">
                    <span class="app-field__label">Stok Awal</span>
                    <input class="app-field__input" type="number" min="0" name="stok" x-model="edit.stok" required>
                </label>
                <label class="app-field">
                    <span class="app-field__label">Stok Minimum</span>
                    <input class="app-field__input" type="number" min="0" name="stok_minimum" x-model="edit.stok_minimum" required>
                </label>
                <label class="app-field">
                    <span class="app-field__label">Status</span>
                    <select class="app-field__input" name="status" x-model="edit.status">
                        <option value="aktif">Aktif</option>
                        <option value="nonaktif">Nonaktif</option>
                    </select>
                </label>
                <label class="app-field app-field--span">
                    <span class="app-field__label">Keterangan</span>
                    <textarea class="app-field__input" name="keterangan" x-model="edit.keterangan" rows="2"></textarea>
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
