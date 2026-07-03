<?php

require_once __DIR__ . '/../../app/bootstrap.php';
require_level(['admin']);
require_post();

set_user_status(post_int('id_user'), 'nonaktif');
back_with('success', 'User berhasil dinonaktifkan.', 'admin/user.php');
