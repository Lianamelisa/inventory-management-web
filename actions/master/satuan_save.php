<?php

require_once __DIR__ . '/../../app/bootstrap.php';
require_level(['admin']);
require_post();

try {
    save_unit($_POST);
    back_with('success', 'Satuan berhasil disimpan.', 'admin_satuan.php');
} catch (Throwable $exception) {
    back_with('error', $exception->getMessage(), 'admin_satuan.php');
}
