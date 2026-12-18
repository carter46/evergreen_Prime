<?php
/**
 * Evergreen Prime - Database Connection Helper
 * Include when database is needed.
 */

$configPath = dirname(__DIR__) . '/config.php';
if (!file_exists($configPath)) {
    throw new RuntimeException('config.php not found');
}
// Swallow accidental UTF-8 BOM / whitespace from config.php so APIs stay valid JSON.
ob_start();
$config = include $configPath;
ob_end_clean();
if (!is_array($config)) {
    throw new RuntimeException('config.php must return an array');
}
$dbConfig = $config['db'] ?? [];

$host = getenv('DB_HOST') ?: ($dbConfig['host'] ?? 'localhost');
$port = getenv('DB_PORT') ?: ($dbConfig['port'] ?? '3306');
$dbName = getenv('DB_NAME') ?: ($dbConfig['name'] ?? 'evergreen_prime');
$user = getenv('DB_USER') ?: ($dbConfig['user'] ?? '');
$pass = getenv('DB_PASS');
if ($pass === false) {
    $pass = $dbConfig['pass'] ?? '';
}

if ($user === '' || $user === null) {
    throw new RuntimeException('Database credentials not configured. Set db.user/db.pass in config.php or DB_USER/DB_PASS env vars.');
}

$dsn = "mysql:host={$host};port={$port};dbname={$dbName};charset=utf8mb4";
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

return new PDO($dsn, $user, $pass, $options);
