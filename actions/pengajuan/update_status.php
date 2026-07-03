<?php

require_once __DIR__ . '/../../app/bootstrap.php';
$user = require_login();
require_post();

$status = post_string('status');
$allowed = [
    'admin' => ['diteruskan', 'revisi'],
    'bendahara' => ['diteruskan', 'revisi'],
    'kepala_bagian' => ['disetujui', 'ditolak'],
];

if (!in_array($status, $allowed[$user['level']] ?? [], true)) {
    back_with('error', 'Aksi status tidak sesuai hak akses.', 'dashboard.php');
}

try {
    update_pengajuan_status(post_int('id_pengajuan'), $status, (int) $user['id_user'], post_string('catatan'));
    $fallback = $user['level'] === 'kepala_bagian' ? 'kepala/pengajuan.php' : 'bendahara/pengajuan.php';
    back_with('success', 'Status pengajuan berhasil diperbarui.', $fallback);
} catch (Throwable $exception) {
    back_with('error', $exception->getMessage(), 'dashboard.php');
}
