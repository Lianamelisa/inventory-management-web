<?php

require_once __DIR__ . '/../../app/bootstrap.php';
$user = require_level(['bendahara', 'admin']);
require_post();

try {
    archive_surat_with_perihal(post_int('id_surat'), (int) $user['id_user'], post_string('perihal'));
    back_with('success', 'Surat berhasil diarsipkan.', 'shared/surat-pengadaan.php');
} catch (Throwable $exception) {
    back_with('error', $exception->getMessage(), 'shared/surat-pengadaan.php');
}
