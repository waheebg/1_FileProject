let listtrind=[];
function fetchtrind(callback){
   fetch("./inc/selectTrind.php")
    .then(res=> res.json())
    .then(data=>{
    listtrind=data;
    //console.log(data);
    callback();
    //console.log(works);
    }).catch(error => console.error("ERROR", error));
}

function tringshow(){
  //console.log(listtrind);
let ttrending=document.getElementById("ttrending");
let ger='';
for(let i = 0 ; i < listtrind.length; i++){
ger+=`
<div class="box_sh">
                    <div class="title">${listtrind[i].title}</div><br>
                    <div class="dbox"><img src="../${listtrind[i].path}" alt=""></div>
                     <div class="price"></div><p> ${listtrind[i].views} <span>view</span></p>    
                    
                </div>          `;
}
ttrending.innerHTML=ger;
}
fetchtrind(()=>{
  tringshow();
});

/*
 <div class="container_sh">
                <div class="box_sh">
                    <div class="title">العاب</div><br>
                    <div class="dbox"><img src="../image/img1.png" alt=""></div>
                     <div class="price"></div><p>200  .<span>view</span></p>    
                     <button type="btn">Buy Now</button>
                </div>
 */