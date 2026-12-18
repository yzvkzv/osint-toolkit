<?php
declare(strict_types=1);

$configFile = dirname(__DIR__) . '/config/config.php';
$config = is_file($configFile) ? require $configFile : require dirname(__DIR__) . '/config/config.example.php';

// Load the deployment-injected URLhaus key without storing it in the public repository.
$urlhausConfigFile = dirname(__DIR__) . '/config/urlhaus.php';
if (is_file($urlhausConfigFile)) {
    $urlhausConfig = require $urlhausConfigFile;
    if (is_array($urlhausConfig)) {
        $config = array_merge($config, $urlhausConfig);
    }
}

date_default_timezone_set($config['timezone'] ?? 'Asia/Jakarta');

function db(): ?PDO {
    static $pdo = null;
    global $config;
    if ($pdo instanceof PDO) return $pdo;
    $d = $config['database'] ?? [];
    if (empty($d['name']) || ($d['username'] ?? '') === 'db_user') return null;
    $dsn = sprintf('mysql:host=%s;dbname=%s;charset=%s', $d['host'], $d['name'], $d['charset'] ?? 'utf8mb4');
    try {
        $pdo = new PDO($dsn, $d['username'], $d['password'], [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]);
        return $pdo;
    } catch (Throwable $e) {
        return null;
    }
}
