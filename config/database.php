<?php
declare(strict_types=1);
function db(): PDO {
    static $pdo;
    if ($pdo instanceof PDO) return $pdo;
    $local = __DIR__ . '/local.php';
    $c = is_file($local) ? require $local : [];
    $pdo = new PDO($c['dsn'] ?? getenv('DB_DSN') ?: 'mysql:host=localhost;dbname=cubik_home;charset=utf8mb4', $c['user'] ?? getenv('DB_USER') ?: 'cubik', $c['password'] ?? getenv('DB_PASSWORD') ?: '', [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false
    ]);
    return $pdo;
}
