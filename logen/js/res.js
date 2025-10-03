let btnupdata=document.getElementById("btnupdata");
let myfrm=document.getElementById("frm");
let name=document.getElementById("name");
let email=document.getElementById("email");
let pass=document.getElementById("pass");
let iduser=document.getElementById("iduser");

// opne model
function opneModel(){
    document.getElementById("modal").style.display="flex";
}
btnupdata.addEventListener("click",function(){
    opneModel();
});