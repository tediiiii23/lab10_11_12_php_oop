/* Praktikum 12 — Fetch tanpa reload; gunakan textContent agar HTML dari API tidak dieksekusi. */
(() => {
 'use strict';
 const root=document.querySelector('#artikel-api-demo');
 if (!root) return;
 const url=root.dataset.endpoint;
 const csrf=root.dataset.csrf;
 const logged=root.dataset.logged==='1';
 const container=document.querySelector('#daftar-artikel');
 const info=document.querySelector('#p12-info');
 const pesan=document.querySelector('#pesan-api');
 const form=document.querySelector('#form-artikel');
 const btn=document.querySelector('#p12-save');
 const cancel=document.querySelector('#p12-cancel');
 const text=(v)=>String(v??'');
 async function request(endpoint, options={}) {
   let response;
   try { response=await fetch(endpoint, {credentials:'same-origin',...options}); }
   catch { throw new Error('Tidak dapat terhubung ke server. Periksa jaringan.'); }
   let result;
   try { result=await response.json(); }
   catch { throw new Error('Respons server bukan JSON yang valid'); }
   if (!response.ok || !result.success) throw new Error(result.message || `HTTP ${response.status}`);
   return result;
 }
 function fieldValue(id) {return document.getElementById(id).value.trim();}
 function resetForm() {
   if (!form) return;
   form.reset(); document.querySelector('#p12-id').value='';
   document.querySelector('#p12-form-title').textContent='Tambah artikel melalui API';
   btn.textContent='Simpan Artikel'; cancel.hidden=true;
 }
 function action(label, handler) {
   const button=document.createElement('button'); button.type='button';button.textContent=label;
   button.addEventListener('click',handler);return button;
 }
 function render(list) {
   container.replaceChildren();
   if (!Array.isArray(list)) throw new Error('Struktur data tidak sesuai');
   if (!list.length) {container.textContent='Belum ada artikel.';return;}
   list.forEach(a=>{
     const card=document.createElement('article');card.className='p12-card';
     const title=document.createElement('h3');title.textContent=text(a.judul);
     const body=document.createElement('p');body.textContent=text(a.isi);
     const meta=document.createElement('small');meta.textContent=`Kategori: ${text(a.kategori)} · Status: ${text(a.status)} · ID: ${text(a.id)}`;
     card.append(title,body,meta);
     if (logged) {
       const actions=document.createElement('div');actions.className='p12-toolbar';
       actions.append(action('Ubah',()=>{
         document.querySelector('#p12-id').value=text(a.id);
         document.querySelector('#p12-judul').value=text(a.judul);
         document.querySelector('#p12-kategori').value=text(a.kategori_id);
         document.querySelector('#p12-status').value=text(a.status);
         document.querySelector('#p12-tag').value=text(a.tag);
         document.querySelector('#p12-isi').value=text(a.isi);
         document.querySelector('#p12-form-title').textContent='Ubah artikel melalui API';
         btn.textContent='Simpan Perubahan';cancel.hidden=false;
         form.scrollIntoView({behavior:'smooth',block:'start'});
       }));
       actions.append(action('Hapus',async()=>{
         if (!confirm(`Hapus artikel "${text(a.judul)}"?`)) return;
         pesan.textContent='Menghapus data...';
         try {const r=await request(`${url}?id=${encodeURIComponent(a.id)}`,{method:'DELETE',headers:{'X-CSRF-Token':csrf}});pesan.textContent=r.message;resetForm();await loadArtikel();}
         catch(e){pesan.textContent='Gagal: '+e.message;}
       }));
       card.append(actions);
     }
     container.append(card);
   });
 }
 async function loadArtikel() {
   container.textContent='Memuat data...'; info.textContent='';
   try {const r=await request(url);render(r.data);info.textContent=`${r.data.length} artikel`;}
   catch(e){container.textContent='Gagal memuat data: '+e.message;}
 }
 async function loadKategori() {
   if (!logged) return;
   try {
     const r=await request(`${url}?resource=kategori`);
     const select=document.querySelector('#p12-kategori');select.replaceChildren();
     r.data.forEach(k=>{const o=document.createElement('option');o.value=k.id;o.textContent=text(k.nama);select.append(o);});
     if (!r.data.length) {const o=document.createElement('option');o.value='';o.textContent='Buat kategori terlebih dahulu';select.append(o);btn.disabled=true;}
   } catch(e){pesan.textContent='Gagal memuat kategori: '+e.message;btn.disabled=true;}
 }
 document.querySelector('#p12-refresh').addEventListener('click',loadArtikel);
 if (logged && form) {
   cancel.addEventListener('click',resetForm);
   form.addEventListener('submit',async e=>{
     e.preventDefault();
     const id=document.querySelector('#p12-id').value;
     const payload={judul:fieldValue('p12-judul'),kategori_id:Number(fieldValue('p12-kategori')),status:fieldValue('p12-status'),tag:fieldValue('p12-tag'),isi:fieldValue('p12-isi')};
     btn.disabled=true;pesan.textContent='Mengirim data...';
     try {
       const r=await request(id?`${url}?id=${encodeURIComponent(id)}`:url,{method:id?'PUT':'POST',headers:{'Content-Type':'application/json','X-CSRF-Token':csrf},body:JSON.stringify(payload)});
       pesan.textContent=r.message;resetForm();await loadArtikel();
     } catch(err){pesan.textContent='Gagal: '+err.message;}
     finally{btn.disabled=false;}
   });
 }
 loadArtikel();loadKategori();
})();
