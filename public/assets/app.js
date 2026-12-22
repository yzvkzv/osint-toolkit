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


// Supabase Auth + per-user OSINT search history.
(async function initSupabaseHistory(){
 const statusEl=document.getElementById('authStatus');
 const loginBtn=document.getElementById('loginBtn');
 const logoutBtn=document.getElementById('logoutBtn');
 const historyPanel=document.getElementById('historyPanel');
 if(!statusEl||!loginBtn||!window.supabase?.createClient)return;
 try{
  const cfg=await fetch('/api/supabase-health.php',{headers:{Accept:'application/json'}});
  const publicConfig=await cfg.json();
  if(!publicConfig.url||!publicConfig.publishable_key)throw new Error('Konfigurasi Supabase tidak tersedia.');
  const client=window.supabase.createClient(publicConfig.url,publicConfig.publishable_key);
  window.osintSupabase=client;

  async function refreshHistory(user){
   if(!user){historyPanel.textContent='Riwayat pribadi akan muncul setelah login.';return;}
   const {data,error}=await client.from('osint_search_history').select('id,tool_name,query_label,created_at').order('created_at',{ascending:false}).limit(10);
   if(error){historyPanel.textContent='Riwayat belum tersedia: '+error.message;return;}
   if(!data?.length){historyPanel.textContent='Belum ada riwayat pencarian tersimpan.';return;}
   historyPanel.innerHTML='<strong>10 aktivitas terakhir</strong><div class="mt-2">'+data.map(x=>'<div class="d-flex flex-wrap justify-content-between gap-2 border-top py-2"><span>'+esc(labels[x.tool_name]||x.tool_name)+' · '+esc(x.query_label)+'</span><time>'+esc(new Date(x.created_at).toLocaleString('id-ID'))+'</time></div>').join('')+'</div>';
  }
  async function updateSession(session){
   const user=session?.user;
   statusEl.textContent=user?'Login sebagai '+(user.email||user.user_metadata?.user_name||'pengguna Supabase'):'Belum login. Hasil analisis tetap bisa digunakan, tetapi riwayat cloud tidak disimpan.';
   loginBtn.classList.toggle('d-none',!!user);logoutBtn.classList.toggle('d-none',!user);
   await refreshHistory(user);
  }
  const {data:{session}}=await client.auth.getSession();
  await updateSession(session);
  client.auth.onAuthStateChange((_event,nextSession)=>{updateSession(nextSession);});
  loginBtn.addEventListener('click',async()=>{
   loginBtn.disabled=true;statusEl.textContent='Mengalihkan ke GitHub…';
   const {error}=await client.auth.signInWithOAuth({provider:'github',options:{redirectTo:window.location.origin+'/public/'}});
   if(error){statusEl.textContent='Login gagal: '+error.message;loginBtn.disabled=false;}
  });
  logoutBtn.addEventListener('click',async()=>{
   const {error}=await client.auth.signOut();
   if(error)statusEl.textContent='Gagal keluar: '+error.message;
  });
  window.saveOsintHistory=async(module,query,result)=>{
   const {data:{user}}=await client.auth.getUser();
   if(!user)return;
   const summary=JSON.stringify(result).slice(0,4000);
   const {error}=await client.from('osint_search_history').insert({user_id:user.id,tool_name:module,query_label:query.slice(0,500),result_summary:summary});
   if(error){console.warn('Supabase history insert failed:',error.message);return;}
   await refreshHistory(user);
  };
 }catch(error){
  statusEl.textContent='Supabase belum siap: '+error.message;
 }
})();
