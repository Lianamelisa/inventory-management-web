<?php

require_once __DIR__ . '/../../app/bootstrap.php';
require_level(['admin']);
require_post();

try {
    save_barang($_POST);
    back_with('success', 'Barang berhasil disimpan.', 'admin/barang.php');
} catch (Throwable $exception) {
    back_with('error', $exception->getMessage(), 'admin/barang.php');
}
