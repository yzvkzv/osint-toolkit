<?php
declare(strict_types=1);

/**
 * Restricted database bridge.
 * Supported operations: health, list_tables.
 * No arbitrary SQL and no resident/household record access.
 */
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
header('X-Content-Type-Options: nosniff');
header('Allow: POST');

function respond(int $status, array $payload): never {
    http_response_code($status);
    echo json_encode($payload, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
    exit;
}

if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
    respond(405, ['ok' => false, 'error' => 'method_not_allowed']);
}

$configPath = dirname(__DIR__) . '/config/db_bridge.php';
if (!is_file($configPath)) {
    respond(503, ['ok' => false, 'error' => 'bridge_not_configured']);
}
$config = require $configPath;
if (!is_array($config)) {
    respond(503, ['ok' => false, 'error' => 'bridge_not_configured']);
}

$expectedToken = (string)($config['token'] ?? '');
$providedToken = (string)($_SERVER['HTTP_AUTHORIZATION'] ?? '');
if (str_starts_with($providedToken, 'Bearer ')) {
    $providedToken = substr($providedToken, 7);
} else {
    $providedToken = '';
}
if ($expectedToken === '' || $providedToken === '' || !hash_equals($expectedToken, $providedToken)) {
    respond(401, ['ok' => false, 'error' => 'unauthorized']);
}

$contentLength = (int)($_SERVER['CONTENT_LENGTH'] ?? 0);
if ($contentLength > 2048) {
    respond(413, ['ok' => false, 'error' => 'request_too_large']);
}
$input = json_decode((string)file_get_contents('php://input'), true);
if (!is_array($input) || !isset($input['operation']) || !is_string($input['operation'])) {
    respond(400, ['ok' => false, 'error' => 'invalid_request']);
}

try {
    $db = $config['database'] ?? [];
    foreach (['host', 'name', 'username', 'password'] as $key) {
        if (!isset($db[$key]) || $db[$key] === '') {
            respond(503, ['ok' => false, 'error' => 'database_not_configured']);
        }
    }
    $dsn = sprintf('mysql:host=%s;port=3306;dbname=%s;charset=utf8mb4', $db['host'], $db['name']);
    $pdo = new PDO($dsn, $db['username'], $db['password'], [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
        PDO::ATTR_TIMEOUT => 8,
    ]);

    switch ($input['operation']) {
        case 'health':
            $row = $pdo->query('SELECT DATABASE() AS database_name, VERSION() AS server_version')->fetch();
            respond(200, [
                'ok' => true,
                'operation' => 'health',
                'database_connected' => true,
                'database_name' => $row['database_name'],
                'server_version' => $row['server_version'],
            ]);

        case 'list_tables':
            $tables = $pdo->query('SHOW TABLES')->fetchAll(PDO::FETCH_COLUMN);
            respond(200, [
                'ok' => true,
                'operation' => 'list_tables',
                'count' => count($tables),
                'tables' => $tables,
            ]);

        default:
            respond(400, ['ok' => false, 'error' => 'operation_not_allowed']);
    }
} catch (Throwable $e) {
    // Never return credentials, SQL, host details, or raw exception messages.
    respond(503, ['ok' => false, 'error' => 'database_unavailable']);
}
