const labels={ip:'IP Lookup',dns:'DNS Lookup',domain:'Domain RDAP',email:'Email Analyzer',phone:'Phone Analyzer',url:'URL Security Check',hash:'SHA-256 Generator'};
const input=document.getElementById('query'), moduleInput=document.getElementById('module'), submit=document.getElementById('submitBtn');
const result=document.getElementById('result'),status=document.getElementById('status');
document.querySelectorAll('.tool-card').forEach(card=>card.addEventListener('click',()=>{
 document.querySelectorAll('.tool-card').forEach(x=>x.classList.remove('active'));
 card.classList.add('active'); moduleInput.value=card.dataset.module;
 document.getElementById('formTitle').textContent=labels[moduleInput.value];
 input.placeholder='Masukkan nilai untuk '+labels[moduleInput.value]+'...'; submit.disabled=false; input.focus();
 result.classList.add('d-none'); status.textContent='';
}));
const esc=v=>String(v??'—').replace(/[&<>"']/g,c=>({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));
const pretty=v=>typeof v==='object'&&v!==null?JSON.stringify(v,null,2):String(v??'—');
function item(label,value){return '<div class="result-item"><span>'+esc(label)+'</span><strong>'+esc(value===true?'Ya':value===false?'Tidak':value)+'</strong></div>'}
function pill(text,kind='neutral'){return '<span class="result-pill '+kind+'">'+esc(text)+'</span>'}
function card(title,body,icon='◈'){return '<section class="result-card"><div class="result-card-title"><span class="result-icon">'+icon+'</span><h3>'+esc(title)+'</h3></div>'+body+'</section>'}
function rows(entries){return '<div class="result-grid">'+entries.map(([k,v])=>item(k,v)).join('')+'</div>'}
function renderResult(module,data){
 let title=labels[module]||'Hasil Analisis',summary='',sections='';
 if(module==='phone'){
  summary='<div class="result-lead">'+pill(data.valid_format?'FORMAT VALID':'PERIKSA FORMAT',data.valid_format?'good':'warn')+'<div class="result-primary">'+esc(data.normalized)+'</div><p>Nomor dalam format internasional</p></div>';
  sections=card('Informasi nomor',rows([['Nomor input',data.input],['Negara',data.country],['Kode negara',data.country_code],['Nomor nasional',data.national_number],['Jenis',data.number_type]]),'☎')+card('Catatan pemeriksaan','<p class="result-note">'+esc(data.note)+'</p>','ⓘ');
 }else if(module==='ip'){
  const c=data.connection||{},t=data.timezone||{};
  summary='<div class="result-lead">'+pill(data.type||'Alamat IP','info')+'<div class="result-primary">'+esc(data.ip)+'</div><p>'+esc([data.city,data.region,data.country].filter(Boolean).join(', '))+'</p></div>';
  sections=card('Lokasi perkiraan',rows([['Negara',data.country],['Kode negara',data.country_code],['Wilayah',data.region],['Kota',data.city],['Benua',data.continent],['Koordinat',[data.latitude,data.longitude].filter(x=>x!==undefined).join(', ')||'—'],['Zona waktu',t.id],['ISP / Organisasi',c.isp],['Domain jaringan',c.domain],['ASN',c.asn]]),'◎')+card('Catatan','<p class="result-note">'+esc(data._notice||'Lokasi IP merupakan perkiraan.')+'</p>','ⓘ');
 }else if(module==='dns'){
  const types=['A','AAAA','MX','NS','TXT'];
  summary='<div class="result-lead">'+pill('DNS RECORDS','info')+'<div class="result-primary">'+esc(Object.values(data).reduce((n,v)=>n+(Array.isArray(v)?v.length:0),0))+'</div><p>Record ditemukan</p></div>';
  sections=types.map(type=>{const arr=data[type]||[];const body=arr.length?'<div class="record-list">'+arr.map(r=>'<div class="record-row"><code>'+esc(r.ip||r.ipv6||r.target||r.txt||r.mname||pretty(r))+'</code>'+(r.pri!==undefined?'<small>Prioritas '+esc(r.pri)+'</small>':'')+'</div>').join('')+'</div>':'<p class="result-empty">Tidak ada record yang ditemukan.</p>';return card(type+' · '+arr.length+' record',body,'⌁')}).join('');
 }else if(module==='email'){
  summary='<div class="result-lead">'+pill(data.syntax_valid?'FORMAT VALID':'PERLU DIPERIKSA',data.syntax_valid?'good':'warn')+'<div class="result-primary result-email">'+esc(data.email)+'</div><p>Pemeriksaan alamat email</p></div>';
  sections=card('Hasil pemeriksaan',rows([['Format email',data.syntax_valid?'Valid':'Tidak valid'],['Domain',data.domain],['Record MX',data.domain_has_mx?'Ditemukan':'Tidak ditemukan'],['Jumlah MX',(data.mx_records||[]).length]]),'✉')+card('Mail exchanger','<div class="record-list">'+((data.mx_records||[]).map(x=>'<div class="record-row"><code>'+esc(x.host)+'</code><small>Prioritas '+esc(x.priority)+'</small></div>').join('')||'<p class="result-empty">Tidak ada record MX.</p>')+'</div>','↗')+card('Catatan','<p class="result-note">'+esc(data._notice||'Pemeriksaan teknis dasar.')+'</p>','ⓘ');
 }else if(module==='hash'){
  summary='<div class="result-lead">'+pill(data.algorithm||'SHA-256','info')+'<div class="result-primary result-hash">'+esc(data.hash)+'</div><p>Hash berhasil dibuat secara lokal</p></div>';
  sections=card('Detail hash',rows([['Algoritma',data.algorithm],['Pemrosesan',data.processed_locally?'Lokal di server aplikasi':'—'],['Panjang',data.hash?data.hash.length+' karakter':'—']]),'#');
 }else if(module==='url'){
  const listed=String(data.query_status||'').toLowerCase()==='ok'&&data.urlhaus_reference;
  const good=String(data.query_status||'').toLowerCase()==='no_results';
  summary='<div class="result-lead">'+pill(good?'TIDAK ADA TEMUAN URLHAUS':listed?'TERDAFTAR DI URLHAUS':data.query_status||'HASIL PEMERIKSAAN',good?'good':listed?'bad':'warn')+'<div class="result-primary result-email">'+esc(data.url||'URL diperiksa')+'</div><p>Reputasi berdasarkan data URLhaus</p></div>';
  sections=card('Informasi reputasi',rows([['Status',data.query_status],['Ancaman',data.threat],['Host',data.host],['Tanggal ancaman',data.date_added],['Kategori',(data.tags||[]).join(', ')||'—'],['Referensi',data.urlhaus_reference]]),'盾')+(data.blacklists?card('Detail tambahan','<pre class="result-json">'+esc(pretty(data.blacklists))+'</pre>','⌁'):'');
 }else{
  const keys=Object.entries(data).filter(([k,v])=>!k.startsWith('_')&&typeof v!=='object').slice(0,12);
  summary='<div class="result-lead">'+pill('DATA DITEMUKAN','info')+'<div class="result-primary result-email">'+esc(title)+'</div><p>Ringkasan data tersedia</p></div>';
  sections=card('Ringkasan',rows(keys),'◈');
 }
 const notice=data._notice?'<p class="result-global-note">ⓘ '+esc(data._notice)+'</p>':'';
 return '<div class="result-dashboard">'+summary+sections+notice+'<details class="result-raw"><summary>Lihat detail JSON mentah</summary><pre class="result-json">'+esc(pretty(data))+'</pre></details></div>';
}
document.getElementById('analyzeForm').addEventListener('submit',async e=>{
 e.preventDefault(); if(!moduleInput.value)return;
 submit.disabled=true; submit.textContent='MEMERIKSA...'; status.textContent='Menghubungi sumber data...'; result.classList.add('d-none');
 try{
  const response=await fetch('/public/api/analyze.php',{method:'POST',headers:{'Content-Type':'application/json'},body:JSON.stringify({module:moduleInput.value,query:input.value.trim()})});
  const data=await response.json(); if(!response.ok||!data.ok)throw new Error(data.error||'Pemeriksaan gagal.');
  status.textContent='Selesai · '+labels[data.module];
  result.innerHTML=renderResult(data.module,data.result); result.classList.remove('d-none');
  if(window.saveOsintHistory)window.saveOsintHistory(data.module,input.value.trim(),data.result);
 }catch(err){status.textContent='Gagal: '+err.message;}
 finally{submit.disabled=false;submit.textContent='ANALISIS';}
});

/* Public database: Penduduk Desa Konoha — Supabase REST */
(()=>{
 const form=document.getElementById('pendudukSearch'); if(!form)return;
 const cfg=window.PENDUDUK_SUPABASE||{};
 const query=document.getElementById('pendudukQuery'), body=document.getElementById('pendudukRows');
 const info=document.getElementById('pendudukInfo'), pageLabel=document.getElementById('pendudukPage');
 const prev=document.getElementById('pendudukPrev'), next=document.getElementById('pendudukNext');
 let page=1,pages=1,term='';
 const safe=v=>String(v??'—').replace(/[&<>"']/g,c=>({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));
 async function load(){
  if(!cfg.url||!cfg.key){info.textContent='Konfigurasi Supabase belum tersedia.';return;}
  info.textContent='Mengambil data dari Supabase...'; body.innerHTML='<tr><td colspan="3">Memuat...</td></tr>';
  try{
   const start=(page-1)*25,end=start+24;
   const params=new URLSearchParams({select:'nama,nik,alamat',order:'nama.asc',limit:'25',offset:String(start)});
   if(term)params.set('or','(nama.ilike.*'+term+'*,nik.ilike.*'+term+'*,alamat.ilike.*'+term+'*)');
   const res=await fetch(cfg.url.replace(/\/$/,'')+'/rest/v1/penduduk_desa_konoha?'+params.toString(),{
    headers:{apikey:cfg.key,Authorization:'Bearer '+cfg.key,Prefer:'count=exact',Range:start+'-'+end}
   });
   const data=await res.json();
   if(!res.ok)throw new Error(data.message||data.details||'Supabase belum siap. Periksa tabel dan kebijakan akses publik.');
   const range=res.headers.get('content-range')||'*/0',total=Number(range.split('/')[1]||0);
   pages=Math.max(1,Math.ceil(total/25));
   info.textContent=total.toLocaleString('id-ID')+' data ditemukan · Supabase';
   body.innerHTML=data.length?data.map(r=>{
    const digits=String(r.nik??'').replace(/\D/g,'');
    const masked=digits? '*'.repeat(Math.max(0,digits.length-4))+digits.slice(-4):'Tidak tersedia';
    return '<tr><td>'+safe(r.nama)+'</td><td><code>'+safe(masked)+'</code></td><td>Disamarkan untuk privasi</td></tr>';
   }).join(''):'<tr><td colspan="3">Tidak ada data yang cocok.</td></tr>';
   pageLabel.textContent='Halaman '+page+' / '+pages;
   prev.disabled=page<=1; next.disabled=page>=pages;
  }catch(e){info.textContent=e.message;body.innerHTML='<tr><td colspan="3">Data Supabase belum tersedia. Pastikan SQL setup sudah dijalankan dan data sudah diimpor.</td></tr>';prev.disabled=true;next.disabled=true;}
 }
 form.addEventListener('submit',e=>{e.preventDefault();term=query.value.trim();page=1;load();});
 prev.addEventListener('click',()=>{if(page>1){page--;load();}});
 next.addEventListener('click',()=>{if(page<pages){page++;load();}});
 load();
})();

/* Admin CSV import — service-role key is sent only to the PHP endpoint. */
(()=>{
 const form=document.getElementById('pendudukImportForm'); if(!form)return;
 const status=document.getElementById('pendudukImportStatus');
 const button=document.getElementById('pendudukImportButton');
 form.addEventListener('submit',async e=>{
  e.preventDefault();
  const file=document.getElementById('pendudukCsv').files[0];
  if(!file){status.textContent='Pilih file CSV terlebih dahulu.';return;}
  if(file.size>5*1024*1024){status.textContent='Ukuran file melebihi 5 MB.';return;}
  button.disabled=true;button.textContent='MENGIMPOR...';status.textContent='Memvalidasi file dan mengirim data ke Supabase...';
  try{
   const response=await fetch('/public/api/import-penduduk.php',{method:'POST',body:new FormData(form)});
   const raw=await response.text();
   let data;
   try{data=JSON.parse(raw);}catch(parseError){
    const detail=raw.trim().replace(/<[^>]*>/g,' ').replace(/\\s+/g,' ').slice(0,240);
    throw new Error('Server tidak mengirim JSON (HTTP '+response.status+'). '+(detail||'Periksa error PHP/hosting.'));
   }
   if(!response.ok||!data.ok)throw new Error(data.error||'Impor gagal.');
   status.textContent='Berhasil: '+data.inserted.toLocaleString('id-ID')+' baris masuk ke Supabase.';
   form.reset();
   const searchForm=document.getElementById('pendudukSearch');
   if(searchForm)searchForm.dispatchEvent(new Event('submit',{cancelable:true}));
  }catch(err){status.textContent='Gagal: '+err.message;}
  finally{button.disabled=false;button.textContent='IMPORT KE SUPABASE ↗';}
 });
})();
