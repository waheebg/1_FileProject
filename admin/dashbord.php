  <?php
session_start();
$role=$_SESSION['user']['role'];
if(!isset($_SESSION['user'])){
  header('location:../index.php');
  exit;
}else if($role == 'admin'){ 
?>
<!doctype html>
<html lang="ar" dir="rtl">
<head>
<meta charset="utf-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>لوحة إدارة أعمال مصمم جرافيك</title>
<link rel="stylesheet" href="./css/style.css">
<style>
  #boxbtn{
    padding: 3px;
  }
  #f-image{
    opacity: 0;
  }
  #prevImg{
    width: 150px;
    
  }
  .imglo{
    width: 150px;
}
.logo{
    height: 100px;
}
.massge{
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
  .massge.erorr{
    background:red;
  }
</style>
</head>
<script>    // لكي لايعيد ارسال النموذج مره اخرا 
  if(window.history.replaceState){
    window.history.replaceState(null,null,window.location.href);
  }

 </script>
<body>
<div class="layout">
  <!-- Sidebar -->
  <aside class="sidebar">
    <div class="logo">
    <img class="imglo" src="../image/logo.png" alt="">
    </div>
    <div>
      <h3><?php echo $_SESSION['user']['name']; ?></h3>
    </div>
    <nav class="nav">
      <a href="./dashbord.php" class="active" id="nav-manage">إدارة الأعمال</a>
      <div class="sep">
      </div>
      <a href="../index.php">الرئيسية لاموقع</a>
      <a href="./condept.php">الاقسام </a>
      <a href="./controluser.php">المستخدمين</a>
      <a href="#">الإعدادات</a>
      <a href="../logen/index.php">تسجيل الخروج</a>
    </nav>
  </aside>

  <!-- Main -->
  <main class="main">
    <!-- masseg error delet-->
 <div id="boxMasg"></div>
 <?php
 
 ?>
<div id="error">
<?php/* 
if(isset($_SESSION['error'])){
  if(!empty($_SESSION['error'])){
    echo $_SESSION['error'];
 unset($_SESSION['error']); 
  }
  
}*/
?>
</div>
<div id="masg">
<?php 

if(isset($_SESSION['masinsert'])){
  if(!empty($_SESSION['masinsert'])){
    echo $_SESSION['masinsert'];
    unset($_SESSION['masinsert']); 
  }
}
?>
</div>

    <!-- Topbar -->
    <div class="topbar">
      <div class="search"><input id="q" type="search" placeholder="ابحث عن عمل..." /></div>
      <button class="btn" id="btnAddTop">إضافة عمل</button>
    </div>

    <!-- Stats -->
    <section class="stats">
      <div class="card stat"><div class="t">إجمالي الأعمال</div><div class="k" id="st-total">0</div></div>
      <div class="card stat"><div class="t">شعارات</div><div class="k" id="st-logo">0</div></div>
      <div class="card stat"><div class="t">إعلانات</div><div class="k" id="st-adv">0</div></div>
      <div class="card stat"><div class="t">سوشيال ميديا</div><div class="k" id="st-sm">0</div></div>
    </section>

    <!-- Controls
     <option value="all">كل التصنيفات</option>
        <option value="شعار">شعار</option>
        <option value="إعلان">إعلان</option>
        <option value="سوشيال ميديا">سوشيال ميديا</option> 
         <select id="filter" class="select">
      <option value="all">كل التصنيفات</option>
         <option value="dataArray[i].deptname"> ${dataArray[i].deptname}</option> 
      </select> 
    -->
    <div class="controls" id="boxselect">
    <select id="filter" class="select">
      <option value="all">كل التصنيفات</option>
      </select> 
     
      <select id="sort" class="select">
        <option value="latest">الأحدث</option>
        <option value="oldest">الأقدم</option>
        <option value="az">أ-ي (عنوان)</option>
        <option value="za">ي-أ (عنوان)</option>
      </select>
      <input id="quick" type="text" placeholder="بحث سريع..." />
      

    </div>
    <!-- Grid -->
    <section id="grid" class="grid"></section>
  </main>
</div>

<!-- Modal Add/Edit -->
<div id="modal" class="modal" aria-hidden="true">
  <div class="dialog" role="dialog" aria-modal="true">
    <div class="hd">
      <div id="dlgTitle" style="font-weight:800">إضافة/تعديل عمل</div>
      <button class="btn muted" id="btnClose">إغلاق</button>
    </div>
    <div class="ct">
      <form id="frm" class="form" action="./incldes/insertpro.php"  method="post"  enctype="multipart/form-data">
        <div class="full">
          <label>عنوان العمل</label>
          <input type="hidden" name="idimg" id="idimag">
          <input id="f-title" name="title" class="input" required maxlength="255" />
        </div>
        <div class="full">
          <label>وصف العمل</label>
          <textarea id="f-desc" name="desc" class="textarea" required></textarea>
        </div>
        <div>
          <label>تصنيف</label>
          <select id="f-cat" class="select2" name="cat" required>
           
          </select>
          <?php 
          /*
           <option value="شعار">شعار</option>
            <option value="إعلان">إعلان</option>
            <option value="سوشيال ميديا">سوشيال ميديا</option>
          */
          ?>
        </div>
        <div class="full">
          <label>صورة العمل</label>
          <div id="uploader" class="uploader">
            اسحب الصورة هنا أو <label id="boxbtn" style="text-decoration:underline;cursor:pointer">
                <input id="f-image" type="file" name="image" accept="image/*" >اختر ملف</label>
                <div id="preview" class="preview" style="display:none">
              <img id="prevImg" alt="">
              <div>
          </div>
        </div>
        <div class="ft">
           <button class="btn danger" id="btnDelete" style="display:none">حذف</button>
      <div style="display:flex;gap:8px;margin-inline-start:auto">
        <button class="btn muted" id="btnCancel">إلغاء</button>
        <button class="btn" typy="submit" name="btnSave" id="btnSave">حفظ</button>
      </div>
    </div>
      </form>
      
    </div>
  </div>
</div>

<!-- Toasts -->
<div class="toasts" id="toasts">

</div>

<script src="./js/wdashbords.js"></script>

</body>
</html>
<?php
}elseif($role == 'user'){
  header('location:../index.php');
  //exit;
}else{
  header('location:../index.php');
  exit();
}

?>