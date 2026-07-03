<?php

require_once __DIR__ . '/env.php';

date_default_timezone_set('Asia/Jakarta');

function db(): PDO
{
    static $pdo = null;

    if ($pdo instanceof PDO) {
        return $pdo;
    }

    $host     = (string) env('DB_HOST', '127.0.0.1');
    $database = (string) env('DB_NAME', 'db_liana_pemdaoi');
    $username = (string) env('DB_USER', 'root');
    $password = (string) env('DB_PASS', '');
    $charset  = (string) env('DB_CHARSET', 'utf8mb4');

    $dsn = "mysql:host={$host};dbname={$database};charset={$charset}";

    $pdo = new PDO($dsn, $username, $password, [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
        PDO::ATTR_PERSISTENT         => true,
        PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES {$charset} COLLATE {$charset}_unicode_ci",
    ]);

    return $pdo;
}
