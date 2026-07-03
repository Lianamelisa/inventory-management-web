<?php

require_once __DIR__ . '/../../app/bootstrap.php';
$user = require_level(['pegawai']);
require_post();

try {
    $idPengajuan = post_int('id_pengajuan');

    if ($idPengajuan > 0) {
        resend_revised_pengajuan(
            $idPengajuan,
            (int) $user['id_user'],
            post_string('judul'),
            post_string('alasan'),
            $_POST['items'] ?? []
        );
        back_with('success', 'Pengajuan revisi berhasil dikirim ulang.', 'pegawai/pengajuan.php');
    }

    create_pengajuan(
        (int) $user['id_user'],
        post_string('judul'),
        post_string('alasan'),
        $_POST['items'] ?? []
    );
    back_with('success', 'Pengajuan berhasil dibuat.', 'pegawai/pengajuan.php');
} catch (Throwable $exception) {
    back_with('error', $exception->getMessage(), 'pegawai/pengajuan.php');
}
