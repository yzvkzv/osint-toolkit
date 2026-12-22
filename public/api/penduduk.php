<?php
declare(strict_types=1);
require_once dirname(__DIR__, 2) . '/includes/bootstrap.php';
require_once dirname(__DIR__, 2) . '/includes/functions.php';

header('Cache-Control: no-store');
header('X-Content-Type-Options: nosniff');

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    json_response(['ok' => false, 'error' => 'Method not allowed'], 405);
}
$pdo = db();
if (!$pdo) {
    json_response(['ok' => false, 'error' => 'Database belum terhubung. Periksa konfigurasi database hosting.'], 503);
}
$q = trim((string)($_GET['q'] ?? ''));
$page = max(1, (int)($_GET['page'] ?? 1));
$limit = 25;
$offset = ($page - 1) * $limit;
if (mb_strlen($q) > 120) {
    json_response(['ok' => false, 'error' => 'Kata pencarian terlalu panjang.'], 422);
}
try {
    if ($q !== '') {
        $like = '%' . $q . '%';
        $count = $pdo->prepare('SELECT COUNT(*) FROM penduduk_desa_konoha WHERE nama LIKE ? OR nik LIKE ? OR alamat LIKE ?');
        $count->execute([$like, $like, $like]);
        $total = (int)$count->fetchColumn();
        $stmt = $pdo->prepare('SELECT nama, nik, alamat FROM penduduk_desa_konoha WHERE nama LIKE ? OR nik LIKE ? OR alamat LIKE ? ORDER BY nama ASC, id ASC LIMIT ? OFFSET ?');
        $stmt->bindValue(1, $like, PDO::PARAM_STR);
        $stmt->bindValue(2, $like, PDO::PARAM_STR);
        $stmt->bindValue(3, $like, PDO::PARAM_STR);
        $stmt->bindValue(4, $limit, PDO::PARAM_INT);
        $stmt->bindValue(5, $offset, PDO::PARAM_INT);
        $stmt->execute();
    } else {
        $total = (int)$pdo->query('SELECT COUNT(*) FROM penduduk_desa_konoha')->fetchColumn();
        $stmt = $pdo->prepare('SELECT nama, nik, alamat FROM penduduk_desa_konoha ORDER BY nama ASC, id ASC LIMIT ? OFFSET ?');
        $stmt->bindValue(1, $limit, PDO::PARAM_INT);
        $stmt->bindValue(2, $offset, PDO::PARAM_INT);
        $stmt->execute();
    }

    // Public directory: never return complete identity numbers or precise addresses.
    $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
    $publicRows = array_map(static function (array $row): array {
        $digits = preg_replace('/\\D+/', '', (string)($row['nik'] ?? ''));
        $maskedNik = $digits !== ''
            ? str_repeat('*', max(0, strlen($digits) - 4)) . substr($digits, -4)
            : 'Tidak tersedia';

        return [
            'nama' => (string)($row['nama'] ?? ''),
            'nik' => $maskedNik,
            'alamat' => 'Disamarkan untuk privasi',
        ];
    }, $rows);

    json_response([
        'ok' => true,
        'title' => 'Penduduk Desa Konoha',
        'total' => $total,
        'page' => $page,
        'per_page' => $limit,
        'pages' => (int)ceil($total / $limit),
        'data' => $publicRows,
        'privacy' => 'NIK ditampilkan tersamarkan dan alamat rinci tidak dipublikasikan.',
    ]);
} catch (Throwable $e) {
    json_response(['ok' => false, 'error' => 'Tabel Penduduk Desa Konoha belum tersedia atau database bermasalah. Import SQL dan CSV terlebih dahulu.'], 503);
}
