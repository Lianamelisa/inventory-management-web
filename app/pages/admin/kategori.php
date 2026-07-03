<?php

require_once __DIR__ . '/../../bootstrap.php';

$user = require_level(['admin']);
$GLOBALS['activeMenu'] = 'kategori';
$title = 'Kategori';
$pageTitle = 'Kategori';
$flash = flash_get();
$rows = fetch_categories();

require APP_ROOT . '/app/partials/head.php';
require APP_ROOT . '/app/partials/sidebar.php';
require APP_ROOT . '/app/partials/topbar.php';
?>

<main class="app-main" x-data="{ modal:false, edit:{} }">
    <?php if ($flash): ?>
        <div data-flash-type="<?= e($flash['type']) ?>" data-flash-message="<?= e($flash['message']) ?>"></div>
    <?php endif; ?>

    <section class="dash-panel">
        <div class="dash-panel__head">
            <div>
                <span class="dash-panel__eyebrow">Master Data</span>
                <h3 class="dash-panel__title">Kategori Barang</h3>
            </div>
            <button class="app-btn app-btn--primary" @click="edit={id_kategori:'', nama_kategori:'', keterangan:''}; modal=true">
                <i class="ti ti-plus"></i> Tambah
            </button>
        </div>

        <div class="app-table-wrap">
            <table class="app-table">
                <thead>
                    <tr>
                        <th>Nama Kategori</th>
                        <th>Keterangan</th>
                        <th class="text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($rows as $row): ?>
                        <tr>
                            <td class="font-semibold"><?= e($row['nama_kategori']) ?></td>
                            <td><?= e($row['keterangan'] ?: '-') ?></td>
                            <td>
                                <div class="app-actions">
                                    <button class="app-btn app-btn--ghost" @click='edit=<?= e(json_encode($row, JSON_UNESCAPED_UNICODE)) ?>; modal=true'>Edit</button>
                                    <form method="post" action="<?= base_url('actions/master/kategori_delete.php') ?>" class="js-delete-form">
                                        <input type="hidden" name="id_kategori" value="<?= (int) $row['id_kategori'] ?>">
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
        <form method="post" action="<?= base_url('actions/master/kategori_save.php') ?>" class="app-modal" @click.outside="modal=false">
            <div class="app-modal__head">
                <h3 class="app-modal__title" x-text="edit.id_kategori ? 'Edit Kategori' : 'Tambah Kategori'"></h3>
                <button type="button" class="app-modal__close" @click="modal=false"><i class="ti ti-x"></i></button>
            </div>
            <input type="hidden" name="id_kategori" x-model="edit.id_kategori">
            <div class="app-modal__body">
                <label class="app-field">
                    <span class="app-field__label">Nama Kategori</span>
                    <input class="app-field__input" name="nama_kategori" x-model="edit.nama_kategori" required>
                </label>
                <label class="app-field">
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
