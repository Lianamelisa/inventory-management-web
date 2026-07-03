<?php

require_once __DIR__ . '/../../app/bootstrap.php';
$user = require_level(['pegawai']);
require_post();

delete_pengajuan_if_allowed(post_int('id_pengajuan'), (int) $user['id_user']);
    back_with('success', 'Pengajuan berhasil dibatalkan.', 'pegawai/pengajuan.php');
