<?php

require_once __DIR__ . '/../../app/bootstrap.php';
$user = require_level(['admin']);
require_post();

try {
    create_barang_masuk(
        post_int('id_barang'),
        (int) $user['id_user'],
        post_int('jumlah'),
        post_string('tanggal_masuk', date('Y-m-d')),
        post_int('id_pengajuan') ?: null,
        post_string('sumber'),
        post_string('keterangan')
    );
    back_with('success', 'Barang masuk berhasil disimpan.', 'admin/barang-masuk.php');
} catch (Throwable $exception) {
    back_with('error', $exception->getMessage(), 'admin/barang-masuk.php');
}
