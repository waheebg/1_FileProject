function showTab(tab){
      document.querySelectorAll(".tab").forEach(t=>t.style.display="none");
      document.getElementById(tab).style.display="block";
      document.querySelectorAll(".menu li").forEach(li=>li.classList.remove("active"));
      event.target.classList.add("active");
    }
    let  myfromupdata=document.getElementById("myfromupdata");
    myfromupdata.addEventListener("submit",function(e){
e.preventDefault();
 let idusers=document.getElementById("idusers").value;
let name=document.getElementById("name").value;
let email=document.getElementById("email").value;
let pass=document.getElementById("password").value;
fetch("./inc/updatausers.php",{
        method:'POST',
        headers:{"Content-Type":"application/x-www-form-urlencoded"},
        body:JSON.stringify({
          idusers:idusers,
            name:name,
            email:email,
            pass:pass,
            action:myfromupdata.name
        })
    }).then(resa => resa.json())
    .then(data =>{
        let toasts=document.getElementById("boxMasg");
        toasts.innerHTML='';
            if(data.success){
               toasts.innerHTML= data.success;
                //$('#myfromupdata').reset();
                setTimeout(()=>{
                  toasts.innerHTML='';
                },3000);
            }else{
                    toasts.innerHTML=data.errors;
                     setTimeout(()=>{
                  toasts.innerHTML='';
                },3000);
                   
}
    })
    .catch(ero => console.error(ero));
    });