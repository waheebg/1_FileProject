let dataGrip=[];
function showTab(tab){
      document.querySelectorAll(".tab").forEach(t=>t.style.display="none");
      document.getElementById(tab).style.display="block";
      document.querySelectorAll(".menu li").forEach(li=>li.classList.remove("active"));
      event.target.classList.add("active");
    }
function fetchDataGrip(callback){
    fetch("./inc/selectimg.php")
  .then(resx=> resx.json())
  .then(data=>{
  dataGrip=data;
  callback();
  //console.log(works);
  }).catch(error => console.error("ERROR", error));
}
window.onpageshow=function(event){
  if(event.persisted){
    document.getElementById("myform").reset();
  }
}
let msg=document.getElementById("massge");
setTimeout(function(){
msg.style.display="none";
},2000);
//error
let dataArray=[];
function DeptData(callback){
  fetch("./inc/seldept.php")
  .then(resx=> resx.json())
  .then(data=>{
  dataArray=data;
  callback();
  //console.log(works);
  }).catch(error => console.error("ERROR", error));}
  DeptData(()=>{
   let fcat=document.getElementById("f-cat");
   for(let i = 0 ; i < dataArray.length;i++){ 
   fcat.innerHTML+=
   `<option value="${dataArray[i].deptname}"> ${dataArray[i].deptname}</option>`;
   }
  });
// show grip img
function showGrid(){
  let list=[...dataGrip];
let galleryBox=document.getElementById("galleryBox");
let grip='';
for(let i = 0 ;i < list.length;i++){
  grip+=
  ` <div class="boxgal">
        <img src='../${list[i].path}' alt='photo'>
        <div class="desc">
         <div><br> <h3>${list[i].title} </h3></div>
        <p>${list[i].description}</p><br>
        <div class="cat"> <span class="Tcat">الفئة </span><span>${list[i].classl}</span></div><br>
        </div> 
        <div class="cat"><span class="Tcat">مرسل الصورة</span><span>${list[i].user_name} </span></div>
        <br><div class="action">
            <button class="btn" onclick="Eidt(${list[i].id});">تعديل </button>
            <button class="btn" onclick="Deleteproject(${list[i].id});">حذف</button>
        </div>
       </div>`;
}
galleryBox.innerHTML=grip;
}
//reload document
let btnupandsav =document.getElementById('btnupandsav');
btnupandsav.addEventListener("click",function(e){
e.preventDefault();
document.location.reload();
});
 // function updata Eidet
 function Eidt(id){
  let data=[...dataGrip];
   window.scrollTo({top:0,behavior:'smooth'});
   let fro =document.querySelector(".form");
  fro.action="./inc/upDatapro.php";
  let htitle=document.getElementById("h-title");
  htitle.textContent="تعديل عمل";
  let btnsend=document.getElementById("btnsend");
  btnsend.style.display="inline-block";
  let saveimg=document.getElementById("savaimg");
  saveimg.style.display='none';
   let idpro=document.getElementById("idpro");
  let title=document.getElementById("title");
let desc=document.getElementById("desc");
let cat=document.getElementById("f-cat");
 const itme=data.find(itme=>itme.id == id);
  if(itme){
//console.log(itme.title);
idpro.value=itme.id;
title.value=itme.title;
desc.value=itme.description;
cat.value=itme.classl;
  }
 }
 // Delete project
 function Deleteproject(id){
  let project=[...dataGrip];
const D=project.find(D=>D.id==id);
if(D){
fetch("./inc/Deletpro.php",{
  method:'POST',
  headers:{"Content-Type":"application/x-www-form-urlencoded"},
body:`Deletebtnpro=${D.id}`
}).then(res =>res.json())
.then(data=>{
 let boxMasg=document.getElementById("boxMasg");
  if(data.success){
      boxMasg.innerHTML=`<div class="massgel" id="massgel">${data.success}</div>`;
      setInterval(()=>{
        document.location.reload();
      },1000);
  }else{
      boxMasg.innerHTML=`<div class="massgel erorrs" id="massgel">${data.errors}</div>`;
  }
}).catch(er => {console.error(er)});
}

 }
fetchDataGrip(()=>{
  showGrid();
});