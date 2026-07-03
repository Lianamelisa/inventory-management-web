<?php

function app_config(?string $key = null)
{
    static $config = null;

    if ($config === null) {
        $config = require __DIR__ . '/../../config/app.php';
    }

    return $key === null ? $config : ($config[$key] ?? null);
}

function base_url(string $path = ''): string
{
    $base = rtrim((string) app_config('base_url'), '/');
    $path = ltrim($path, '/');

    return $path === '' ? $base : $base . '/' . $path;
}

/** Shortcut: path halaman relatif dari base_url */
function page_url(string $page): string
{
    return base_url('app/pages/' . ltrim($page, '/'));
}

function redirect_to(string $path): void
{
    header('Location: ' . base_url($path));
    exit;
}

function redirect_page(string $page): void
{
    header('Location: ' . page_url($page));
    exit;
}

function e(?string $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function partial(string $name): void
{
    require (defined('APP_ROOT') ? APP_ROOT : dirname(__DIR__, 2)) . '/app/partials/' . $name . '.php';
}
