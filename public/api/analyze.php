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
            // Indonesian local numbers (08...) are normalized to E.164 (+62...).
            $phone = preg_replace('/[\\s().-]+/', '', $query);
            if (!is_string($phone) || $phone === '' || !preg_match('/^\\+?[0-9]+$/', $phone)) {
                throw new InvalidArgumentException('Masukkan nomor telepon berupa angka. Pemisah spasi, titik, kurung, dan tanda hubung boleh digunakan.');
            }

            $country = 'Tidak diketahui';
            $countryCode = null;
            $national = '';
            $normalized = '';

            if (str_starts_with($phone, '+')) {
                $digits = substr($phone, 1);
                if (strlen($digits) < 7 || strlen($digits) > 15) {
                    throw new InvalidArgumentException('Nomor internasional harus berisi 7–15 digit setelah tanda +.');
                }
                if (str_starts_with($digits, '62')) {
                    $country = 'Indonesia';
                    $countryCode = '+62';
                    $national = substr($digits, 2);
                    $normalized = '+' . $digits;
                } else {
                    $normalized = '+' . $digits;
                }
            } elseif (str_starts_with($phone, '62')) {
                if (strlen($phone) < 9 || strlen($phone) > 15) {
                    throw new InvalidArgumentException('Panjang nomor dengan kode negara tidak valid.');
                }
                $country = 'Indonesia';
                $countryCode = '+62';
                $national = substr($phone, 2);
                $normalized = '+' . $phone;
            } else {
                if (!str_starts_with($phone, '0')) {
                    throw new InvalidArgumentException('Untuk nomor Indonesia, gunakan awalan 08 atau kode negara +62.');
                }
                if (strlen($phone) < 10 || strlen($phone) > 13 || !str_starts_with($phone, '08')) {
                    throw new InvalidArgumentException('Format nomor seluler Indonesia tidak valid. Periksa kembali nomor yang dimasukkan.');
                }
                $country = 'Indonesia';
                $countryCode = '+62';
                $national = substr($phone, 1);
                $normalized = '+62' . $national;
            }

            if ($countryCode === '+62') {
                if (!preg_match('/^8[0-9]{8,11}$/', $national)) {
                    throw new InvalidArgumentException('Panjang atau format nomor seluler Indonesia tidak sesuai.');
                }
                $valid = true;
            } else {
                $valid = strlen(substr($normalized, 1)) >= 7 && strlen(substr($normalized, 1)) <= 15;
            }

            $result = [
                'input' => $query,
                'normalized' => $normalized,
                'country' => $country,
                'country_code' => $countryCode,
                'national_number' => $national !== '' ? '0' . $national : null,
                'valid_format' => $valid,
                'number_type' => $countryCode === '+62' ? 'Nomor seluler Indonesia (format)' : 'Nomor internasional (format umum)',
                'note' => 'Validasi format saja. Operator aktif, pemilik nomor, dan status nomor tidak dapat dipastikan dari prefix atau format.',
            ];
            break;

        case 'hash':
            $result = ['algorithm' => 'SHA-256', 'hash' => hash('sha256', $query), 'processed_locally' => true];
            break;

        case 'url':
            $parts = parse_url($query);
            if (!$parts || !in_array(strtolower($parts['scheme'] ?? ''), ['http','https'], true) || empty($parts['host']) || !filter_var($parts['host'], FILTER_VALIDATE_DOMAIN, FILTER_FLAG_HOSTNAME)) {
                throw new InvalidArgumentException('Masukkan URL HTTP/HTTPS yang valid.');
            }
            $authKey = trim((string)($config['urlhaus_auth_key'] ?? ''));
            if ($authKey === '') {
                throw new RuntimeException('URL Check belum dikonfigurasi. Tambahkan URLhaus Auth-Key pada config/config.php di hosting.');
            }
            $ch = curl_init('https://urlhaus-api.abuse.ch/v1/url/');
            curl_setopt_array($ch, [
                CURLOPT_POST => true, CURLOPT_POSTFIELDS => http_build_query(['url' => $query]),
                CURLOPT_HTTPHEADER => ['Auth-Key: ' . $authKey],
                CURLOPT_RETURNTRANSFER => true, CURLOPT_CONNECTTIMEOUT => 5, CURLOPT_TIMEOUT => 12,
                CURLOPT_FOLLOWLOCATION => false, CURLOPT_USERAGENT => 'Yusup-Industries-OSINT-Toolkit/1.1',
            ]);
            $body = curl_exec($ch); $code = (int)curl_getinfo($ch, CURLINFO_HTTP_CODE); $err = curl_error($ch); curl_close($ch);
            if ($body === false) throw new RuntimeException('Koneksi ke URLhaus gagal: ' . $err);
            $decoded = json_decode($body, true);
            if (!is_array($decoded)) throw new RuntimeException('URLhaus mengirim respons yang tidak dapat dibaca.');
            if ($code >= 400 || !in_array(($decoded['query_status'] ?? ''), ['ok', 'no_results'], true)) {
                $apiError = (string)($decoded['query_status'] ?? ('HTTP ' . $code));
                throw new RuntimeException('URLhaus menolak permintaan: ' . $apiError . '. Periksa Auth-Key pada config hosting.');
            }
            $result = $decoded;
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
