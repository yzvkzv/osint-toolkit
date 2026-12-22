<?php
declare(strict_types=1);
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');

function respond(int $status, array $body): never {
    http_response_code($status);
    echo json_encode($body, JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Allow: POST');
    respond(405, ['ok' => false, 'error' => 'Metode tidak diizinkan.']);
}
if (!isset($_FILES['file']) || !is_uploaded_file($_FILES['file']['tmp_name'])) {
    respond(400, ['ok' => false, 'error' => 'File CSV tidak ditemukan.']);
}
$file = $_FILES['file'];
if (($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
    respond(400, ['ok' => false, 'error' => 'Upload file gagal.']);
}
if (($file['size'] ?? 0) > 5 * 1024 * 1024) {
    respond(413, ['ok' => false, 'error' => 'Ukuran file maksimum 5 MB.']);
}
if (strtolower(pathinfo((string)$file['name'], PATHINFO_EXTENSION)) !== 'csv') {
    respond(415, ['ok' => false, 'error' => 'Gunakan file CSV.']);
}

$key = trim((string)($_POST['admin_key'] ?? ''));
if ($key === '' || strlen($key) > 4096) {
    respond(401, ['ok' => false, 'error' => 'Supabase secret/service_role key wajib diisi.']);
}
$supabase = require dirname(__DIR__, 2) . '/config/supabase.php';
$baseUrl = rtrim((string)($supabase['url'] ?? ''), '/');
if (!filter_var($baseUrl, FILTER_VALIDATE_URL) || !str_ends_with((string)parse_url($baseUrl, PHP_URL_HOST), '.supabase.co')) {
    respond(500, ['ok' => false, 'error' => 'Konfigurasi URL Supabase tidak valid.']);
}

$handle = fopen($file['tmp_name'], 'rb');
if (!$handle) respond(400, ['ok' => false, 'error' => 'File CSV tidak dapat dibaca.']);
$header = fgetcsv($handle);
if (!is_array($header)) { fclose($handle); respond(400, ['ok' => false, 'error' => 'CSV kosong.']); }
$header[0] = preg_replace('/^\xEF\xBB\xBF/', '', (string)$header[0]);
$header = array_map(static fn($v) => strtolower(trim((string)$v)), $header);
$required = ['nama', 'nik', 'alamat'];
$positions = [];
foreach ($required as $column) {
    $pos = array_search($column, $header, true);
    if ($pos === false) { fclose($handle); respond(422, ['ok' => false, 'error' => 'Header CSV wajib memuat nama, nik, alamat.']); }
    $positions[$column] = $pos;
}
$rows = [];
$line = 1;
while (($record = fgetcsv($handle)) !== false) {
    $line++;
    if ($record === [null] || (count($record) === 1 && trim((string)$record[0]) === '')) continue;
    if (count($record) < count($header)) { fclose($handle); respond(422, ['ok' => false, 'error' => 'Format CSV tidak valid pada baris ' . $line . '.']); }
    $row = [];
    foreach ($required as $column) $row[$column] = trim((string)($record[$positions[$column]] ?? ''));
    if ($row['nama'] === '') continue;
    if (strlen($row['nama']) > 255 || strlen($row['nik']) > 64 || strlen($row['alamat']) > 1000) {
        fclose($handle); respond(422, ['ok' => false, 'error' => 'Data terlalu panjang pada baris ' . $line . '.']);
    }
    $rows[] = $row;
    if (count($rows) > 5000) { fclose($handle); respond(413, ['ok' => false, 'error' => 'Maksimum 5.000 baris per impor.']); }
}
fclose($handle);
if (!$rows) respond(422, ['ok' => false, 'error' => 'Tidak ada baris data valid untuk diimpor.']);

$inserted = 0;
foreach (array_chunk($rows, 100) as $batch) {
    $url = $baseUrl . '/rest/v1/penduduk_desa_konoha';
    $ch = curl_init($url);
    curl_setopt_array($ch, [
        CURLOPT_POST => true,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_CONNECTTIMEOUT => 15,
        CURLOPT_TIMEOUT => 60,
        CURLOPT_HTTPHEADER => [
            'apikey: ' . $key,
            'Authorization: Bearer ' . $key,
            'Content-Type: application/json',
            'Prefer: return=minimal',
        ],
        CURLOPT_POSTFIELDS => json_encode($batch, JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE),
    ]);
    $result = curl_exec($ch);
    $http = (int)curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $curlError = curl_error($ch);
    curl_close($ch);
    if ($result === false || $http < 200 || $http >= 300) {
        error_log('Supabase CSV import failed; HTTP ' . $http . '; ' . substr((string)$curlError, 0, 200));
        respond(502, ['ok' => false, 'error' => 'Supabase menolak batch impor (HTTP ' . $http . '). Periksa secret key, tabel, dan izin database. Batch sebelumnya mungkin sudah masuk; jangan ulangi tanpa memeriksa data.']);
    }
    $inserted += count($batch);
}
respond(200, ['ok' => true, 'inserted' => $inserted]);
