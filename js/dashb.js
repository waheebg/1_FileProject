let works = [];
// get date in php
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
      const img = w.path ? `<img src=./${w.path} ||${w.path} ">` : `<svg width="64" height="64" viewBox="0 0 24 24" fill="none"><rect x="3" y="3" width="18" height="14" rx="2" stroke="#94a3b8" stroke-width="1.5"/><circle cx="8" cy="9" r="2" fill="#cbd5e1"/><path d="M4 16l5-5 4 4 3-3 4 4" stroke="#94a3b8" stroke-width="1.5"/></svg>`;
      card.innerHTML = `
        <div class="thumb">${img}</div>
        <div class="body">
          <div class="title">${escapeHTML(w.title)}</div>
          <div class="desc">${escapeHTML(w.description)}</div>
          <div class="meta">
            <span class="chip">${w.classl}</span>
            <span>${formatDate(w.created_at)}</span>
          </div>
          <div class="actions">
            <button class="btn muted" onclick="editForm(${w.id})">تعديل</button>
            <button class="btn danger" onclick="deleteBtn(${w.id})">حذف</button>
          </div>
        </div>`;
      grid.appendChild(card);
    });
  }/*
  function labelCat(c){
    return c==='شعار'?'شعار':c==='إعلان'?'إعلان':'سوشيال ميديا';
  }*/
  function escapeHTML(str){
    return str.replace(/[&<>"']/g, s=>({ '&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;' }[s]));
  }
/* ===== Modal Logic ===== */
const modal = $('#modal');
const openModal = ()=>{
   modal.classList.add('open'); modal.setAttribute('aria-hidden','false'); }
const closeModal = ()=>{
   modal.classList.remove('open'); modal.setAttribute('aria-hidden','true'); resetForm(); }
$('#btnClose').onclick = closeModal;
$('#btnCancel').onclick = closeModal;
modal.addEventListener('click', e=>{ if(e.target===modal) closeModal(); });

//


function resetForm(){
  let btnSave=document.getElementById("btnSave");
  btnSave.name='btnSave';
    $('#frm').reset();
    $('#preview').style.display='none';
    $('#btnDelete').style.display='none';
    $('#dlgTitle').textContent='إضافة عمل';
}
/*update */

function editForm(id){
  const itme=works.find(itme =>itme.id == id);
  if(itme){
    $('#dlgTitle').textContent='تعديل عمل';
    $('#btnDelete').style.display='inline-block';
    let idimag=document.getElementById("idimag");
    idimag.value=itme.id;
    $('#f-title').value=itme.title;
  $('#f-desc').value=itme.description;
  //$('#f-cat').value=itme.classl;
  let cat1=document.querySelector("#f-cat");
  let option=document.createElement("option");
option.value=itme.classl;
cat1.appendChild(option);
//console.log(cat1.value);
 // let inputfile=document.getElementById("f-image");
  //inputfile.value=itme.path ;
  let preview=document.getElementById("preview");
  preview.innerHTML=itme.path || '';
  let btnSave=document.getElementById("btnSave");
  if(btnSave.name = "btnSave"){
    btnSave.name="updatepro";
    btnSave.textContent='تعديل';
  }
  }
  openModal();
}


/* uploade img  */
/*
let inputfile=document.getElementById("f-image");
let showimg=document.getElementById("prevImg");
inputfile.addEventListener("change",function(ev){
  let url=URL.createObjectURL(ev.target.files[0]);
  showimg.src=url;
  console.log(url);
})*/
/*/ Delete  */
function deleteBtn(idDelet){
//console.log(idDelet);
let myRequest =new XMLHttpRequest();
    myRequest.onreadystatechange = function(){
      if(this.readyState === 4 && this.status === 200){
       // console.log(this.responseText);
    toast(this.responseText);
    setTimeout(()=>{
      location.reload();
    },1000);
      }
    }
    myRequest.open("POST","dash.php",true);
    myRequest.setRequestHeader("Content-Type","application/x-www-form-urlencoded");
    myRequest.send(`deletebtn=${idDelet}`);

}

/* Listeners */
$('#btnAddTop').onclick = ()=>{ resetForm(); openModal(); };
//$('#nav-add').onclick = (e)=>{ e.preventDefault(); resetForm(); openModal(); };
/*
$('#grid').addEventListener('click', e=>{
    const t = e.target.closest('button');
    if(!t) return;
    if(t.dataset.edit){ const w = works.find(x=>x.id==t.dataset.edit); if(w) editForm(w); }
    if(t.dataset.del){
      const id = +t.dataset.del;
      if(confirm('حذف هذا العمل؟')){ works = works.filter(w=>w.id!==id); toast('تم الحذف','danger'); refreshStats(); renderGrid(); }
    }
  });
  */
  ['q','quick','filter','sort'].forEach(id=>$( '#'+id ).addEventListener('input', renderGrid));
  
fetchData(()=>{
    renderGrid();
    refreshStats();
    optioncat()
})