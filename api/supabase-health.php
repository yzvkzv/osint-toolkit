<?php
declare(strict_types=1);

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');
header('X-Content-Type-Options: nosniff');

$configPath = dirname(__DIR__) . '/config/supabase.php';
if (!is_file($configPath)) {
    http_response_code(503);
    echo json_encode(['ok' => false, 'error' => 'supabase_not_configured']);
    exit;
}
$config = require $configPath;
$url = rtrim((string)($config['url'] ?? ''), '/');
$key = (string)($config['publishable_key'] ?? '');
if ($url === '' || $key === '' || !function_exists('curl_init')) {
    http_response_code(503);
    echo json_encode(['ok' => false, 'error' => 'supabase_configuration_invalid']);
    exit;
}

$ch = curl_init($url . '/rest/v1/');
curl_setopt_array($ch, [
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_TIMEOUT => 12,
    CURLOPT_CONNECTTIMEOUT => 6,
    CURLOPT_HTTPHEADER => [
        'apikey: ' . $key,
        'Authorization: Bearer ' . $key,
        'Accept: application/openapi+json',
    ],
]);
$body = curl_exec($ch);
$status = (int)curl_getinfo($ch, CURLINFO_HTTP_CODE);
$failed = $body === false;
curl_close($ch);

if ($failed || $status < 200 || $status >= 300) {
    http_response_code(502);
    echo json_encode([
        'ok' => false,
        'service' => 'supabase',
        'reachable' => false,
        'http_status' => $status,
    ]);
    exit;
}

echo json_encode([
    'ok' => true,
    'service' => 'supabase',
    'reachable' => true,
    'project_url' => $url,
    'url' => $url,
    'publishable_key' => $key,
    'note' => 'Supabase REST API is reachable. This check does not verify table permissions or user authentication.',
]);
