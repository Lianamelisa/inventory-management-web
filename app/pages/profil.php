<?php

require_once __DIR__ . '/../bootstrap.php';

$user = require_login();
$GLOBALS['activeMenu'] = 'profil';
$title = 'Profil';
$pageTitle = 'Profil';
$flash = flash_get();

$fotoUrl = $user['foto']
    ? base_url('uploads/foto/' . $user['foto'])
    : null;

require APP_ROOT . '/app/partials/head.php';
require APP_ROOT . '/app/partials/sidebar.php';
require APP_ROOT . '/app/partials/topbar.php';
?>

<main class="app-main" x-data="{ tab:'profil', preview: '<?= e($fotoUrl ?: '') ?>' }">
    <?php if ($flash): ?>
        <div data-flash-type="<?= e($flash['type']) ?>" data-flash-message="<?= e($flash['message']) ?>"></div>
    <?php endif; ?>

    <section class="dash-panel">
        <div class="dash-panel__head">
            <div>
                <span class="dash-panel__eyebrow">Akun</span>
                <h3 class="dash-panel__title">Profil Saya</h3>
            </div>
        </div>

        <div class="app-profil">
            <div class="app-profil__avatar-wrap">
                <template x-if="preview">
                    <img :src="preview" alt="Foto profil" class="app-profil__avatar-img">
                </template>
                <template x-if="!preview">
                    <span class="app-profil__avatar-placeholder">
                        <?= e(strtoupper(substr($user['nama_lengkap'], 0, 2))) ?>
                    </span>
                </template>
            </div>
            <div class="app-profil__info">
                <div class="app-profil__name"><?= e($user['nama_lengkap']) ?></div>
                <div class="app-profil__meta"><?= e($user['username']) ?> · <?= e(role_label($user['level'])) ?></div>
            </div>
        </div>

        <div class="app-tabs">
            <button type="button" class="app-tabs__btn" :class="tab === 'profil' ? 'is-active' : ''" @click="tab='profil'">Edit Profil</button>
            <button type="button" class="app-tabs__btn" :class="tab === 'password' ? 'is-active' : ''" @click="tab='password'">Ubah Password</button>
        </div>

        <div x-show="tab === 'profil'" x-cloak>
            <form method="post" action="<?= base_url('actions/profil/update.php') ?>" enctype="multipart/form-data" class="app-profil-form">
                <div class="app-field">
                    <span class="app-field__label">Foto Profil</span>
                    <div class="app-profil__upload">
                        <template x-if="preview">
                            <img :src="preview" alt="" class="app-profil__upload-preview">
                        </template>
                        <template x-if="!preview">
                            <span class="app-profil__upload-empty">
                                <i class="ti ti-camera"></i>
                            </span>
                        </template>
                        <div class="app-profil__upload-text">
                            <button type="button" class="app-btn app-btn--secondary" style="height:30px;font-size:0.75rem" @click="$refs.fotoInput.click()">Pilih Foto</button>
                            <span class="app-meta">JPG, PNG, WebP · Maks 2MB</span>
                        </div>
                    </div>
                    <input type="file" name="foto" accept="image/jpeg,image/png,image/webp" class="sr-only" x-ref="fotoInput"
                        @change="if($event.target.files[0]) preview = URL.createObjectURL($event.target.files[0])">
                </div>
                <label class="app-field">
                    <span class="app-field__label">Nama Lengkap</span>
                    <input class="app-field__input" name="nama_lengkap" value="<?= e($user['nama_lengkap']) ?>" required>
                </label>
                <label class="app-field">
                    <span class="app-field__label">Username</span>
                    <input class="app-field__input" name="username" value="<?= e($user['username']) ?>" required>
                </label>
                <label class="app-field">
                    <span class="app-field__label">Level</span>
                    <input class="app-field__input" value="<?= e(role_label($user['level'])) ?>" disabled>
                </label>
                <div class="app-profil-form__foot">
                    <button class="app-btn app-btn--primary" type="submit">Simpan Perubahan</button>
                </div>
            </form>
        </div>

        <div x-show="tab === 'password'" x-cloak>
            <form method="post" action="<?= base_url('actions/profil/change_password.php') ?>" class="app-profil-form">
                <label class="app-field">
                    <span class="app-field__label">Password Saat Ini</span>
                    <input class="app-field__input" type="password" name="current_password" required>
                </label>
                <label class="app-field">
                    <span class="app-field__label">Password Baru</span>
                    <input class="app-field__input" type="password" name="new_password" required>
                </label>
                <label class="app-field">
                    <span class="app-field__label">Konfirmasi Password Baru</span>
                    <input class="app-field__input" type="password" name="confirm_password" required>
                </label>
                <div class="app-profil-form__foot">
                    <button class="app-btn app-btn--primary" type="submit">Ubah Password</button>
                </div>
            </form>
        </div>
    </section>
</main>

<?php require APP_ROOT . '/app/partials/footer.php'; ?>
