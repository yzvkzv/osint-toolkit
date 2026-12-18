<?php
declare(strict_types=1);
require_once dirname(__DIR__) . '/includes/bootstrap.php';
$appName = htmlspecialchars($config['app_name'] ?? 'OSINT Toolkit', ENT_QUOTES, 'UTF-8');
?>
<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= $appName ?> — Free Edition</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="/public/assets/app.css?v=20261218-2" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-dark border-bottom border-secondary-subtle"><div class="container"><a class="navbar-brand fw-bold" href="#">◈ OSINT <span class="text-info">TOOLKIT</span></a><span class="badge text-bg-success">FREE EDITION</span></div></nav>
<main class="container py-5">
<section class="hero p-4 p-md-5 mb-4"><div class="eyebrow mb-2">OPEN SOURCE INTELLIGENCE UTILITIES</div><h1 class="display-5 fw-bold">Investigasi publik,<br><span class="gradient-text">lebih terstruktur.</span></h1><p class="text-secondary col-lg-7 mb-0">Kumpulan alat pemeriksaan data publik untuk kebutuhan edukasi, keamanan, dan riset yang bertanggung jawab.</p></section>
<div class="row g-3" id="tools">
<?php
$tools = [
 ['ip','IP Lookup','Informasi jaringan dan perkiraan lokasi IP.','bi-globe'],
 ['dns','DNS Lookup','Periksa A, AAAA, MX, NS, dan TXT.','bi-diagram-3'],
 ['domain','Domain RDAP','Informasi registrasi domain dari RDAP.','bi-window'],
 ['email','Email Analyzer','Validasi format dan record MX domain.','bi-envelope'],
 ['phone','Phone Analyzer','Normalisasi dasar format nomor telepon.','bi-telephone'],
 ['url','URL Security Check','Periksa reputasi URL melalui URLhaus.','bi-shield-check'],
 ['hash','SHA-256 Generator','Buat hash SHA-256 secara lokal.','bi-hash'],
];
foreach ($tools as [$id,$title,$desc]) {
 echo '<div class="col-sm-6 col-lg-4"><button class="tool-card w-100 text-start" data-module="'.htmlspecialchars($id).'"><span class="tool-mark">⌁</span><h2>'.htmlspecialchars($title).'</h2><p>'.htmlspecialchars($desc).'</p><span class="open-label">BUKA ALAT ↗</span></button></div>';
}
?>
</div>
<section class="panel mt-4 p-4"><div class="d-flex justify-content-between align-items-center mb-3"><h2 class="h5 mb-0" id="formTitle">Pilih alat pemeriksaan</h2><span class="text-secondary small">PUBLIC DATA ONLY</span></div>
<form id="analyzeForm"><label class="form-label" for="query">Nilai yang akan diperiksa</label><div class="input-group input-group-lg"><input class="form-control" id="query" placeholder="Pilih salah satu alat di atas..." required><button class="btn btn-info fw-semibold" id="submitBtn" disabled>ANALISIS</button></div><input type="hidden" id="module" value=""><div class="form-text">Jangan masukkan data pribadi sensitif atau informasi yang tidak berhak kamu akses.</div></form>
<div id="status" class="mt-3"></div><pre id="result" class="result-box mt-3 d-none"></pre>
</section>
<footer class="text-center text-secondary small py-4">OSINT Toolkit Free Edition · Gunakan secara legal dan bertanggung jawab.</footer>
</main>
<script src="/public/assets/app.js?v=20261218-2"></script>
</body></html>
