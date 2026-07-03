<?php

require_once __DIR__ . '/../../app/bootstrap.php';
require_level(['admin']);
require_post();

reset_user_password(post_int('id_user'), 'password');
back_with('success', 'Password user direset ke password.', 'admin/user.php');
