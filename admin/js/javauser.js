let arrayData=[];
function fetchData(callback){
    fetch("./incldes/selectUser.php")
.then(res=> res.json())
.then(data=>{
arrayData=data;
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
  setTimeout(()=>{ el.style.transition='opacity .4s'; el.style.opacity='0';
     setTimeout(()=>el.remove(),400); }, 2200);
};
const formatDate = d => new Date(d).toLocaleDateString('ar-EG');
/* ===== Modal Logic ===== */
const modal = $('#modal');
const openModal = ()=>{
   modal.classList.add('open');
 modal.setAttribute('aria-hidden','false'); 
}
const closeModal = ()=>{
   modal.classList.remove('open'); modal.setAttribute('aria-hidden','true'); resetForm(); }
$('#btnClose').onclick = closeModal;
$('#btnCancel').onclick = closeModal;
modal.addEventListener('click', e=>{ if(e.target===modal) closeModal(); });
/* ===== Render ===== */
function refreshStats(){
    $('#st-total').textContent = arrayData.length;
    $('#st-logo').textContent  = arrayData.filter(w=>w.role==='admin').length;
    $('#st-adv').textContent   = arrayData.filter(w=>w.role==='user').length;
    $('#st-sm').textContent    = arrayData.filter(w=>w.role==='social').length;
  }
  
function resetForm(){
    $('#frm').reset();
    $('#btnDelete').style.display='none';
    $('#dlgTitle').textContent='إضافة مستخدم ';
   }
$('#btnAddTop').onclick = ()=>{
   let boxupdata=document.getElementById("boxupdata");
   boxupdata.style.display='none';
   let b=document.querySelector(".btnevent");
   b.style.display='inline-block';
    resetForm(); openModal();};
// function add user new 
//let btnSave=document.getElementById("btnsava");
let from=document.getElementById("frm");
from.addEventListener("submit",function(){
    let name=document.getElementById("name").value;
    let email=document.getElementById("email").value;
    let pass=document.getElementById("pass").value;
    let role=document.getElementById("f-cat").value;
    fetch("./incldes/insertUser.php",{
        method:'POST',
        headers:{"Content-Type":"application/x-www-form-urlencoded"},
        body:JSON.stringify({
            name:name,
            email:email,
            pass:pass,
            role:role,
            action:from.name
        })
    }).then(res => res.json())
    .then(data =>{
        let toasts=document.getElementById("toasts");
        toasts.innerHTML='';
            if(data.success){
                toast(data.success);
                $('#frm').reset();
            }else{
                    toast(data.errors,'danger');
                   
}
    })
    .catch(ero => console.error(ero));

});


function showtabal(){
    const q = ($('#q').value).trim().toLowerCase();
    const cat = $('#filter').value;
    const sort = $('#sort').value;
    let data=[...arrayData];
    if(cat!=='all') data = data.filter(w=>w.role===cat);
    if(q) data = data.filter(w => (w.name).toLowerCase().includes(q));
    data.sort((a,b)=>{
      if(sort==='latest') return new Date(b.created_at)-new Date(a.created_at);
      if(sort==='oldest') return new Date(a.created_at)-new Date(b.created_at);
      if(sort==='az') return a.name.localeCompare(b.name,'ar');
      if(sort==='za') return b.name.localeCompare(a.name,'ar');
      return 0;
    });
   
    let tbody=document.getElementById("tbody");
   tbody.innerHTML='';
   let table='';
for(let i =0;i < data.length;i++){
table+=
`<tr  class="row">
<td >${data[i].id}</td>
 <td >${data[i].name}</td>
  <td>${data[i].email}</td>
 <td>${data[i].password}</td>
 <td>${data[i].role}</td>
 <td> ${data[i].created_at}</td>
    <td>
   <div class="actions">
 <span >
 <button class="btn" name="update" onclick="Eidtuser(${data[i].id});" id="up">update</button></span>
 <span >
 <button class="btn" name="deletuser" onclick="Deletebtn(${data[i].id});">del</button>
 </span>
  </div>
 </td>
</tr>`;
tbody.innerHTML=table;
}
}
 // set updata to server
 from.addEventListener("submit",function(e){
    e.preventDefault();
    let iduser=document.getElementById("iduser").value;
    let name=document.getElementById("name").value;
    let email=document.getElementById("email").value;
    let pass=document.getElementById("pass").value;
    let role=document.getElementById("f-cat").value;
    fetch("./incldes/updataUser.php",{
        method:'POST',
        headers:{"Content-Type":"application/x-www-form-urlencoded"},
        body:JSON.stringify({
            iduser:iduser,
            name:name,
            email:email,
            pass:pass,
            role:role,
            action:from.name
        }) 
    }).then(res => res.json())
    .then(data =>{
        let toasts=document.getElementById("toasts");
        toasts.innerHTML='';
            if(data.success){
                toast(data.success);
                $('#frm').reset();
            }else{
                    toast(data.errors,'danger');
                   
}
    })
    .catch(ero => console.error(ero));
 });
 //function edit
function Eidtuser(id){
    $('#dlgTitle').textContent='تعديل مستخدم ';
    $('#btnDelete').style.display='inline-block';
    let b=document.querySelector(".btnevent");
   b.style.display='none';
   let boxupdata=document.getElementById("boxupdata");
   boxupdata.style.display="inline-block";
   const itme=arrayData.find(itme =>itme.id == id);
    if(itme){
        let iduser=document.getElementById("iduser");
        let name=document.getElementById("name");
        let email=document.getElementById("email");
        let pass=document.getElementById("pass");
        let role=document.getElementById("f-cat");
        iduser.value=itme.id;
        name.value=itme.name;
        email.value=itme.email;
        pass.value=itme.password;
        role.value=itme.role;
    }
    openModal();
  
}
// button delect
function Deletebtn(id){
    fetch("./incldes/deletUser.php",{
        method:"POST",
        headers:{"Content-Type":"application/x-www-form-urlencoded"},
        body:`action=delet &idDelet=${id}`
    })
    .then(resdelet => resdelet.json())
    .then(data =>{
        let boxMasg=document.getElementById("boxMasg");
if(data.success){
    boxMasg.innerHTML=`<div class="massge" id="massge">${data.success}</div>`;
setInterval(()=>{
location.reload();
},1000);
}else{
    boxMasg.innerHTML=`<div class="massge erorr" id="massge">${data.errors}</div>`;
    setInterval(()=>{
       location.reload();
        },1000);
}
    }) .catch(er=>console.error("ERROR:",er));
}
['q','filter','sort'].forEach(id=>$( '#'+id ).addEventListener('input', showtabal));
fetchData(()=>{
    showtabal();
    refreshStats();
})