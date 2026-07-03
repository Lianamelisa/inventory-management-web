<?php
/**
 * Bootstrap: load semua helper yang dibutuhkan halaman.
 * Require file ini dari halaman manapun.
 */

define('APP_ROOT', dirname(__DIR__));

// --- Load .env (paling awal, sebelum apa pun yang butuh konfigurasi) ---
require_once APP_ROOT . '/config/env.php';
load_env(APP_ROOT . '/.env');

$isProduction = strtolower((string) env('APP_ENV', 'production')) === 'production';
$isDebug      = (bool) env('APP_DEBUG', false);
$forceHttps   = (bool) env('APP_FORCE_HTTPS', false);

// --- Error handling ---
ini_set('display_errors', $isDebug ? '1' : '0');
ini_set('log_errors', '1');
ini_set('error_log', APP_ROOT . '/storage/logs/php-error.log');
error_reporting($isDebug ? E_ALL : (E_ALL & ~E_DEPRECATED & ~E_STRICT));

// --- Force HTTPS (production di belakang reverse proxy juga didukung) ---
if (!defined('APP_SKIP_HTTPS_REDIRECT') && $forceHttps && PHP_SAPI !== 'cli') {
    $isHttps = (
        (!empty($_SERVER['HTTPS']) && strtolower($_SERVER['HTTPS']) !== 'off') ||
        ($_SERVER['SERVER_PORT'] ?? '') === '443' ||
        strtolower((string) ($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '')) === 'https'
    );

    if (!$isHttps) {
        $host = $_SERVER['HTTP_HOST'] ?? '';
        $uri  = $_SERVER['REQUEST_URI'] ?? '/';
        if ($host !== '') {
            header("Location: https://{$host}{$uri}", true, 301);
            exit;
        }
    }
}

// --- Session security ---
ini_set('session.cookie_httponly', '1');
ini_set('session.cookie_samesite', 'Lax');
ini_set('session.use_strict_mode', '1');
// Hidupkan secure cookie hanya jika benar-benar di HTTPS
if (
    (!empty($_SERVER['HTTPS']) && strtolower($_SERVER['HTTPS']) !== 'off') ||
    strtolower((string) ($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '')) === 'https'
) {
    ini_set('session.cookie_secure', '1');
}

// --- Security headers ---
header('X-Content-Type-Options: nosniff');
header('X-Frame-Options: SAMEORIGIN');
header('Referrer-Policy: strict-origin-when-cross-origin');

require_once APP_ROOT . '/config/database.php';
require_once APP_ROOT . '/config/app.php';
require_once APP_ROOT . '/app/helpers/flash.php';
require_once APP_ROOT . '/app/helpers/url.php';
require_once APP_ROOT . '/app/helpers/auth.php';
require_once APP_ROOT . '/app/helpers/ui.php';
require_once APP_ROOT . '/app/helpers/request.php';
require_once APP_ROOT . '/app/helpers/master.php';
require_once APP_ROOT . '/app/helpers/stock.php';
require_once APP_ROOT . '/app/helpers/procurement.php';
require_once APP_ROOT . '/app/helpers/report.php';
