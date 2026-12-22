<?php
declare(strict_types=1);
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');

function respond(int $status, array $body): never {
    http_response_code($status);
    echo json_encode($body, JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE);
    exit;
}
function logImport(string $message): void {
    error_log('[penduduk-import] ' . $message);
}
try {
    if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
        header('Allow: POST');
        respond(405, ['ok' => false, 'error' => 'Metode tidak diizinkan.']);
    }
    if (!isset($_FILES['file'])) {
        logImport('Request reached endpoint but file field is missing.');
        respond(400, ['ok' => false, 'error' => 'File CSV tidak diterima server. Periksa batas upload hosting (upload_max_filesize dan post_max_size).']);
    }
    $file = $_FILES['file'];
    $uploadError = (int)($file['error'] ?? UPLOAD_ERR_NO_FILE);
    if ($uploadError !== UPLOAD_ERR_OK || !is_uploaded_file((string)($file['tmp_name'] ?? ''))) {
        $messages = [
            UPLOAD_ERR_INI_SIZE => 'File melebihi batas upload PHP pada hosting.',
            UPLOAD_ERR_FORM_SIZE => 'File melebihi batas ukuran formulir.',
            UPLOAD_ERR_PARTIAL => 'Upload terputus sebelum selesai.',
            UPLOAD_ERR_NO_FILE => 'Pilih file CSV terlebih dahulu.',
            UPLOAD_ERR_NO_TMP_DIR => 'Folder sementara upload tidak tersedia di hosting.',
            UPLOAD_ERR_CANT_WRITE => 'Hosting gagal menyimpan file upload.',
            UPLOAD_ERR_EXTENSION => 'Upload dihentikan oleh ekstensi PHP.',
        ];
        logImport('Upload error code=' . $uploadError);
        respond(400, ['ok' => false, 'error' => $messages[$uploadError] ?? 'Upload file gagal (kode ' . $uploadError . ').']);
    }
    if (($file['size'] ?? 0) > 5 * 1024 * 1024) respond(413, ['ok' => false, 'error' => 'Ukuran file maksimum 5 MB.']);
    if (strtolower(pathinfo((string)$file['name'], PATHINFO_EXTENSION)) !== 'csv') respond(415, ['ok' => false, 'error' => 'Gunakan file CSV.']);

    $key = trim((string)($_POST['admin_key'] ?? ''));
    if ($key === '' || strlen($key) > 4096) respond(401, ['ok' => false, 'error' => 'Supabase secret/service_role key wajib diisi.']);
    $configPath = dirname(__DIR__, 2) . '/config/supabase.php';
    if (!is_file($configPath) || !is_readable($configPath)) {
        logImport('Supabase config file missing/unreadable.');
        respond(500, ['ok' => false, 'error' => 'File konfigurasi Supabase tidak ditemukan di server.']);
    }
    $supabase = require $configPath;
    $baseUrl = rtrim((string)($supabase['url'] ?? ''), '/');
    if (!filter_var($baseUrl, FILTER_VALIDATE_URL) || !str_ends_with((string)parse_url($baseUrl, PHP_URL_HOST), '.supabase.co')) {
        logImport('Supabase URL config invalid.');
        respond(500, ['ok' => false, 'error' => 'Konfigurasi URL Supabase tidak valid.']);
    }

    $handle = fopen((string)$file['tmp_name'], 'rb');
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
    foreach (array_chunk($rows, 100) as $batchNumber => $batch) {
        $payload = json_encode($batch, JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE);
        if ($payload === false) respond(422, ['ok' => false, 'error' => 'Data CSV gagal dikonversi ke JSON.']);
        $url = $baseUrl . '/rest/v1/penduduk_desa_konoha';
        $http = 0; $responseBody = ''; $transportError = '';
        $headers = ['apikey: ' . $key, 'Authorization: Bearer ' . $key, 'Content-Type: application/json', 'Prefer: return=minimal'];

        if (function_exists('curl_init')) {
            $ch = curl_init($url);
            curl_setopt_array($ch, [
                CURLOPT_POST => true, CURLOPT_RETURNTRANSFER => true,
                CURLOPT_CONNECTTIMEOUT => 15, CURLOPT_TIMEOUT => 60,
                CURLOPT_HTTPHEADER => $headers, CURLOPT_POSTFIELDS => $payload,
            ]);
            $result = curl_exec($ch);
            $http = (int)curl_getinfo($ch, CURLINFO_HTTP_CODE);
            $transportError = $result === false ? curl_error($ch) : '';
            $responseBody = is_string($result) ? $result : '';
            curl_close($ch);
        } else {
            $context = stream_context_create(['http' => [
                'method' => 'POST', 'header' => implode("\r\n", $headers),
                'content' => $payload, 'timeout' => 60, 'ignore_errors' => true,
            ]]);
            $result = @file_get_contents($url, false, $context);
            $responseBody = is_string($result) ? $result : '';
            foreach (($http_response_header ?? []) as $lineHeader) {
                if (preg_match('/^HTTP\/\S+\s+(\d{3})/', $lineHeader, $m)) $http = (int)$m[1];
            }
            if ($result === false) $transportError = 'PHP HTTP stream request failed; check allow_url_fopen and outbound HTTPS.';
        }
        if ($http < 200 || $http >= 300) {
            $safeBody = trim(preg_replace('/\s+/', ' ', strip_tags($responseBody)));
            logImport('Supabase batch ' . ($batchNumber + 1) . ' failed; HTTP=' . $http . '; transport=' . substr($transportError, 0, 180) . '; body=' . substr($safeBody, 0, 500));
            $detail = $http ? 'Supabase HTTP ' . $http . ': ' . substr($safeBody, 0, 220) : substr($transportError, 0, 220);
            respond(502, ['ok' => false, 'error' => 'Impor gagal pada batch ' . ($batchNumber + 1) . '. ' . ($detail ?: 'Koneksi ke Supabase gagal.') . ' Baris pada batch sebelumnya mungkin sudah masuk; periksa data sebelum mengulang.']);
        }
        $inserted += count($batch);
    }
    logImport('Import succeeded; inserted=' . $inserted);
    respond(200, ['ok' => true, 'inserted' => $inserted]);
} catch (Throwable $e) {
    logImport('Unhandled ' . get_class($e) . ': ' . $e->getMessage());
    respond(500, ['ok' => false, 'error' => 'Kesalahan internal endpoint impor. Periksa error log PHP hosting dengan penanda penduduk-import.']);
}
