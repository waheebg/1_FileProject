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
    #upload{
        display:block;
    }
    .tab{
         display:block;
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
    <div class="logo">
      <img src="../image/logo.png" alt="شعار">
    </div>
    <div class="welcome">
      مرحباً، <br> <?php echo $_SESSION['user']['name']; ?>
    </div>
    <ul class="menu">
      <li class="active">إضافة الصور</li>
      <a href="ContentCreator.php"><li>الرئيسية</li></a>
      <li><a href="logout.php">تسجيل الخروج</a></li>
    </ul>
  </div>

  <!-- Main Content -->
  <div class="main">
    <!-- رفع الصور -->
    <div id="upload" class="card tab" >
      <h3>رفع صورة جديدة </h3>
      <center><div id="boxMsg">
         <?php echo $_SESSION['masinsert'];
          unset($_SESSION['masinsert']); 
         ?>
         
      </div></center>
      <form action="./inc/uplodimgCont.php" method="post" enctype="multipart/form-data" class="form">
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
       <input type="file" name="image"  class="input" accept="image/*" required>
        <button type="submit" class="btn" name="Savaimg">حفظ </button>
      </form>
    </div>

    <!-- معرض الصور   -->
  
  </div>
</body>
</html>
<?php 
    }else{
         header('Location: index.php');
    }
}?>
