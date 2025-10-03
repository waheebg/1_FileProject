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
      <li class="active" onclick="showTab('account')">إدارة الحساب</li>
      <a href="gallery.php"><li>ادارة  الصور</li></a>
      <li><a href="logout.php">تسجيل الخروج</a></li>
    </ul>
    </div>
   
  </div>

  <!-- Main Content -->
  <div class="main">
    <div class="boxMasg" id="boxMasg">

    </div>
    <!-- إدارة الحساب -->
    <div id="account" class="card tab">
      <h3>تعديل الحساب</h3>
      <form id="myfromupdata" class="form">
        <input type="hidden" name="idusers" id="idusers" value="<?php echo $_SESSION['user']['id']; ?>">
        <input type="text" name="name" id="name" class="input" placeholder="الاسم الجديد" value="<?php echo $_SESSION['user']['name']; ?>" required>
        <input type="email" name="email" id="email" class="input" placeholder="البريد الالكتروني" value="<?php echo $_SESSION['user']['email']; ?>" required>
        <input type="password" name="password" id="password" class="input" placeholder="كلمة المرور الجديدة (اختياري)">
        <button type="submit" class="btn" name="updatauser">حفظ التغييرات</button>
      </form>
    </div>

   

    <!-- معرض الصور   -->
    
  </div>
  <script src="./js/contetApps.js"></script>
</body>
</html>
<?php 
    }else{
         header('Location: index.php');
    }
}?>
