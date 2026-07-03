<?php

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/flash.php';
require_once __DIR__ . '/url.php';

function current_user(): ?array
{
    ensure_session_started();

    if (!isset($_SESSION['user_id'])) {
        return null;
    }

    $statement = db()->prepare('SELECT id_user, nama_lengkap, username, level, status, foto FROM tb_user WHERE id_user = :id_user LIMIT 1');
    $statement->execute(['id_user' => (int) $_SESSION['user_id']]);
    $user = $statement->fetch();

    if (!$user || $user['status'] !== 'aktif') {
        unset($_SESSION['user_id']);
        return null;
    }

    return $user;
}

function login_attempt(string $username, string $password): bool
{
    ensure_session_started();

    $statement = db()->prepare('SELECT * FROM tb_user WHERE username = :username AND status = "aktif" LIMIT 1');
    $statement->execute(['username' => $username]);
    $user = $statement->fetch();

    if (!$user || !password_verify($password, $user['password'])) {
        return false;
    }

    session_regenerate_id(true);
    $_SESSION['user_id'] = (int) $user['id_user'];

    return true;
}

function require_login(): array
{
    $user = current_user();

    if ($user === null) {
        flash_set('error', 'Silakan login terlebih dahulu.');
        redirect_page('login.php');
    }

    return $user;
}

function require_level(array $allowedLevels): array
{
    $user = require_login();

    if (!in_array($user['level'], $allowedLevels, true)) {
        flash_set('error', 'Anda tidak memiliki hak akses untuk halaman ini.');
        redirect_page('dashboard.php');
    }

    return $user;
}

function logout_user(): void
{
    ensure_session_started();
    $_SESSION = [];

    if (ini_get('session.use_cookies')) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000, $params['path'], $params['domain'], $params['secure'], $params['httponly']);
    }

    session_destroy();
}
