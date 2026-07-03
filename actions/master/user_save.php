<?php

require_once __DIR__ . '/../../app/bootstrap.php';
require_level(['admin']);
require_post();

try {
    save_user($_POST);
    back_with('success', 'Data user berhasil disimpan.', 'admin/user.php');
} catch (Throwable $exception) {
    back_with('error', $exception->getMessage(), 'admin/user.php');
}
