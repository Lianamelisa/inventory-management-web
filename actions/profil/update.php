<?php

require_once __DIR__ . '/../../app/bootstrap.php';
$user = require_login();
require_post();

try {
    $namaLengkap = post_string('nama_lengkap');
    $username = post_string('username');

    if ($namaLengkap === '' || $username === '') {
        throw new RuntimeException('Nama lengkap dan username wajib diisi.');
    }

    // Cek username unik (selain diri sendiri)
    $check = db()->prepare('SELECT id_user FROM tb_user WHERE username = :u AND id_user != :id LIMIT 1');
    $check->execute(['u' => $username, 'id' => (int) $user['id_user']]);
    if ($check->fetch()) {
        throw new RuntimeException('Username sudah dipakai user lain.');
    }

    // Handle foto upload
    $foto = $user['foto'];
    if (!empty($_FILES['foto']) && $_FILES['foto']['error'] === UPLOAD_ERR_OK) {
        $allowed = ['image/jpeg', 'image/png', 'image/webp'];
        $mime = mime_content_type($_FILES['foto']['tmp_name']);
        if (!in_array($mime, $allowed, true)) {
            throw new RuntimeException('Format foto harus JPG, PNG, atau WebP.');
        }
        if ($_FILES['foto']['size'] > 2 * 1024 * 1024) {
            throw new RuntimeException('Ukuran foto maksimal 2MB.');
        }

        $ext = match ($mime) {
            'image/jpeg' => 'jpg',
            'image/png' => 'png',
            'image/webp' => 'webp',
            default => 'jpg',
        };
        $filename = 'user_' . (int) $user['id_user'] . '_' . time() . '.' . $ext;
        $dest = __DIR__ . '/../../uploads/foto/' . $filename;

        if (!move_uploaded_file($_FILES['foto']['tmp_name'], $dest)) {
            throw new RuntimeException('Gagal menyimpan foto.');
        }

        // Hapus foto lama jika ada
        if ($foto && file_exists(__DIR__ . '/../../uploads/foto/' . $foto)) {
            @unlink(__DIR__ . '/../../uploads/foto/' . $foto);
        }

        $foto = $filename;
    }

    // Update data
    $stmt = db()->prepare('UPDATE tb_user SET nama_lengkap = :nama, username = :user, foto = :foto WHERE id_user = :id');
    $stmt->execute([
        'nama' => $namaLengkap,
        'user' => $username,
        'foto' => $foto,
        'id' => (int) $user['id_user'],
    ]);

    back_with('success', 'Profil berhasil diperbarui.', 'profil.php');
} catch (Throwable $exception) {
    back_with('error', $exception->getMessage(), 'profil.php');
}
