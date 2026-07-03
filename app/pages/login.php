<?php

require_once __DIR__ . '/../bootstrap.php';

if (current_user() !== null) {
    redirect_to('app/pages/dashboard.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim((string) ($_POST['username'] ?? ''));
    $password = (string) ($_POST['password'] ?? '');

    if ($username === '' || $password === '') {
        flash_set('error', 'Username dan password wajib diisi.');
    } elseif (login_attempt($username, $password)) {
        flash_set('success', 'Login berhasil.');
        redirect_to('app/pages/dashboard.php');
    } else {
        flash_set('error', 'Username atau password salah.');
    }
}

$flash = flash_get();
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk - <?= e(app_config('name')) ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/tabler-icons.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap">
    <link rel="icon" href="<?= base_url('assets/img/favicon.png') ?>" type="image/png">
    <link rel="stylesheet" href="<?= base_url('assets/css/app.css') ?>">
</head>
<body class="auth-shell">
    <?php if ($flash): ?>
        <div data-flash-type="<?= e($flash['type']) ?>" data-flash-message="<?= e($flash['message']) ?>"></div>
    <?php endif; ?>

    <div class="auth-frame">
        <div class="auth-rule auth-rule--top" aria-hidden="true"></div>

        <main class="auth-stage">
            <section class="auth-identity">
                <img src="<?= base_url('assets/img/logo.png') ?>" alt="Lambang Kabupaten Ogan Ilir" class="auth-identity__logo">
                <div class="auth-identity__kop">
                    <span class="auth-identity__pemda">Pemerintah Kabupaten</span>
                    <span class="auth-identity__nama">Ogan Ilir</span>
                </div>
                <hr class="auth-identity__sep">
                <h1 class="auth-identity__title">Manajemen Stok dan Pengadaan Barang</h1>
                <p class="auth-identity__divisi">Bagian Umum Sekretariat Daerah</p>
            </section>

            <section class="auth-form-wrap" x-data="{ show:false }">
                <header class="auth-form-wrap__header">
                    <span class="auth-form-wrap__step">01</span>
                    <h2 class="auth-form-wrap__title">Masuk</h2>
                </header>
                <form method="post" class="auth-form" novalidate>
                    <label class="auth-field">
                        <span class="auth-field__label">Username</span>
                        <input name="username" type="text" class="auth-input" autocomplete="username" required autofocus>
                    </label>
                    <label class="auth-field">
                        <span class="auth-field__label">Password</span>
                        <span class="auth-field__control">
                            <input name="password" :type="show ? 'text' : 'password'" class="auth-input auth-input--pad" autocomplete="current-password" required>
                            <button type="button" class="auth-field__toggle" @click="show = !show" :aria-label="show ? 'Sembunyikan password' : 'Tampilkan password'">
                                <i class="ti" :class="show ? 'ti-eye-off' : 'ti-eye'"></i>
                            </button>
                        </span>
                    </label>
                    <button type="submit" class="auth-submit"><span>Masuk</span><i class="ti ti-arrow-narrow-right" aria-hidden="true"></i></button>
                </form>
            </section>
        </main>

        <footer class="auth-foot">
            <span><?= e(app_config('institution')) ?></span>
            <span>v1.0 &middot; <?= date('Y') ?></span>
        </footer>
    </div>

    <script src="<?= base_url('assets/js/app.js') ?>"></script>
</body>
</html>
