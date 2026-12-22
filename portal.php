<?php
declare(strict_types=1);
$founderPhoto = '/public/assets/founder-yusup.jpg?v=20261222-3';
?>
<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="theme-color" content="#f7fbff">
<meta name="description" content="YUSUP INDUSTRIES — Founded by Yusup Supyana. Building Ideas. Creating Digital Solutions.">
<title>YUSUP INDUSTRIES — Founded by Yusup Supyana</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="/assets/portal.css?v=20261222-2" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-light sticky-top">
 <div class="container"><a class="navbar-brand" href="#"><span class="brand-mark">YI</span><span>YUSUP <b>INDUSTRIES</b><small>INNOVATION & DIGITAL SOLUTIONS</small></span></a>
 <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav" aria-label="Toggle navigation"><span class="navbar-toggler-icon"></span></button>
 <div class="collapse navbar-collapse" id="mainNav"><ul class="navbar-nav ms-auto align-items-lg-center gap-lg-3"><li><a href="#about">About</a></li><li><a href="#portfolio">Portfolio</a></li><li><a href="#ecosystem">Ecosystem</a></li><li><a href="#connect">Contact</a></li><li><a class="nav-cta" href="/public/">Explore OSINT</a></li></ul></div>
 </div>
</nav>
<main>
<section class="hero-section"><div class="container"><div class="row align-items-center g-5">
 <div class="col-lg-7"><div class="eyebrow"><span></span> FOUNDER · TECHNOLOGY · DIGITAL CREATOR</div>
 <h1>Building Ideas.<br><em>Creating Digital</em><br>Solutions.</h1>
 <p class="hero-copy">Membangun dan mengembangkan solusi digital melalui teknologi, kreativitas, analisis data, dan inovasi.</p>
 <div class="founder-line"><strong>Yusup Supyana</strong><span>Founder of YUSUP INDUSTRIES</span></div>
 <div class="hero-actions"><a class="btn btn-primary" href="#portfolio">Explore Portfolio <span>↗</span></a><a class="btn btn-outline-primary" href="#about">Discover More</a></div>
 <div class="hero-meta"><span>01 <small>TECHNOLOGY</small></span><span>02 <small>CREATIVITY</small></span><span>03 <small>INNOVATION</small></span></div>
 </div>
 <div class="col-lg-5"><div class="founder-visual"><div class="photo-frame"><img src="<?php echo htmlspecialchars($founderPhoto, ENT_QUOTES, 'UTF-8'); ?>" alt="Yusup Supyana, Founder YUSUP INDUSTRIES" onerror="this.style.display='none';this.nextElementSibling.style.display='grid'"><div class="photo-fallback">YS</div></div><div class="photo-caption"><span>THE FOUNDER</span><strong>Yusup Supyana</strong><small>YUSUP INDUSTRIES</small></div><div class="visual-accent"></div></div></div>
</div></div></section>
<section class="trust-strip"><div class="container"><span>INDEPENDENT DIGITAL INITIATIVE</span><b>Technology</b><b>Digital Products</b><b>Creative Works</b><b>Research</b></div></section>
<section class="content-section" id="about"><div class="container"><div class="section-label">01 / ABOUT THE FOUNDER</div><div class="row g-4"><div class="col-lg-5"><h2>Curiosity into<br><em>real solutions.</em></h2></div><div class="col-lg-7"><p class="section-copy">YUSUP INDUSTRIES adalah identitas dan ekosistem proyek digital yang dibangun oleh Yusup Supyana. Fokusnya mencakup pengembangan web, perangkat lunak, analisis informasi publik, serta karya kreatif digital dan musik.</p><p class="muted">Berangkat dari perpaduan kemampuan teknologi dan kreativitas, setiap proyek dikembangkan dengan pendekatan praktis, bertahap, dan berorientasi pada manfaat. Area keahlian dan eksplorasi meliputi pengembangan web berbasis PHP dan MySQL, antarmuka Bootstrap, pengelolaan data, serta produksi konten digital.</p>
<div class="founder-facts"><div><strong>Technology</strong><span>Web development & system building</span></div><div><strong>Creative work</strong><span>Music production & digital content</span></div><div><strong>Independent projects</strong><span>Build, test, improve, deliver</span></div></div></div></div></div></section>
<section class="content-section portfolio-section" id="portfolio"><div class="container"><div class="section-label">02 / SELECTED WORKS</div><div class="section-head"><h2>Digital <em>portfolio.</em></h2><p>Kapabilitas, proyek yang sudah dibangun, dan karya kreatif.</p></div><div class="row g-3">
 <div class="col-md-6 col-lg-4"><article class="work-card"><span class="work-no">01 / INTELLIGENCE</span><div class="work-icon">◎</div><h3>OSINT Toolkit</h3><p>Toolkit untuk pemeriksaan informasi publik seperti IP, DNS, domain, email, URL, dan hash.</p><a href="/public/">Open product ↗</a></article></div>
 <div class="col-md-6 col-lg-4"><article class="work-card"><span class="work-no">02 / DEVELOPMENT</span><div class="work-icon">⌘</div><h3>Web & Software</h3><p>Eksplorasi aplikasi web, sistem informasi, dashboard, dan solusi berbasis PHP serta MySQL.</p><div class="project-details"><b>Fokus pekerjaan</b><span>Website profil dan layanan</span><span>Dashboard & sistem administrasi</span><span>Database dan fitur CRUD</span></div><span class="coming">SELECTED DEVELOPMENT AREAS</span></article></div>
 <div class="col-md-6 col-lg-4"><article class="work-card"><span class="work-no">03 / CREATIVE</span><div class="work-icon">♫</div><h3>Music & Digital Creative</h3><p>Karya musik dan eksperimen kreatif digital yang dipublikasikan melalui platform musik.</p><div class="project-details"><b>Aktivitas kreatif</b><span>Eksplorasi musik dan identitas audio</span><span>Konten visual dan materi digital</span></div><a href="https://www.soundon.global/" target="_blank" rel="noopener">SoundOn platform ↗</a></article></div>
 </div></div></section>
<section class="content-section ecosystem-section" id="ecosystem"><div class="container"><div class="section-label">03 / THE ECOSYSTEM</div><h2>One identity.<br><em>Multiple directions.</em></h2><div class="row g-3 mt-2">
 <?php $units=[['01','OSINT Center','Public information & digital intelligence','/public/'],['02','Public Data Analytics','CSV analyzer, statistics, filters & data cleaning','/ecosystem.php?division=analytics'],['03','Technology Lab','JSON, Base64, URL tools, UUID & Regex','/ecosystem.php?division=technology'],['04','AI Center','Text summarizer, prompt builder & text analyzer','/ecosystem.php?division=ai'],['05','Digital Services','QR, password, barcode & text utilities','/ecosystem.php?division=services'],['06','Research & Knowledge','Research notes, references & report workspace','/ecosystem.php?division=research']]; foreach($units as $u): ?>
 <div class="col-md-6 col-lg-4"><a class="unit-card unit-link" href="<?php echo htmlspecialchars($u[3]); ?>"><span><?php echo $u[0]; ?> / DIVISION</span><h3><?php echo htmlspecialchars($u[1]); ?></h3><p><?php echo htmlspecialchars($u[2]); ?></p><small><?php echo $u[0] === "01" ? "OPEN OSINT TOOLKIT ↗" : "OPEN WORKSPACE ↗"; ?></small></a></div>
 <?php endforeach; ?>
 </div>
<div class="ecosystem-note"><strong>Catatan pengembangan</strong><p>Setiap divisi memiliki workspace dan kumpulan alat yang dapat dicoba. Sebagian alat berjalan lokal di browser; integrasi backend dan layanan AI generatif akan dikembangkan bertahap.</p></div>
</div></div></section>
<section class="content-section roadmap-section" id="roadmap"><div class="container"><div class="section-label">04 / DEVELOPMENT ROADMAP</div><h2>Built in <em>stages.</em></h2><p class="section-copy roadmap-intro">Ekosistem dikembangkan bertahap agar setiap produk dapat diuji, digunakan, dan ditingkatkan.</p><div class="roadmap-grid"><article><span>NOW</span><h3>Core platform</h3><p>Portal perusahaan dan OSINT Toolkit sebagai fondasi awal.</p></article><article><span>NEXT</span><h3>Data & technology</h3><p>Pengembangan alat bantu data publik, utilitas web, dan dokumentasi teknis.</p></article><article><span>FUTURE</span><h3>AI & digital services</h3><p>Eksperimen AI, layanan digital, serta pusat pengetahuan dan riset.</p></article></div></div></section>
<section class="connect-section" id="connect"><div class="container"><div class="row align-items-center g-4"><div class="col-lg-7"><div class="section-label">04 / CONNECT</div><h2>Let's build<br><em>what's next.</em></h2><p>Terbuka untuk kolaborasi, pengembangan proyek, dan peluang kreatif.</p></div><div class="col-lg-5"><div class="contact-card"><span>PROFESSIONAL PROFILE</span><p class="contact-intro">Temukan profil dan karya, atau hubungi untuk membicarakan proyek dan kolaborasi.</p><a href="https://www.freelancer.com/u/yzvkzvtzv" target="_blank" rel="noopener">Freelancer profile ↗</a><a href="https://www.soundon.global/" target="_blank" rel="noopener">SoundOn ↗</a><a href="/public/">OSINT Toolkit ↗</a></div></div></div></div></section>
</main>
<footer><div class="container d-flex flex-wrap justify-content-between gap-2"><strong>YUSUP INDUSTRIES</strong><span>Founded by Yusup Supyana · © <?php echo date('Y'); ?></span></div></footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body></html>
