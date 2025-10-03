<?php 
session_start();
$role=$_SESSION['user']['role'];
if(!isset($_SESSION['user'])){
    header("Location: login.php");
    exit;
}else{ 
    if($role == 'ContentCreator'){ 
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">    
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>لوحة التحكم</title>
  <link rel="stylesheet" href="./css/contet.css">
  <style>
    :root{
    --bg:#f4f6fb; --panel:#ffffff; --text:#0f172a; --muted:#6b7280; --brand:#2563eb;
    --brand-weak:#e0e7ff; --line:#e5e7eb; --danger:#ef4444; --success:#22c55e;
    --shadow:0 6px 20px rgba(15,23,42,.07);
    --radius:14px;
  }
    .textarea{
      width: 100%;
      resize:none;
      min-height:110px; 
    }
    .select2{
       width: 100%;
      padding:10px;border:1px solid var(--line);border-radius:var(--radius);outline:none;
    }
    .selectcat{
      padding:10px;border:1px solid var(--line);border-radius:var(--radius);outline:none;
    }

     .tab{
         display:block;
    }
    .gallery .boxgal{
    width:100%;
    padding: 4px;
    height:auto;object-fit:cover;border-radius:12px;box-shadow:var(--shadow);
   max-height: 460px;
    position: relative;
    font-weight: 600;
    font-size: .9rem;
  }
  .desc{
    padding-right:10px;
     
  }
  .boxgal.action{
    height:100%;
   border:1px black solid;
    padding: 3px;
    padding-top: 15px;
    display:flex;justify-content:space-between;align-items:center;
  
  }
  
  .cat{
     display:flex;justify-content:space-between;align-items:center;
     padding:  0  5px;
  }
  .gallery p{
    width: 180px;
    height:50px;
    padding-left:4px;
     word-wrap: break-word;
    -webkit-box-orient:vertical;
    overflow:hidden;
    text-overflow:ellipsis;
  }
  .Tcat{
display:inline-block;
padding:4px 8px;
border-radius:999px;
background:hsla(222, 46%, 38%, 0.48);color:#1e3a8a;font-size:12px;}

  .massge{
     display:grid;gap:10px;
     z-index:2000;
    background:hsla(138, 54%, 48%, 0.48);
    color:#fff;
    padding:5px 100px;
    border-radius:12px;
  }
  .error{
     display:grid;gap:10px;
     z-index:2000;
    background:hsla(7, 100%, 50%, 0.75);
    color:#fff;
    padding:5px 100px;
    border-radius:12px;
  }
  .massgel{
    position:fixed;
    left:20px; 
    top:195px;
    margin-left:100px;
     display:grid;gap:10px;
     z-index:2000;
    background:#111827;
    color:#fff;
    padding:5px 100px;
    border-radius:12px;
    box-shadow:var(--shadow);opacity:.98;
    background:var(--success)
  }
  .massgel.erorrs{
    background:red;
  }
  .sidebar .box{
      position: fixed;
    }
  </style>
</head>
<script>    // لكي لايعيد ارسال النموذج مره اخرا 
  if(window.history.replaceState){
    window.history.replaceState(null,null,window.location.href);
  }

 </script>
<body>
  <!-- Sidebar -->
  <div class="sidebar">
    <div class="box">
 <div class="logo">
      <img src="../image/logo.png" alt="شعار">
    </div>
     <div class="welcome">
      مرحباً، <br> <?php echo $_SESSION['user']['name']; ?>
    </div>
    <ul class="menu">
         <li class="active">ادارة الصور</li>
         <a href="#gallery"><li>معرض الصور</li></a>
         <li id="btnupandsav"> اضافة جديد</li>
       <a href="ContentCreator.php"><li>إدارة الحساب</li></a>
      <li><a href="logout.php">تسجيل الخروج</a></li>
    </ul>
    </div>
  </div>

  <!-- Main Content -->
  <div class="main">
    <!-- رفع الصور -->
     <center>
     <div class="msgBox" id="msgBox">
         <?php 
         if(isset($_SESSION['masinsert'])){
echo '<div id="massge" class="massge">'.$_SESSION['masinsert'].' </div>';
 unset($_SESSION['masinsert']); 
         }
         
         ?>
         
     
   
<?php
if(isset($_SESSION['error'])){
  if(!empty($_SESSION['error'])){
    echo' <div id="error" class="error">'.$_SESSION['error'].' </div> ';
 unset($_SESSION['error']); 
  }
  
}
?>
    
    </center>
    <div class="boxMasg" id="boxMasg">

    </div>
    <div id="upload" class="card tab" >
      <h3 id="h-title">رفع صورة جديدة </h3>
      
      <form action="./inc/uplodimgCont.php" method="post" enctype="multipart/form-data" class="form" id="myform">
      <input type="hidden" name="idimg" id="idpro">    
      <input id="title" name="title" class="input" placeholder="عنوان الصورة" required maxlength="255" />
          <div  class="selectcat">
          <label>وصف العمل</label>
          <textarea id="desc" name="desc" class="textarea" required></textarea>
        </div>
        <div  class="selectcat">
          <label>تصنيف</label>
          <select id="f-cat" class="select2" name="cat" required>
            
          </select>
        </div>
       <input type="file" name="image" id="imglink"  class="input" accept="image/*">
      <div>
         <button type="submit" class="btn" name="update" id="btnsend"  style="display:none" >تعديل  </button>
       <button type="submit" class="btn" id="savaimg" name="Savaimg">حفظ </button>
        <button type="reset" class="btn danger" id="btnDelete">الغاء</button> 
      </div>
      
      </form>
    </div>
    <!-- معرض الصور   -->
    <div id="gallery" class="card tab" >
      <h3>معرض الصور</h3>
      <div class="gallery" id="galleryBox">
<!---->
      
<!---->
       
      </div>
    </div>
  </div>
<!---->

  <script src="./js/contets.js"></script>

</body>
</html>
<?php 
    }else{
         header('Location: index.php');
    }
}?>
