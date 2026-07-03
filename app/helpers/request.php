<?php

require_once __DIR__ . '/flash.php';
require_once __DIR__ . '/url.php';

function require_post(): void
{
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        flash_set('error', 'Metode request tidak valid.');
        redirect_page('dashboard.php');
    }
}

function post_string(string $key, string $default = ''): string
{
    return trim((string) ($_POST[$key] ?? $default));
}

function post_int(string $key, int $default = 0): int
{
    return (int) ($_POST[$key] ?? $default);
}

function back_with(string $type, string $message, string $fallback): void
{
    flash_set($type, $message);
    $referer = $_SERVER['HTTP_REFERER'] ?? '';
    if ($referer !== '') {
        header('Location: ' . $referer);
    } else {
        header('Location: ' . page_url($fallback));
    }
    exit;
}

function checked(bool $condition): string
{
    return $condition ? 'checked' : '';
}

function selected(bool $condition): string
{
    return $condition ? 'selected' : '';
}
