const labels={ip:'IP Lookup',dns:'DNS Lookup',domain:'Domain RDAP',email:'Email Analyzer',phone:'Phone Analyzer',url:'URL Security Check',hash:'SHA-256 Generator'};
const input=document.getElementById('query'), moduleInput=document.getElementById('module'), submit=document.getElementById('submitBtn');
document.querySelectorAll('.tool-card').forEach(card=>card.addEventListener('click',()=>{
 document.querySelectorAll('.tool-card').forEach(x=>x.classList.remove('active'));
 card.classList.add('active'); moduleInput.value=card.dataset.module;
 document.getElementById('formTitle').textContent=labels[moduleInput.value];
 input.placeholder='Masukkan nilai untuk '+labels[moduleInput.value]+'...'; submit.disabled=false; input.focus();
 document.getElementById('result').classList.add('d-none'); document.getElementById('status').textContent='';
}));
document.getElementById('analyzeForm').addEventListener('submit',async e=>{
 e.preventDefault(); if(!moduleInput.value)return;
 submit.disabled=true; submit.textContent='MEMERIKSA...';
 const status=document.getElementById('status'), result=document.getElementById('result');
 status.textContent='Menghubungi sumber data...'; result.classList.add('d-none');
 try{
  const response=await fetch('/public/api/analyze.php',{method:'POST',headers:{'Content-Type':'application/json'},body:JSON.stringify({module:moduleInput.value,query:input.value.trim()})});
  const data=await response.json(); if(!response.ok||!data.ok)throw new Error(data.error||'Pemeriksaan gagal.');
  status.textContent='Selesai · '+labels[data.module];\n  if(data.module==='phone'){const p=data.result;result.textContent=['HASIL ANALISIS NOMOR','Nomor asli: '+p.input,'Format internasional: '+p.normalized,'Negara: '+p.country,'Kode negara: '+(p.country_code||'Tidak terdeteksi'),'Format: '+(p.valid_format?'Valid secara format':'Perlu diperiksa'),'Jenis: '+p.number_type,'Catatan: '+p.note].join('\\n');}\n  else{result.textContent=JSON.stringify(data.result,null,2);}\n  result.classList.remove('d-none');
 }catch(err){status.textContent='Gagal: '+err.message;}
 finally{submit.disabled=false;submit.textContent='ANALISIS';}
});
