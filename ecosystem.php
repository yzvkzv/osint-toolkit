<?php
declare(strict_types=1);
$divisions=[
'analytics'=>['Public Data Analytics','Analisis CSV, statistik kolom, filter dan pembersihan data.',['CSV Analyzer','Column Statistics','Filter Rows','Data Cleaning']],
'technology'=>['Technology Lab','Utilitas teknis yang berjalan langsung di browser.',['JSON Formatter','Base64 Encoder / Decoder','URL Encoder / Decoder','UUID Generator','Regex Tester']],
'ai'=>['AI Center','Perangkat bantu teks dan prompt yang berjalan lokal. Koneksi model AI eksternal belum diaktifkan.',['Text Summarizer','Text Analyzer','Prompt Builder']],
'services'=>['Digital Services','Alat praktis untuk kebutuhan digital sehari-hari.',['QR Code Generator','Password Generator','Text Utilities']],
'research'=>['Research & Knowledge Center','Workspace catatan riset, referensi, dan ekspor laporan.',['Research Notes','Reference Manager','Export Report']]
];
$key=(string)($_GET['division']??'technology');
if(!isset($divisions[$key]))$key='technology';
[$name,$desc,$tools]=$divisions[$key];
function h($s){return htmlspecialchars((string)$s,ENT_QUOTES,'UTF-8');}
?>
<!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title><?=h($name)?> · YUSUP INDUSTRIES</title><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"><style>:root{--ink:#10243a;--blue:#1768d5;--cyan:#1bbbd0;--muted:#687b90;--line:#dce7f1;--soft:#f5f9fd}*{box-sizing:border-box}body{background:linear-gradient(180deg,#f7fbff 0,#fff 340px);color:var(--ink);font-family:Inter,system-ui,-apple-system,"Segoe UI",sans-serif;min-height:100vh}.navbar{border-bottom:1px solid #e8eef5;background:#ffffffed;backdrop-filter:blur(14px)}.brand{font-weight:850;letter-spacing:.1em;color:var(--ink);text-decoration:none}.brand b{color:var(--blue)}.wrap{max-width:1100px}.hero,.tool,.side{background:#fff;border:1px solid #dce7f1;border-radius:14px;box-shadow:0 12px 34px #173e6409}.hero{padding:28px;margin:28px 0;background:linear-gradient(120deg,#f4faff,#fff 70%)}.kicker{font-size:.65rem;letter-spacing:.16em;color:#168eaa;font-weight:850}.hero h1{font-size:clamp(1.8rem,5vw,2.8rem);font-weight:850;letter-spacing:-.04em;color:var(--ink)}.hero p,.muted{color:#718296}.layout{display:grid;grid-template-columns:245px 1fr;gap:18px}.side{padding:15px;height:max-content}.side a{display:block;text-decoration:none;color:#53677d;padding:10px;border-radius:8px;font-size:.88rem}.side a.active,.side a:hover{background:#edf6ff;color:var(--blue)}.tool{padding:22px}.form-control,.form-select{background:#fff!important;border-color:#cddbe8!important;color:var(--ink)!important}.form-control:focus,.form-select:focus{border-color:#70b8df!important;box-shadow:0 0 0 .2rem #1768d51a!important}.form-control::placeholder{color:#9aabba}.form-label,.form-check-label{color:#314d68;font-weight:600}.btn-main{background:var(--blue);font-weight:800;border:0;color:#fff}.btn-main:hover{background:#0e56b9;color:#fff}.output{white-space:pre-wrap;overflow-wrap:anywhere;background:#f5f9fd;border:1px solid #dce7f1;border-radius:9px;padding:15px;min-height:55px;color:#203d58}.smallcap{font-size:.65rem;letter-spacing:.12em;color:#43849c;font-weight:850}.table{color:#304c66}.table td,.table th{border-color:#dce7f1}.toolbtn{border:1px solid #cbdceb;background:#fff;color:#49647c;border-radius:8px;padding:9px 12px;font-weight:650}.toolbtn:hover{background:#f2f8fd;border-color:#9fc4df;color:var(--blue)}.toolbtn.active{background:#eaf4ff;border-color:#9bc5e8;color:#145db5}.btn-outline-secondary{border-color:#cbd8e4;color:#526a80}.btn-outline-secondary:hover{background:#f1f6fa;color:#233f58}.form-check-input:checked{background-color:var(--blue);border-color:var(--blue)}footer{color:#8293a5!important}@media(max-width:760px){.layout{grid-template-columns:1fr}.side{display:flex;gap:5px;overflow:auto}.side a{white-space:nowrap}.hero{padding:20px}.tool{padding:17px}}</style></head><body>
<nav class="navbar navbar-light"><div class="container wrap py-3"><a class="brand" href="/">YUSUP <b>INDUSTRIES</b></a><a class="btn btn-sm btn-outline-primary" href="/">← Portal utama</a></div></nav>
<main class="container wrap"><section class="hero"><div class="kicker">YUSUP INDUSTRIES / APPLICATION WORKSPACE</div><h1 class="mt-2"><?=h($name)?></h1><p class="mb-0"><?=h($desc)?></p></section>
<div class="layout"><aside class="side"><div class="smallcap px-2 pb-2">ECOSYSTEM</div><a href="/public/">01 · OSINT Center ↗</a><?php foreach($divisions as $id=>$d):?><a class="<?= $id===$key?'active':''?>" href="/ecosystem.php?division=<?=h($id)?>"><?=h($d[0])?></a><?php endforeach;?></aside>
<section class="tool"><div class="d-flex flex-wrap gap-2 mb-4"><?php foreach($tools as $i=>$t):?><button class="toolbtn <?=$i===0?'active':''?>" data-tool="<?=h($t)?>"><?=h($t)?></button><?php endforeach;?></div>
<h2 class="h4" id="toolTitle"><?=h($tools[0])?></h2><p class="muted" id="toolDesc">Pilih modul, masukkan data, lalu jalankan proses.</p><div id="fields"></div><div class="d-flex gap-2 flex-wrap mt-3"><button id="run" class="btn btn-main">Jalankan tool</button><button id="clear" class="btn btn-outline-secondary">Bersihkan</button></div><div class="smallcap mt-4 mb-2">OUTPUT / RESULT</div><div id="output" class="output">Hasil akan tampil di sini.</div></section></div>
<footer class="text-center muted py-4 small">YUSUP INDUSTRIES · <?=h($name)?> · Proses lokal di browser kecuali QR generation.</footer></main>
<script>
const division=<?=json_encode($key)?>;let current=<?=json_encode($tools[0])?>;const fields=document.getElementById('fields'),out=document.getElementById('output'),title=document.getElementById('toolTitle'),desc=document.getElementById('toolDesc');
const esc=s=>String(s??'').replace(/[&<>"']/g,c=>({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));
function input(id,label,placeholder='',type='text'){return '<label class="form-label mt-2">'+label+'</label><input class="form-control" id="'+id+'" type="'+type+'" placeholder="'+placeholder+'">'}
function area(id,label,placeholder='Tempel teks di sini...'){return '<label class="form-label mt-2">'+label+'</label><textarea class="form-control" id="'+id+'" rows="7" placeholder="'+placeholder+'"></textarea>'}
function select(id,label,opts){return '<label class="form-label mt-2">'+label+'</label><select class="form-select" id="'+id+'">'+opts.map(x=>'<option>'+x+'</option>').join('')+'</select>'}
function render(){title.textContent=current;out.textContent='Hasil akan tampil di sini.';let html='';
if(division==='technology'){
 if(current==='JSON Formatter')html=area('data','JSON input')+select('mode','Mode',['Format / Pretty Print','Minify']);
 if(current.includes('Base64'))html=area('data','Teks / Base64')+select('mode','Aksi',['Encode','Decode']);
 if(current.includes('URL Encoder'))html=area('data','Teks / URL')+select('mode','Aksi',['Encode','Decode']);
 if(current==='UUID Generator')html=input('count','Jumlah UUID (1–50)','5','number');
 if(current==='Regex Tester')html=input('pattern','Regular expression','^[a-z]+$')+input('flags','Flags (opsional)','i')+area('data','Teks uji');
}else if(division==='analytics'){
 html='<label class="form-label">File CSV</label><input class="form-control" id="file" type="file" accept=".csv,text/csv"><p class="muted small mt-2">Analisis dilakukan di browser. Gunakan CSV dengan baris pertama sebagai nama kolom.</p>';
 if(current==='Filter Rows')html+=input('filter','Teks yang dicari pada semua kolom');
}else if(division==='ai'){
 if(current==='Text Summarizer')html=area('data','Teks yang akan diringkas')+input('sentences','Jumlah kalimat ringkasan','3','number');
 if(current==='Text Analyzer')html=area('data','Teks untuk dianalisis');
 if(current==='Prompt Builder')html=input('role','Peran AI','Asisten ahli')+input('task','Tugas','Jelaskan topik berikut')+input('context','Konteks','')+input('format','Format output','Poin-poin');
}else if(division==='services'){
 if(current==='QR Code Generator')html=input('data','Teks atau URL','https://example.com')+select('size','Ukuran',['200','300','400','600']);
 if(current==='Password Generator')html=input('length','Panjang password (8–128)','20','number')+'<div class="form-check mt-3"><input class="form-check-input" type="checkbox" id="symbols" checked><label class="form-check-label" for="symbols">Sertakan simbol</label></div>';
 if(current==='Text Utilities')html=area('data','Teks')+select('mode','Operasi',['UPPERCASE','lowercase','Title Case','Hapus spasi berlebih','Hitung kata dan karakter']);
}else if(division==='research'){
 html=input('title','Judul catatan','Judul penelitian')+area('data','Isi catatan')+input('source','Referensi / URL (opsional)','https://');
 if(current==='Reference Manager')html=input('title','Judul referensi')+input('source','URL / DOI / sumber')+area('data','Catatan referensi');
 if(current==='Export Report')html='<p class="muted">Ekspor seluruh catatan dan referensi tersimpan menjadi berkas JSON.</p>';
}
fields.innerHTML=html;desc.textContent=division==='ai'?'Pemrosesan teks lokal; koneksi model AI generatif belum dikonfigurasi.':division==='analytics'?'Muat CSV untuk menghitung statistik dan memfilter baris.':'Masukkan data lalu jalankan fungsi. Tool yang tersedia aktif tanpa akun tambahan.';
}
document.querySelectorAll('.toolbtn').forEach(b=>b.onclick=()=>{document.querySelectorAll('.toolbtn').forEach(x=>x.classList.remove('active'));b.classList.add('active');current=b.dataset.tool;render()});
function val(id){return document.getElementById(id)?.value??''}
function saveResearch(item){let a=JSON.parse(localStorage.getItem('yi_research')||'[]');a.push(item);localStorage.setItem('yi_research',JSON.stringify(a));return a.length}
function csvParse(text){let rows=[],row=[],cell='',q=false;for(let i=0;i<text.length;i++){let c=text[i];if(c==='"'&&text[i+1]==='"'){cell+='"';i++}else if(c==='"')q=!q;else if(c===','&&!q){row.push(cell);cell=''}else if((c==='\n'||c==='\r')&&!q){if(c==='\r'&&text[i+1]==='\n')i++;row.push(cell);if(row.some(x=>x!==''))rows.push(row);row=[];cell=''}else cell+=c}row.push(cell);if(row.some(x=>x!==''))rows.push(row);return rows}
function csvHtml(rows){if(!rows.length)return 'CSV kosong';let headers=rows[0],body=rows.slice(1),html='<b>Baris data:</b> '+body.length+' · <b>Kolom:</b> '+headers.length+'<div class="table-responsive mt-3"><table class="table table-sm"><thead><tr>'+headers.map(x=>'<th>'+esc(x)+'</th>').join('')+'</tr></thead><tbody>'+body.slice(0,30).map(r=>'<tr>'+headers.map((_,i)=>'<td>'+esc(r[i]||'')+'</td>').join('')+'</tr>').join('')+'</tbody></table></div>';return html}
async function run(){
try{
if(division==='technology'){
let d=val('data');if(current==='JSON Formatter'){let x=JSON.parse(d);out.textContent=val('mode').startsWith('Format')?JSON.stringify(x,null,2):JSON.stringify(x)}
else if(current.includes('Base64'))out.textContent=val('mode')==='Encode'?btoa(unescape(encodeURIComponent(d))):decodeURIComponent(escape(atob(d.trim())));
else if(current.includes('URL Encoder'))out.textContent=val('mode')==='Encode'?encodeURIComponent(d):decodeURIComponent(d);
else if(current==='UUID Generator'){let n=Math.min(50,Math.max(1,Number(val('count'))||1));out.textContent=Array.from({length:n},()=>crypto.randomUUID()).join('\n')}
else {let re=new RegExp(val('pattern'),val('flags'));out.textContent=JSON.stringify([...d.matchAll(new RegExp(re.source,re.flags.includes('g')?re.flags:re.flags+'g'))].map(m=>({match:m[0],index:m.index})),null,2)}
}else if(division==='analytics'){
let f=document.getElementById('file').files[0];if(!f)throw Error('Pilih file CSV terlebih dahulu.');let rows=csvParse(await f.text());if(current==='Filter Rows'){let term=val('filter').toLowerCase();rows=[rows[0],...rows.slice(1).filter(r=>r.join(' ').toLowerCase().includes(term))]}out.innerHTML=csvHtml(rows)
}else if(division==='ai'){
let d=val('data');if(current==='Text Summarizer'){let sentences=d.match(/[^.!?]+[.!?]+|[^.!?]+$/g)||[];let n=Math.max(1,Math.min(10,Number(val('sentences'))||3));let words=d.toLowerCase().match(/[\p{L}\p{N}]{3,}/gu)||[];let freq={};words.forEach(w=>freq[w]=(freq[w]||0)+1);let ranked=sentences.map((s,i)=>({s,i,score:(s.toLowerCase().match(/[\p{L}\p{N}]{3,}/gu)||[]).reduce((a,w)=>a+(freq[w]||0),0)})).sort((a,b)=>b.score-a.score).slice(0,n).sort((a,b)=>a.i-b.i);out.textContent=ranked.map(x=>x.s.trim()).join(' ')||'Tidak ada teks.'}
else if(current==='Text Analyzer'){let words=d.trim()?d.trim().split(/\s+/):[],chars=[...d].length,lines=d?d.split(/\n/).length:0;out.textContent='Karakter: '+chars+'\nKata: '+words.length+'\nBaris: '+lines+'\nKalimat (perkiraan): '+(d.match(/[.!?]+/g)||[]).length}
else out.textContent='Peran: '+val('role')+'\nTugas: '+val('task')+'\nKonteks: '+val('context')+'\nFormat: '+val('format')+'\n\nInstruksi: Kerjakan tugas sesuai konteks. Jika informasi tidak tersedia, nyatakan dengan jujur. Susun jawaban secara jelas dan akurat.'}
else if(division==='services'){
if(current==='QR Code Generator'){let data=val('data');if(!data)throw Error('Masukkan teks atau URL.');let url='https://api.qrserver.com/v1/create-qr-code/?size='+val('size')+'x'+val('size')+'&data='+encodeURIComponent(data);out.innerHTML='<p>QR dibuat melalui layanan eksternal.</p><img alt="QR Code" style="max-width:100%;background:white;padding:10px" src="'+url+'"><p><a target="_blank" rel="noopener" href="'+url+'">Buka / simpan QR</a></p>'}
else if(current==='Password Generator'){let n=Math.max(8,Math.min(128,Number(val('length'))||20)),chars='ABCDEFGHJKLMNPQRSTUVWXYZabcdefghijkmnopqrstuvwxyz23456789'+(document.getElementById('symbols').checked?'!@#$%^&*()-_=+':'');let a=new Uint32Array(n);crypto.getRandomValues(a);out.textContent=Array.from(a,x=>chars[x%chars.length]).join('')}
else {let d=val('data'),m=val('mode');out.textContent=m==='UPPERCASE'?d.toUpperCase():m==='lowercase'?d.toLowerCase():m==='Title Case'?d.toLowerCase().replace(/\b\w/g,x=>x.toUpperCase()):m==='Hapus spasi berlebih'?d.replace(/\s+/g,' ').trim():'Kata: '+(d.trim()?d.trim().split(/\s+/).length:0)+'\nKarakter: '+[...d].length}
}else if(division==='research'){
if(current==='Export Report'){let a=localStorage.getItem('yi_research')||'[]',blob=new Blob([a],{type:'application/json'}),url=URL.createObjectURL(blob),link=document.createElement('a');link.href=url;link.download='yusup-industries-research.json';link.click();URL.revokeObjectURL(url);out.textContent='Ekspor dimulai.'}
else {let a=saveResearch({type:current,title:val('title'),content:val('data'),source:val('source'),created:new Date().toISOString()});out.textContent='Tersimpan di browser ini. Total catatan/referensi: '+a+'\nCatatan: data localStorage hanya tersedia pada browser dan perangkat ini.'}
}
}catch(e){out.textContent='Tidak dapat diproses: '+e.message}
}
document.getElementById('run').onclick=run;document.getElementById('clear').onclick=()=>{fields.querySelectorAll('input,textarea').forEach(x=>x.value='');out.textContent='Dibersihkan.'};render();
</script></body></html>