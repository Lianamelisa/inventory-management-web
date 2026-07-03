<?php

require_once __DIR__ . '/../../app/bootstrap.php';
$user = require_level(['admin', 'pegawai']);
require_post();

try {
    create_barang_keluar(
        post_int('id_barang'),
        (int) $user['id_user'],
        post_int('jumlah'),
        post_string('tanggal_keluar', date('Y-m-d')),
        post_string('keperluan')
    );
    $fallback = $user['level'] === 'pegawai' ? 'pegawai/pengambilan.php' : 'admin/barang-keluar.php';
    back_with('success', 'Barang keluar berhasil dicatat.', $fallback);
} catch (Throwable $exception) {
    $fallback = $user['level'] === 'pegawai' ? 'pegawai/pengambilan.php' : 'admin/barang-keluar.php';
    back_with('error', $exception->getMessage(), $fallback);
}
