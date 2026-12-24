<?php
declare(strict_types=1);

function start_student_session(): void
{
    if (session_status() === PHP_SESSION_ACTIVE) {
        return;
    }

    ini_set('session.use_strict_mode', '1');
    session_set_cookie_params([
        'lifetime' => 0,
        'path' => '/',
        'secure' => isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_start();
}

function student_database(): PDO
{
    $configPath = dirname(__DIR__) . '/config.local.php';
    if (!is_file($configPath)) {
        throw new RuntimeException('Missing config.local.php.');
    }

    $config = require $configPath;
    if (
        !is_array($config)
        || !isset($config['host'], $config['database'], $config['username'], $config['password'])
        || !is_string($config['host'])
        || !is_string($config['database'])
        || !is_string($config['username'])
        || !is_string($config['password'])
    ) {
        throw new RuntimeException('Invalid database configuration.');
    }

    if (!extension_loaded('pdo_mysql')) {
        throw new RuntimeException('The pdo_mysql extension is required.');
    }

    $dsn = 'mysql:host=' . $config['host']
        . ';dbname=' . $config['database']
        . ';charset=utf8mb4';

    return new PDO($dsn, $config['username'], $config['password'], [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);
}

function send_json_response(int $status, array $payload): void
{
    http_response_code($status);
    header('Content-Type: application/json; charset=utf-8');
    header('Cache-Control: no-store');
    echo json_encode($payload, JSON_UNESCAPED_UNICODE);
    exit;
}
