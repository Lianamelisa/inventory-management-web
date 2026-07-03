<?php

require_once __DIR__ . '/../../app/bootstrap.php';
require_level(['admin']);
require_post();

try {
    delete_category(post_int('id_kategori'));
    back_with('success', 'Kategori berhasil dihapus.', 'admin/kategori.php');
} catch (Throwable $exception) {
    back_with('error', 'Kategori sudah digunakan dan tidak dapat dihapus.', 'admin/kategori.php');
}
