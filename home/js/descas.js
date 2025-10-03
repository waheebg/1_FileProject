let DataArray=[];
function getDAtefetch(callback){
    fetch("./inc/selectimage.php")
    .then(res=> res.json())
    .then(data=>{
    DataArray=data;
    callback();
    //console.log(works);
    }).catch(error => console.error("ERROR", error));

}
let cat='';
// filtter search title
function searchBox(inputsearch){
  //console.log(inputsearch);
  let list=[...DataArray];
  //let inputsearch =document.getElementById("search").value;
  let gridimg=document.getElementById("gridimg");
  let Box='';
  for(let i = 0 ; i < list.length;i++){
    if(list[i].classl.includes(cat)){
      if(list[i].title.includes(inputsearch)){
        Box+=`<article class="card" tabindex="0" aria-label="وادي الأنهار — طبيعة"onclick="onclickImg(${list[i].id});" >
                  <div class="thumb"><div class="img" aria-hidden="true">
                    <img class="img" src="../${list[i].path}" alt="لاتوجد صورة ">
                  </div></div>
                  <div class="info">
                    <div class="name" title="وادي الأنهار">${list[i].title}</div>
                    <div class="cat">${list[i].classl}</div>
                  </div>
                  <div class="info">${list[i].user_name}
          <div class="cat"> صاحب المنشور </div>
          </div>
                  <div class="info">
                    <div class="cat">${list[i].created_at}</div>
                  </div>
                  <div class="info">
                    <span class="chip"> المشاهدات: <strong> ${list[i].views} </strong></span>
                  </div>
                  
                </article>`;
            }
    }
    
    gridimg.innerHTML=Box;
  }
    
}
// show image in home
function showimg(){
  let params = new URLSearchParams(window.location.search);
  let getid =params.get("idclassl");
  fetch("./inc/update_views.php?id="+getid)
  .then(res=>res.json())
  .then(dat => {
   // console.log(dat.views);
    //console.log(dat.v);
  })
  .catch(error => console.error(error));
  let list = [...DataArray];
 // console.log(getid);
  let Boxphototitle=document.getElementById("BoxphotoTitle");
  let box='';
 // if(dataPro[i].title.includes(value.toLowerCase())){}
 for(let i = 0 ; i < list.length;i++){
  if(list[i].id == getid){
    cat=list[i].classl;
    box=
    `<div class="cover">
        <div class="img" role="img" aria-label="صورة رئيسية للفئة المختارة">
            <img  src="../${list[i].path}" alt="لاتوجد صورة حاليا" id="image">
        </div>
      </div>
      <div class="pad">
        <header>
          <div class="brand">
            <div class="logo" aria-hidden="true"></div>
            <span>معرض الصور</span>
          </div>
          <div class="toolbar">
            <span class="chip">الفئة: <strong id="Dclass">${list[i].classl}</strong></span>
            <span class="chip"> المشاهدات: <strong> ${list[i].views} </strong></span>
          </div>
        </header>
        <h1 id="photo-title" class="title"> ${list[i].title} </h1>
        <p class="subtitle">صورة مميزة ضمن فئة <strong id="Dclass">
        ${list[i].classl}
          </strong>.</p>
        <div class="meta" role="list">
          <div class="item" role="listitem">
            <div class="label">تاريخ ووقت النشر</div>
            <div class="value" id="datepost">${list[i].created_at}</div>
          </div>
          <div class="item" role="listitem">
            <div class="label">نوع الفئة</div>
            <div class="value" id="Dclass"> ${list[i].classl}</div>
          </div>
          <div class="item" role="listitem">
            <div class="label"> رقم الصورة</div>
            <div class="value">${list[i].id} </div>
          </div>
          <div class="item" role="listitem">
            <div class="label"> صاحب الصورة </div>  
            <div class="value">${list[i].user_name}</div>
          </div>
        </div>
        الوصف
        <p class="desc" id="desc">${list[i].description} </p>
        <div class="actions">
          <button class="btn" type="button" ><a href="https://wa.me/734439126">وتس اب </a></button>
         
        </div>
      </div>
      `;
  }
  Boxphototitle.innerHTML=box;
 }  
}

// show dataClass
function showimgtheClass(){
  //const sort = $('#select-sort').value;
  let list=[...DataArray];
let gridimg=document.getElementById("gridimg");
let grid='';
for(let i = 0 ; i < list.length;i++){
if(list[i].classl.includes(cat)){
grid+=
`<article class="card" tabindex="0" aria-label="وادي الأنهار — طبيعة"onclick="onclickImg(${list[i].id});" >
          <div class="thumb"><div class="img" aria-hidden="true">
            <img class="img" src="../${list[i].path}" alt="لاتوجد صورة ">
          </div></div>
          <div class="info">
            <div class="name" title="وادي الأنهار">${list[i].title}</div>
            <div class="cat">${list[i].classl}</div>
          </div>
          <div class="info">${list[i].user_name}
          <div class="cat"> صاحب المنشور </div>
          </div>
          <div class="info">
            <div class="cat">${list[i].created_at}</div>
          </div><span class="chip"> المشاهدات: <strong> ${list[i].views} </strong></span>
        </article>`;
}
gridimg.innerHTML=grid;
}}
// onclick img filePr
function onclickImg(id){
  fetch("./inc/update_views.php?id="+id)
  .then(res=>res.json())
  .then(dat => {
    console.log(dat.views);
    console.log(dat.v);
  })
  .catch(error => console.error(error));
  let list=[...DataArray];
  let Boxphototitle=document.getElementById("BoxphotoTitle");
  let box='';
  let item=list.find(item => item.id == id);
  if(item){
    box=`<div class="cover">
    <div class="img" role="img" aria-label="صورة رئيسية للفئة المختارة">
        <img  src="../${item.path}" alt="لاتوجد صورة حاليا" id="image">
    </div>
  </div>
  <div class="pad">
    <header>
      <div class="brand">
        <div class="logo" aria-hidden="true"></div>
        <span>معرض الصور</span>
      </div>
      <div class="toolbar">
        <span class="chip">الفئة: <strong id="Dclass">${item.classl}</strong></span>
        <span class="chip">عدد الصور: <strong> ${item.views} </strong></span>
      </div>
    </header>
    <h1 id="photo-title" class="title"> ${item.title} </h1>
    <p class="subtitle">صورة مميزة ضمن فئة <strong id="Dclass">
    ${item.classl}
      </strong>.</p>
    <div class="meta" role="list">
      <div class="item" role="listitem">
        <div class="label">تاريخ ووقت النشر</div>
        <div class="value" id="datepost">${item.created_at}</div>
      </div>
      <div class="item" role="listitem">
        <div class="label">نوع الفئة</div>
        <div class="value" id="Dclass"> ${item.classl}</div>
      </div>
      <div class="item" role="listitem">
        <div class="label"> رقم الصورة</div>
        <div class="value">${item.id} </div>
      </div>
      <div class="item" role="listitem">
        <div class="label"> صاحب الصورة </div>  
        <div class="value">اسامة </div>
      </div>
    </div>
    الوصف
    <p class="desc" id="desc">${item.description} </p>
    <div class="actions">
    <a href="tel:+730226681"><button class="btn ghost" type="button">طلب عبر الوتس </button></a>
    </div>
  </div>`;
  }
  Boxphototitle.innerHTML=box;
}
//event search
function searchA(){
  let search =document.getElementById("search");
  search.addEventListener("keyup",function(){
    searchBox(this.value);
  });
}
// event feltter date old or new date 
function filterimg(value){
 if(value === 'oldest'){
  DataArray.sort((a,b) => new Date(a.created_at) - new Date(b.created_at));
  showimgtheClass();
 }else if(value === 'latest'){
  DataArray.sort((a,b) => new Date(b.created_at) - new Date(a.created_at));
  showimgtheClass();
 }else{
  alert("غير متوفر حاليا");
 }
}
// feltter date old or new date 
function filterE(){
  let select=document.getElementById("select-sort");
  select.addEventListener("change",function(){
    filterimg(this.value);
  });
}
// const oldest=list.sort((a,b) => new Date(a.created_at) - new Date(b.created_at));
 //const latest=list.sort((a,b)=> new Date(b.created_at) - new Date(a.created_at));


 
getDAtefetch(()=>{
  showimg();
  showimgtheClass();
  searchA();
  filterE();
    });
