<?php
declare(strict_types=1);
require_once dirname(__DIR__, 2) . '/includes/bootstrap.php';
require_once dirname(__DIR__, 2) . '/includes/functions.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') json_response(['ok' => false, 'error' => 'Method not allowed'], 405);
$payload = json_decode(file_get_contents('php://input'), true) ?: [];
$module = (string)($payload['module'] ?? '');
$query = trim((string)($payload['query'] ?? ''));
if ($query === '' || mb_strlen($query) > 2048) json_response(['ok' => false, 'error' => 'Masukkan nilai yang valid.'], 422);

try {
    switch ($module) {
        case 'ip':
            if (!filter_var($query, FILTER_VALIDATE_IP)) throw new InvalidArgumentException('Format alamat IP tidak valid.');
            $result = http_get_json('https://ipwho.is/' . rawurlencode($query));
            if (empty($result['success'])) throw new RuntimeException($result['message'] ?? 'IP lookup gagal.');
            $result = array_intersect_key($result, array_flip(['ip','type','continent','country','country_code','region','city','latitude','longitude','connection','timezone']));
            $result['_notice'] = 'Lokasi IP bersifat perkiraan, bukan alamat rumah atau lokasi real-time.';
            break;

        case 'dns':
            $domain = strtolower(rtrim($query, '.'));
            if (!filter_var($domain, FILTER_VALIDATE_DOMAIN, FILTER_FLAG_HOSTNAME)) throw new InvalidArgumentException('Nama domain tidak valid.');
            $result = [];
            foreach (['A'=>DNS_A, 'AAAA'=>DNS_AAAA, 'MX'=>DNS_MX, 'NS'=>DNS_NS, 'TXT'=>DNS_TXT] as $label=>$type) {
                $records = @dns_get_record($domain, $type);
                $result[$label] = $records ?: [];
            }
            break;

        case 'domain':
            $domain = strtolower(rtrim($query, '.'));
            if (!filter_var($domain, FILTER_VALIDATE_DOMAIN, FILTER_FLAG_HOSTNAME)) throw new InvalidArgumentException('Nama domain tidak valid.');
            $result = http_get_json('https://rdap.org/domain/' . rawurlencode($domain));
            break;

        case 'email':
            if (!filter_var($query, FILTER_VALIDATE_EMAIL)) throw new InvalidArgumentException('Format email tidak valid.');
            $domain = substr(strrchr($query, '@') ?: '', 1);
            $result = ['email' => $query, 'syntax_valid' => true, 'domain' => $domain, 'mx_records' => []];
            foreach (@dns_get_record($domain, DNS_MX) ?: [] as $mx) $result['mx_records'][] = ['host' => $mx['target'] ?? '', 'priority' => $mx['pri'] ?? null];
            $result['domain_has_mx'] = count($result['mx_records']) > 0;
            $result['_notice'] = 'Pemeriksaan ini tidak mengungkap pemilik atau identitas pribadi alamat email.';
            break;

        case 'phone':
            $clean = preg_replace('/[\s().-]+/', '', $query);
            if (!preg_match('/^\+?[0-9]{7,15}$/', $clean)) throw new InvalidArgumentException('Nomor harus berisi 7–15 digit, boleh diawali +.');
            $result = ['input' => $query, 'normalized' => str_starts_with($clean, '+') ? $clean : $clean, 'digits' => preg_replace('/\D/', '', $clean), 'note' => 'Normalisasi dasar saja. Tambahkan Google libphonenumber untuk validasi negara/operator yang lebih akurat.'];
            break;

        case 'hash':
            $result = ['algorithm' => 'SHA-256', 'hash' => hash('sha256', $query), 'processed_locally' => true];
            break;

        case 'url':
            $parts = parse_url($query);
            if (!$parts || !in_array(strtolower($parts['scheme'] ?? ''), ['http','https'], true) || empty($parts['host']) || !filter_var($parts['host'], FILTER_VALIDATE_DOMAIN, FILTER_FLAG_HOSTNAME)) {
                throw new InvalidArgumentException('Masukkan URL HTTP/HTTPS yang valid.');
            }
            $ch = curl_init('https://urlhaus-api.abuse.ch/v1/url/');
            curl_setopt_array($ch, [
                CURLOPT_POST => true, CURLOPT_POSTFIELDS => http_build_query(['url' => $query]),
                CURLOPT_RETURNTRANSFER => true, CURLOPT_CONNECTTIMEOUT => 5, CURLOPT_TIMEOUT => 12,
                CURLOPT_FOLLOWLOCATION => false, CURLOPT_USERAGENT => 'OSINT-Toolkit-Free/1.0',
            ]);
            $body = curl_exec($ch); $code = (int)curl_getinfo($ch, CURLINFO_HTTP_CODE); $err = curl_error($ch); curl_close($ch);
            if ($body === false || $code >= 400) throw new RuntimeException('URLhaus tidak dapat dihubungi: ' . $err);
            $result = json_decode($body, true) ?: ['raw' => substr((string)$body, 0, 1000)];
            break;

        default:
            throw new InvalidArgumentException('Modul tidak dikenal.');
    }
    save_history($module, $query, $result);
    json_response(['ok' => true, 'module' => $module, 'result' => $result]);
} catch (InvalidArgumentException $e) {
    json_response(['ok' => false, 'error' => $e->getMessage()], 422);
} catch (Throwable $e) {
    json_response(['ok' => false, 'error' => $e->getMessage()], 502);
}
