<?php
declare(strict_types=1);

function json_response(array $data, int $status = 200): never {
    http_response_code($status);
    header('Content-Type: application/json; charset=utf-8');
    header('X-Content-Type-Options: nosniff');
    echo json_encode($data, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
    exit;
}

function http_get_json(string $url, int $timeout = 12): array {
    if (!function_exists('curl_init')) throw new RuntimeException('PHP cURL extension is required.');
    $ch = curl_init($url);
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_FOLLOWLOCATION => false,
        CURLOPT_CONNECTTIMEOUT => 5,
        CURLOPT_TIMEOUT => $timeout,
        CURLOPT_USERAGENT => 'OSINT-Toolkit-Free/1.0',
        CURLOPT_HTTPHEADER => ['Accept: application/json'],
    ]);
    $body = curl_exec($ch);
    $code = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $error = curl_error($ch);
    curl_close($ch);
    if ($body === false) throw new RuntimeException('External request failed: ' . $error);
    $data = json_decode($body, true);
    if ($code >= 400) throw new RuntimeException('External service returned HTTP ' . $code);
    return is_array($data) ? $data : ['raw' => substr((string)$body, 0, 2000)];
}

function save_history(string $module, string $query, array $result): void {
    global $config;
    if (empty($config['history_enabled'])) return;
    $pdo = db();
    if (!$pdo) return;
    $stmt = $pdo->prepare('INSERT INTO search_history (module, query_value, result_json) VALUES (?, ?, ?)');
    $stmt->execute([$module, mb_substr($query, 0, 255), json_encode($result, JSON_UNESCAPED_UNICODE)]);
}
