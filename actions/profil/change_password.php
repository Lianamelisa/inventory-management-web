<?php

require_once __DIR__ . '/../../app/bootstrap.php';
$user = require_login();
require_post();

try {
    $current = post_string('current_password');
    $new = post_string('new_password');
    $confirm = post_string('confirm_password');

    if ($current === '' || $new === '' || $confirm === '') {
        throw new RuntimeException('Semua field password wajib diisi.');
    }

    if ($new !== $confirm) {
        throw new RuntimeException('Konfirmasi password tidak cocok.');
    }

    if (strlen($new) < 6) {
        throw new RuntimeException('Password baru minimal 6 karakter.');
    }

    // Verify current password
    $stmt = db()->prepare('SELECT password FROM tb_user WHERE id_user = :id');
    $stmt->execute(['id' => (int) $user['id_user']]);
    $hash = $stmt->fetchColumn();

    if (!password_verify($current, $hash)) {
        throw new RuntimeException('Password saat ini salah.');
    }

    // Update
    $stmt = db()->prepare('UPDATE tb_user SET password = :pass WHERE id_user = :id');
    $stmt->execute([
        'pass' => password_hash($new, PASSWORD_DEFAULT),
        'id' => (int) $user['id_user'],
    ]);

    back_with('success', 'Password berhasil diubah.', 'profil.php');
} catch (Throwable $exception) {
    back_with('error', $exception->getMessage(), 'profil.php');
}
