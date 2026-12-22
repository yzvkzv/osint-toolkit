<?php
declare(strict_types=1);

// Public App Center: intentionally standalone, no database or admin login required.
$apps = [
 ['name'=>'OSINT Toolkit','description'=>'Practical utilities for responsible public-information research.','category'=>'tools','tag'=>'RESEARCH','icon'=>'⌕','url'=>'https://yusupindustries.page.gd/','status'=>'active'],
 ['name'=>'App Center','description'=>'Central hub for the Yusup Industries digital ecosystem.','category'=>'productivity','tag'=>'WORKSPACE','icon'=>'▦','url'=>'https://yusupindustries.page.gd/app-center/','status'=>'active'],
 ['name'=>'Village Data','description'=>'Resident data management with searchable records and controlled access.','category'=>'productivity','tag'=>'DATA','icon'=>'⌂','url'=>'','status'=>'coming_soon'],
 ['name'=>'Music Player','description'=>'A personal music listening experience with playlists and playback controls.','category'=>'media','tag'=>'ENTERTAINMENT','icon'=>'♫','url'=>'','status'=>'coming_soon'],
 ['name'=>'Document Studio','description'=>'Create and organize documents with reusable templates and exports.','category'=>'tools','tag'=>'UTILITY','icon'=>'▤','url'=>'','status'=>'coming_soon'],
 ['name'=>'Web Utilities','description'=>'Lightweight helpers for everyday digital tasks.','category'=>'tools','tag'=>'UTILITIES','icon'=>'⌘','url'=>'','status'=>'coming_soon'],
];
$q=trim($_GET['q']??'');
$cat=$_GET['cat']??'all';
if(!in_array($cat,['all','tools','productivity','media'],true)) $cat='all';
$apps=array_values(array_filter($apps,static function($a)use($q,$cat){
 $categoryMatch=$cat==='all'||$a['category']===$cat;
 $searchMatch=$q===''||stripos($a['name'],$q)!==false||stripos($a['description'],$q)!==false;
 return $categoryMatch&&$searchMatch;
}));
function h($v){return htmlspecialchars((string)$v,ENT_QUOTES,'UTF-8');}
?><!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><meta name="theme-color" content="#080c16"><title>YUSUP INDUSTRIES — App Center</title><link rel="stylesheet" href="assets/style.css"></head><body><main class="shell"><header class="top"><div class="brand"><div class="mark">Y</div><div><strong>YUSUP INDUSTRIES</strong><small>DIGITAL PRODUCT ECOSYSTEM</small></div></div><div class="right"><span class="status">● SYSTEM ONLINE</span><span class="avatar">YS</span></div></header><section class="hero"><div class="eyebrow">YOUR DIGITAL WORKSPACE</div><h1>One place.<br><span>Every possibility.</span></h1><p>Selamat datang di pusat aplikasi YUSUP INDUSTRIES. Temukan tools, workspace, dan produk digital yang dirancang untuk membuat pekerjaan lebih mudah.</p><div class="meta">● Platform aktif　 ✦ Curated digital tools　 ⌘ Built by Yusup Industries</div></section><form class="toolbar" method="get"><nav><?php foreach(['all'=>'All apps','tools'=>'Tools','productivity'=>'Productivity','media'=>'Media'] as $k=>$v):?><a class="<?=($cat===$k?'active':'')?>" href="?cat=<?=$k?>&q=<?=urlencode($q)?>"><?=$v?></a><?php endforeach;?></nav><label class="search">⌕ <input name="q" value="<?=h($q)?>" placeholder="Search applications..."><input type="hidden" name="cat" value="<?=h($cat)?>"><button>↵</button></label></form><div class="section"><h2>Explore applications</h2><small><?=str_pad((string)count($apps),2,'0',STR_PAD_LEFT)?> APPLICATIONS</small></div><section class="grid"><?php foreach($apps as $a):$ok=$a['status']==='active'&&$a['url']!=='';?><a class="card" href="<?=$ok?h($a['url']):'#'?>" <?=$ok?'target="_blank" rel="noopener"':'onclick="return false"'?>><div class="cardtop"><div class="appicon"><?=h($a['icon'])?></div><small><?=h($a['tag'])?></small></div><h3><?=h($a['name'])?></h3><p><?=h($a['description'])?></p><div class="bottom"><span><?=h(ucfirst($a['category']))?></span><b><?=$ok?'Open app ↗':($a['status']==='active'?'You are here':'Coming soon')?></b></div></a><?php endforeach;?></section><footer>© <?=date('Y')?> YUSUP INDUSTRIES · ALL RIGHTS RESERVED <span>DESIGNED FOR DISCOVERY & PRODUCTIVITY</span></footer></main></body></html>
