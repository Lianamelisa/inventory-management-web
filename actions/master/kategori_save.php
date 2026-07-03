<?php

require_once __DIR__ . '/../../app/bootstrap.php';
require_level(['admin']);
require_post();

try {
    save_category($_POST);
    back_with('success', 'Kategori berhasil disimpan.', 'admin/kategori.php');
} catch (Throwable $exception) {
    back_with('error', $exception->getMessage(), 'admin/kategori.php');
}
