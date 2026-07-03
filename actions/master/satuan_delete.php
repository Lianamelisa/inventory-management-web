<?php

require_once __DIR__ . '/../../app/bootstrap.php';
require_level(['admin']);
require_post();

try {
    delete_unit(post_int('id_satuan'));
    back_with('success', 'Satuan berhasil dihapus.', 'admin_satuan.php');
} catch (Throwable $exception) {
    back_with('error', 'Satuan sudah digunakan dan tidak dapat dihapus.', 'admin_satuan.php');
}
