<?php
declare(strict_types=1);
require_once dirname(__DIR__) . '/includes/bootstrap.php';
$appName = htmlspecialchars($config['app_name'] ?? 'OSINT Toolkit', ENT_QUOTES, 'UTF-8');
?>
<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="theme-color" content="#050b14">
<title>YUSUP INDUSTRIES — Intelligence System</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="/public/assets/app.css?v=jarvis-20261218-1" rel="stylesheet">
</head>
<body class="jarvis-ui">
<nav class="navbar navbar-dark topbar">
 <div class="container">
  <a class="navbar-brand brand-lockup" href="#"><span class="brand-symbol">YI</span><span><strong>YUSUP <b>INDUSTRIES</b></strong><small>INTELLIGENCE SYSTEMS</small></span></a>
  <div class="topbar-right"><span class="system-live"><i></i> SYSTEM ONLINE</span><span class="edition-tag">FREE EDITION</span></div>
 </div>
</nav>
<main class="container py-4 py-lg-5">
<section class="hero jarvis-hero p-4 p-md-5 mb-4">
 <div class="hero-grid"></div><div class="hero-topline"><span>YI // OSINT DIVISION</span><span>SECURE INTERFACE · V 1.0</span></div>
 <div class="hero-content">
  <div class="eyebrow mb-3"><span class="pulse-dot"></span> OPEN SOURCE INTELLIGENCE UTILITIES</div>
  <h1 class="display-5 fw-bold">GOOD DAY.<br><span class="gradient-text">HOW CAN I ASSIST?</span></h1>
  <p class="hero-copy col-lg-7 mb-4">Pusat kendali intelijen digital YUSUP INDUSTRIES. Jalankan pemeriksaan data publik melalui satu antarmuka yang terstruktur.</p>
  <div class="hero-stats"><div><small>PLATFORM</small><strong>OSINT TOOLKIT</strong></div><div><small>ACCESS LEVEL</small><strong>PUBLIC DATA</strong></div><div><small>CORE STATUS</small><strong class="text-online">OPERATIONAL</strong></div></div>
 </div>
 <div class="hud-orb" aria-hidden="true"><div class="orb-ring ring-one"></div><div class="orb-ring ring-two"></div><div class="orb-ring ring-three"></div><div class="orb-core">YI<span>AI</span></div><div class="orb-cross"></div></div>
 <div class="hero-corner corner-a"></div><div class="hero-corner corner-b"></div>
</section>
<div class="section-heading"><div><span class="section-kicker">01 / SYSTEM MODULES</span><h2>Intelligence tools</h2></div><span class="module-count">07 MODULES AVAILABLE</span></div>
<div class="row g-3" id="tools">
<?php
$tools = [
 ['ip','IP Lookup','Informasi jaringan dan perkiraan lokasi IP.'],
 ['dns','DNS Lookup','Periksa A, AAAA, MX, NS, dan TXT.'],
 ['domain','Domain RDAP','Informasi registrasi domain dari RDAP.'],
 ['email','Email Analyzer','Validasi format dan record MX domain.'],
 ['phone','Phone Analyzer','Normalisasi dasar format nomor telepon.'],
 ['url','URL Security Check','Periksa reputasi URL melalui URLhaus.'],
 ['hash','SHA-256 Generator','Buat hash SHA-256 secara lokal.'],
];
$icons = ['ip'=>'◎','dns'=>'⌘','domain'=>'▣','email'=>'✉','phone'=>'⌕','url'=>'⬡','hash'=>'#'];
foreach ($tools as [$id,$title,$desc]) {
 echo '<div class="col-sm-6 col-lg-4"><button class="tool-card w-100 text-start" data-module="'.htmlspecialchars($id).'"><span class="tool-card-top"><span class="tool-mark">'.htmlspecialchars($icons[$id]).'</span><span class="module-code">YI / '.strtoupper(htmlspecialchars($id)).'</span></span><h2>'.htmlspecialchars($title).'</h2><p>'.htmlspecialchars($desc).'</p><span class="open-label">INITIALIZE MODULE <b>↗</b></span></button></div>';
}
?>
</div>
<section class="panel command-panel mt-4 p-4 p-md-4">
 <div class="panel-heading"><div><span class="section-kicker">02 / COMMAND CONSOLE</span><h2 class="h5 mb-0" id="formTitle">Pilih modul untuk memulai</h2></div><span class="console-status"><i></i> READY</span></div>
 <form id="analyzeForm"><label class="form-label" for="query">INPUT DATA / TARGET</label><div class="input-group input-group-lg"><input class="form-control" id="query" placeholder="Pilih salah satu modul di atas..." required><button class="btn btn-info fw-semibold" id="submitBtn" disabled>EXECUTE <span>↗</span></button></div><input type="hidden" id="module" value=""><div class="form-text">Gunakan hanya data publik dan informasi yang memang berhak kamu akses.</div></form>
 <div id="status" class="console-message mt-3"></div><pre id="result" class="result-box mt-3 d-none"></pre>
</section>
<section class="panel mt-4 p-3" id="accountPanel"><div class="d-flex flex-wrap justify-content-between align-items-center gap-3"><div><span class="section-kicker">03 / PRIVATE CLOUD HISTORY</span><h2 class="h5 mb-1">Supabase account</h2><div id="authStatus" class="small text-secondary">Memeriksa status akun…</div></div><div class="d-flex gap-2"><button class="btn btn-outline-info btn-sm" id="loginBtn" type="button">Masuk dengan GitHub</button><button class="btn btn-outline-secondary btn-sm d-none" id="logoutBtn" type="button">Keluar</button></div></div><div id="historyPanel" class="mt-3 small text-secondary">Riwayat pribadi akan muncul setelah login.</div></section>\n<div class="system-footnote"><span>YUSUP INDUSTRIES // DIGITAL INTELLIGENCE</span><span>BUILT FOR RESPONSIBLE RESEARCH</span></div>
<footer class="text-center small py-4"><strong>YUSUP INDUSTRIES</strong> <span>· OSINT TOOLKIT FREE EDITION</span><br><small>Gunakan secara legal dan bertanggung jawab.</small></footer>
</main>
<script src="https://cdn.jsdelivr.net/npm/@supabase/supabase-js@2"></script>\n<script src="/public/assets/app.js?v=supabase-20261222-1"></script>
</body></html>
