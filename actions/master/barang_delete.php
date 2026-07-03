<?php

require_once __DIR__ . '/../../app/bootstrap.php';
require_level(['admin']);
require_post();

set_barang_status(post_int('id_barang'), 'nonaktif');
back_with('success', 'Barang berhasil dinonaktifkan.', 'admin/barang.php');
