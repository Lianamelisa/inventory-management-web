<?php

require_once __DIR__ . '/../../bootstrap.php';

$user = require_level(['admin']);
$GLOBALS['activeMenu'] = 'user';
$title = 'Data Pengguna';
$pageTitle = 'Pengguna';
$flash = flash_get();
$rows = fetch_all_users();
$roles = app_config('roles');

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
                <h3 class="dash-panel__title">Akun Pengguna</h3>
            </div>
            <button class="app-btn app-btn--primary" @click="edit={id_user:'', nama_lengkap:'', username:'', level:'pegawai', status:'aktif'}; modal=true">
                <i class="ti ti-plus"></i> Tambah
            </button>
        </div>

        <div class="app-table-wrap" data-table-search data-per-page="15">
            <div class="app-search">
                <input type="text" class="app-search__input" data-search-input placeholder="Cari pengguna...">
            </div>
            <table class="app-table">
                <thead>
                    <tr>
                        <th>Nama</th>
                        <th>Username</th>
                        <th>Level</th>
                        <th>Status</th>
                        <th class="text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($rows as $row): ?>
                        <tr>
                            <td class="font-semibold"><?= e($row['nama_lengkap']) ?></td>
                            <td><code class="app-code"><?= e($row['username']) ?></code></td>
                            <td><?= e(role_label($row['level'])) ?></td>
                            <td><span class="<?= user_status_badge_class($row['status']) ?>"><?= e(ucfirst($row['status'])) ?></span></td>
                            <td>
                                <div class="app-actions">
                                    <button class="app-btn app-btn--ghost" @click='edit=<?= e(json_encode($row, JSON_UNESCAPED_UNICODE)) ?>; modal=true'>Edit</button>
                                    <form method="post" action="<?= base_url('actions/master/user_reset_password.php') ?>" class="js-confirm-form" data-confirm-text="Password akan direset ke password.">
                                        <input type="hidden" name="id_user" value="<?= (int) $row['id_user'] ?>">
                                        <button class="app-btn app-btn--ghost">Reset</button>
                                    </form>
                                    <?php if ((int) $row['id_user'] !== (int) $user['id_user']): ?>
                                        <form method="post" action="<?= base_url('actions/master/user_delete.php') ?>" class="js-delete-form">
                                            <input type="hidden" name="id_user" value="<?= (int) $row['id_user'] ?>">
                                            <button class="app-btn app-btn--danger-ghost">Hapus</button>
                                        </form>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </section>

    <div x-show="modal" x-cloak class="app-overlay">
        <form method="post" action="<?= base_url('actions/master/user_save.php') ?>" class="app-modal" @click.outside="modal=false">
            <div class="app-modal__head">
                <h3 class="app-modal__title" x-text="edit.id_user ? 'Edit Pengguna' : 'Tambah Pengguna'"></h3>
                <button type="button" class="app-modal__close" @click="modal=false"><i class="ti ti-x"></i></button>
            </div>
            <input type="hidden" name="id_user" x-model="edit.id_user">
            <div class="app-modal__body">
                <label class="app-field">
                    <span class="app-field__label">Nama Lengkap</span>
                    <input class="app-field__input" name="nama_lengkap" x-model="edit.nama_lengkap" required>
                </label>
                <label class="app-field">
                    <span class="app-field__label">Username</span>
                    <input class="app-field__input" name="username" x-model="edit.username" required>
                </label>
                <label class="app-field" x-show="!edit.id_user">
                    <span class="app-field__label">Password</span>
                    <input class="app-field__input" name="password" value="password">
                </label>
                <label class="app-field">
                    <span class="app-field__label">Level</span>
                    <select class="app-field__input" name="level" x-model="edit.level">
                        <?php foreach ($roles as $key => $label): ?>
                            <option value="<?= e($key) ?>"><?= e($label) ?></option>
                        <?php endforeach; ?>
                    </select>
                </label>
                <label class="app-field">
                    <span class="app-field__label">Status</span>
                    <select class="app-field__input" name="status" x-model="edit.status">
                        <option value="aktif">Aktif</option>
                        <option value="nonaktif">Nonaktif</option>
                    </select>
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
