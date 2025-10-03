/* ===== Mock Data (يمكن حذفها عند الربط مع الـ PHP) ===== */
let works = [];
function fetchData(callback){ 
fetch("./incude/selecte_profile.php")
.then(res=> res.json())
.then(data=>{
works=data;
callback();
//console.log(works);
}).catch(error => console.error("ERROR", error));
}
let autoId = 4;

/* ===== Helpers ===== */
const $ = s => document.querySelector(s);
const $$ = s => document.querySelectorAll(s);
const toast = (msg, type="success")=>{
  const el = document.createElement('div');
  el.className = `toast ${type}`;
  el.textContent = msg;
  $('#toasts').appendChild(el);
  setTimeout(()=>{ el.style.transition='opacity .4s'; el.style.opacity='0'; setTimeout(()=>el.remove(),400); }, 2200);
};
const formatDate = d => new Date(d).toLocaleDateString('ar-EG');

/* ===== Render ===== */
function refreshStats(){
  $('#st-total').textContent = works.length;
  $('#st-logo').textContent  = works.filter(w=>w.classl==='logo').length;
  $('#st-adv').textContent   = works.filter(w=>w.classl==='advertisement').length;
  $('#st-sm').textContent    = works.filter(w=>w.classl==='social').length;
}

function renderGrid(){
  const q = ($('#q').value + ' ' + $('#quick').value).trim().toLowerCase();
  const cat = $('#filter').value;
  const sort = $('#sort').value;

  let list = [...works];

  if(cat!=='all') list = list.filter(w=>w.classl===cat);
  if(q) list = list.filter(w => (w.title+w.description).toLowerCase().includes(q));

  list.sort((a,b)=>{
    if(sort==='latest') return new Date(b.date)-new Date(a.date);
    if(sort==='oldest') return new Date(a.date)-new Date(b.date);
    if(sort==='az') return a.title.localeCompare(b.title,'ar');
    if(sort==='za') return b.title.localeCompare(a.title,'ar');
    return 0;
  });

  const grid = $('#grid'); grid.innerHTML='';
  list.forEach(w=>{
    const card = document.createElement('article'); card.className='card work';
    const img = w.path ? `<img src="${w.path}">` : `<svg width="64" height="64" viewBox="0 0 24 24" fill="none"><rect x="3" y="3" width="18" height="14" rx="2" stroke="#94a3b8" stroke-width="1.5"/><circle cx="8" cy="9" r="2" fill="#cbd5e1"/><path d="M4 16l5-5 4 4 3-3 4 4" stroke="#94a3b8" stroke-width="1.5"/></svg>`;
    card.innerHTML = `
      <div class="thumb">${img}</div>
      <div class="body">
        <div class="title">${escapeHTML(w.title)}</div>
        <div class="desc">${escapeHTML(w.description)}</div>
        <div class="meta">
          <span class="chip">${labelCat(w.classl)}</span>
          <span>${formatDate(w.created_at)}</span>
        </div>
        <div class="actions">
          <button class="btn muted" data-edit="${w.id}">تعديل</button>
          <button class="btn danger" data-del="${w.id}">حذف</button>
        </div>
      </div>`;
    grid.appendChild(card);
  });
}

function labelCat(c){
  return c==='شعار'?'شعار':c==='إعلان'?'إعلان':'سوشيال ميديا';
}

function escapeHTML(str){
  return str.replace(/[&<>"']/g, s=>({ '&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;' }[s]));
}

/* ===== Modal Logic ===== */
const modal = $('#modal');
const openModal = ()=>{ modal.classList.add('open'); modal.setAttribute('aria-hidden','false'); }
const closeModal = ()=>{ modal.classList.remove('open'); modal.setAttribute('aria-hidden','true'); resetForm(); }
$('#btnClose').onclick = closeModal;
$('#btnCancel').onclick = closeModal;
modal.addEventListener('click', e=>{ if(e.target===modal) closeModal(); });

function resetForm(){
  $('#frm').reset();
  $('#f-id').value='';
  $('#preview').style.display='none';
  $('#btnDelete').style.display='none';
  $('#dlgTitle').textContent='إضافة عمل';
}

function editForm(data){
  $('#dlgTitle').textContent='تعديل عمل';
  $('#f-id').value=data.id;
  $('#f-title').value=data.title;
  $('#f-desc').value=data.description;
  $('#f-cat').value=data.classl;
  $('#f-link').value=data.link || '';
  if(data.img){
    showPreview(data.img, 'صورة محفوظة', 0);
  }
  $('#btnDelete').style.display='inline-block';
  openModal();
}

/* Uploader + Preview */
const up = $('#uploader');
const fileInput = $('#f-image');
up.addEventListener('dragover', e=>{e.preventDefault();up.classList.add('drag');});
up.addEventListener('dragleave', ()=>up.classList.remove('drag'));
up.addEventListener('drop', e=>{
  e.preventDefault(); up.classList.remove('drag');
  const f = e.dataTransfer.files[0]; if(f) handleFile(f);
});
fileInput.addEventListener('change', e=>{ const f = e.target.files[0]; if(f) handleFile(f); });
$('#btnChange').onclick=()=>fileInput.click();

function handleFile(file){
  if(!file.type.startsWith('image/')){ toast('يجب اختيار صورة', 'danger'); return; }
  if(file.size > 5*1024*1024){ toast('الحد الأقصى 5MB', 'danger'); return; }
  const reader = new FileReader();
  reader.onload = ()=>{ showPreview(reader.result, file.name, file.size); };
  reader.readAsDataURL(file);
}
function showPreview(src, name, size){
  $('#preview').style.display='grid';
  $('#prevImg').src = src;
  $('#prevName').textContent = name;
  $('#prevSize').textContent = size ? (size/1024).toFixed(0)+' KB' : '';
  $('#preview').dataset.src = src; // نخزن الـ dataURL مؤقتًا
}


/* Save / Delete */


$('#btnSave').onclick = (e)=>{
  e.preventDefault();
  const id = $('#f-id').value;
  const title = $('#f-title').value.trim();
  const desc = $('#f-desc').value.trim();
  const cat = $('#f-cat').value;
  const img = $('#preview').dataset.src || '';

  if(!title || !desc){ toast('الرجاء تعبئة الحقول المطلوبة', 'danger'); return; }

  if(id){
    // تحديث
    const i = works.findIndex(w=>w.id==id);
    if(i>-1){
      works[i] = {...works[i], title, desc, cat, img: img || works[i].img, date: works[i].date};
      toast('تم تحديث العمل بنجاح');
    }
  }else{
    // إضافة
   // works.unshift({id:autoId++, title, desc, cat, link, img, date:new Date().toISOString()
   // .slice(0,10)});
   let myRequest =new XMLHttpRequest();
    myRequest.onreadystatechange = function(){
      if(this.readyState === 4 && this.status === 200){
        console.log(this.responseText);
        if(this.responseText){
          toast(this.responseText);
        }else{
          toast('هناك خطاء ', 'danger');
        }
        
      }
    }
    myRequest.open("POST","dash.php",true);
    myRequest.setRequestHeader("Content-Type","application/x-www-form-urlencoded");
    myRequest.send(`btnSave=${'btnSave'}&title=${title}&desc=${desc}&cat=${cat}&image=${img}`);
  
//console.log(title,desc,cat,link,img);
  }
  closeModal(); refreshStats(); renderGrid();
};

$('#btnDelete').onclick = ()=>{
  const id = +$('#f-id').value;
  if(confirm('هل أنت متأكد من الحذف؟')){
    works = works.filter(w=>w.id!==id);
    toast('تم حذف العمل','danger');
    closeModal(); refreshStats(); renderGrid();
  }
};



/* Listeners */
$('#btnAddTop').onclick = ()=>{ resetForm(); openModal(); };
$('#nav-add').onclick = (e)=>{ e.preventDefault(); resetForm(); openModal(); };
$('#grid').addEventListener('click', e=>{
  const t = e.target.closest('button');
  if(!t) return;
  if(t.dataset.edit){ const w = works.find(x=>x.id==t.dataset.edit); if(w) editForm(w); }
  if(t.dataset.del){
    const id = +t.dataset.del;
    if(confirm('حذف هذا العمل؟')){ works = works.filter(w=>w.id!==id); toast('تم الحذف','danger'); refreshStats(); renderGrid(); }
  }
});
['q','quick','filter','sort'].forEach(id=>$( '#'+id ).addEventListener('input', renderGrid));

/* Init */


fetchData(()=>{
    refreshStats(); renderGrid();
})
/* ===== ملاحظات ربط بـ PHP/MySQL =====
1) جلب البيانات:
   - GET /api/works.php  => يعيد JSON للأعمال.
   - في البداية استبدل works = [] ثم fetch() لملئها ومن ثم renderGrid().

2) إضافة:
   - POST /api/works_create.php  (FormData: title,desc,cat,link,image)
   - عند النجاح: أضف للسجل المحلي ثم أعد renderGrid().

3) تعديل:
   - POST /api/works_update.php  (id + الحقول، والصورة اختياري)
   - في الواجهة نبقي نفس المنطق ثم نحدّث السجل.

4) حذف:
   - POST /api/works_delete.php  (id)
   - عند النجاح: احذف من works ثم أعد العرض.

5) أمان:
   - تحقق من الامتدادات والحجم في السيرفر.
   - خزّن الصور داخل /uploads واسم الملف في قاعدة البيانات.
   - استخدم prepared statements + CSRF token.
========================================================= */