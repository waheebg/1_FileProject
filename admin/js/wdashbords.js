let works = [];
// get date in php
function fetchData(callback){ 
fetch("./incldes/select_pro.php")
.then(resx=> resx.json())
.then(data=>{
works=data;
callback();
//console.log(works);
}).catch(error => console.error("ERROR", error));
}
let autoId = 4;
let dataArray=[];
function DeptData(callback){
  fetch("./incldes/selectDept.php")
  .then(resx=> resx.json())
  .then(data=>{
  dataArray=data;
  callback();
  //console.log(works);
  }).catch(error => console.error("ERROR", error));}
  DeptData(()=>{
   let filter=document.getElementById("filter");
   for(let i = 0 ; i < dataArray.length;i++){ 
 filter.innerHTML+=`<option value="${dataArray[i].deptname}"> ${dataArray[i].deptname}</option> `;
   }
   let fcat=document.getElementById("f-cat");
   for(let i = 0 ; i < dataArray.length;i++){ 
   fcat.innerHTML+=
   `<option value="${dataArray[i].deptname}"> ${dataArray[i].deptname}</option>`;
   }
  });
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
  
    let grid = $('#grid'); grid.innerHTML='';
      
   for(let i = 0 ; i < list.length;i++){
const card = document.createElement('article'); card.className='card work';
 const img = list[i].path ? `<img src= ../${list[i].path} || ./../../${list[i].path} ">` : `<svg width="64" height="64" viewBox="0 0 24 24" fill="none"><rect x="3" y="3" width="18" height="14" rx="2" stroke="#94a3b8" stroke-width="1.5"/><circle cx="8" cy="9" r="2" fill="#cbd5e1"/><path d="M4 16l5-5 4 4 3-3 4 4" stroke="#94a3b8" stroke-width="1.5"/></svg>`;
      card.innerHTML = 
      ` <div class="thumb">${img}</div>
        <div class="body">
          <div class="title">${escapeHTML(list[i].title)}</div>
          <div class="desc">${escapeHTML(list[i].description)}</div>
          <div class="desc">
          <span class="chip">صاحب المنشور</span>
          <span>${list[i].user_name}</span>
          </div>
          <div class="meta">
            <span class="chip">${list[i].classl}</span>
            <span>${formatDate(list[i].created_at)}</span>
          </div>
          <div class="actions">
            <button class="btn muted" onclick="editForm(${list[i].id});">تعديل</button>
            <button class="btn danger" onclick="DeleteBtn(${list[i].id});">حذف</button>
          </div>
        </div>`;
        grid.appendChild(card);
   }

  }/*
 list.forEach(w=>{
      const card = document.createElement('article'); card.className='card work';
      const img = w.path ? `<img src= ../${w.path} || ./${w.path} ">` : `<svg width="64" height="64" viewBox="0 0 24 24" fill="none"><rect x="3" y="3" width="18" height="14" rx="2" stroke="#94a3b8" stroke-width="1.5"/><circle cx="8" cy="9" r="2" fill="#cbd5e1"/><path d="M4 16l5-5 4 4 3-3 4 4" stroke="#94a3b8" stroke-width="1.5"/></svg>`;
      card.innerHTML = `
        <div class="thumb">${img}</div>
        <div class="body">
          <div class="title">${escapeHTML(w.title)}</div>
          <div class="desc">${escapeHTML(w.description)}</div>
          <div class="desc">
          <span class="chip">صاحب المنشور</span>
          <span>${w.user_name}</span>
          </div>
          <div class="meta">
            <span class="chip">${w.classl}</span>
            <span>${formatDate(w.created_at)}</span>
          </div>
          <div class="actions">
            <button class="btn muted" onclick="editForm(${w.id});">تعديل</button>
            <button class="btn danger" onclick="DeleteBtn(${w.id});">حذف</button>
          </div>
        </div>`;
      grid.appendChild(card);
       
    });

  //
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

//`btnSave & name=${name},`
function editForm(id){
  let fro =document.querySelector(".form");
  fro.action="./incldes/upDataPro.php";
  const itme=works.find(itme =>itme.id == id);
  if(itme){
    $('#dlgTitle').textContent='تعديل عمل';
    $('#btnDelete').style.display='inline-block';
    let idimag=document.getElementById("idimag");
    idimag.value=itme.id;
    $('#f-title').value=itme.title;
  $('#f-desc').value=itme.description;
  //$('#f-cat').value=itme.classl;
  let role=document.getElementById("f-cat");
  role.value=itme.classl;
  $('#preview').style.display='grid';
  $('#prevImg').src =`../${itme.path}` ;
  let btnSave=document.getElementById("btnSave");
  if(btnSave.name = "btnSave"){
    btnSave.name="updatepro";
    btnSave.textContent='تعديل';
  }
  }
  openModal();
}


/*/ Delete  */
function DeleteBtn(idDelet){
fetch("./incldes/Deletpro.php",{
method:"POST",
headers:{"Content-Type":"application/x-www-form-urlencoded"},
body:`Deletebtn=${idDelet}`
}).then(res => res.json())
.then(data =>{
  let boxMasg=document.getElementById("boxMasg");
  if(data.success){
      boxMasg.innerHTML=`<div class="massge" id="massge">${data.success}</div>`;
      setInterval(()=>{
        document.location.reload();
      },1000);
      console.log();
  }else{
      boxMasg.innerHTML=`<div class="massge erorr" id="massge">${data.errors}</div>`;
  }
}).catch(er => {console.error(er)});
}

/* Listeners */
$('#btnAddTop').onclick = ()=>{ resetForm(); openModal(); };
  ['q','quick','filter','sort'].forEach(id=>$( '#'+id ).addEventListener('input', renderGrid));
  
fetchData(()=>{
    renderGrid();
    refreshStats();
})