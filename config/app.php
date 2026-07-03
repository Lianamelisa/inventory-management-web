<?php

require_once __DIR__ . '/env.php';

date_default_timezone_set('Asia/Jakarta');

return [
    'name' => 'Manajemen Stok',
    'full_name' => 'Aplikasi Manajemen Stok dan Pengajuan Pengadaan Barang',
    'institution' => 'Bagian Umum Sekretariat Daerah Ogan Ilir',
    'env' => (string) env('APP_ENV', 'production'),
    'debug' => (bool) env('APP_DEBUG', false),
    'base_url' => rtrim((string) env('APP_BASE_URL', ''), '/'),
    'force_https' => (bool) env('APP_FORCE_HTTPS', false),
    'roles' => [
        'admin' => 'Admin',
        'pegawai' => 'Pegawai',
        'bendahara' => 'Bendahara',
        'kepala_bagian' => 'Kepala Bagian',
    ],
];
