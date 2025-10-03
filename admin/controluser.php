<?php
session_start();
if(!isset($_SESSION['user'])){
  header('location:../index.php');
  exit;
}else{ 
  if(isset($_SESSION['user']['role']) == 'admin'){
?>
<!doctype html>
<html lang="ar" dir="rtl">
<head>
  <meta charset=UTF-8/>
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>لوحة إدارة أعمال مصمم جرافيك</title>
<link rel="stylesheet" href="./css/conusers.css">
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
  
:root {
    --main-color: #22BAA0;
    --color-dark: #34425A;
    --text-grey: #B0B0B0;
}

.table-responsive {
    width: 100%;
    overflow: auto;
}

table {
    border-collapse: collapse;
}

table thead tr {
    background: #e9edf2;
}

table thead th {
    padding: 1rem 0rem;
    text-align: center;
    color: #444;
    font-size: .9rem;
}

table thead th:first-child {
    padding-left: 1rem;
}

table tbody td {
    padding: 1rem 0rem;
    color: #444;
   
}

table tbody td:first-child {
    padding-left: 1rem;
    color: var(--main-color);
    font-weight: 600;
    font-size: .9rem;
}

table tbody tr {
    border-bottom: 1px solid #dee2e8;
}
.img{
    width: 150px;
}
.logo{
    height: 100px;
}
.btnevent{
  padding:12px 16px;border-radius:12px;background:var(--brand);color:#fff;font-weight:600;box-shadow:var(--shadow)
}

  .toasts{position:fixed;left:20px;bottom:20px;display:grid;gap:10px;z-index:2000}
  .toast{
    background:#111827;color:#fff;
    padding:12px 14px;border-radius:12px;box-shadow:var(--shadow);opacity:.98
  }
  .toast.success{background:var(--success)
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
  table {
  width: 100%;
  border-collapse: collapse;
  background-color: white;
  margin-bottom: 3px;
}

table th, table td {
  border: 1px solid #ddd;
  padding: 1px 12px;
  text-align: center;
}

table th {
  background-color: var(--primary-color);
  color: white;
}

/* ميديا كويري لجعل التصميم متجاوب */
@media (max-width: 768px) {
  nav ul {
      flex-direction: column;
      align-items: flex-end;
  }}
  /* ===== جدول متجاوب يظل داخل الشاشة ===== */
.table-responsive{
  width: 100%;
  max-width: 100vw;           /* لا يتعدى عرض النافذة */
  overflow-x: auto;          /* يسمح بالتمرير إن لزم داخل الحاوية فقط */
  -webkit-overflow-scrolling: touch;
  background: transparent;
  padding: 6px 0;
}

/* إجبار الجدول أن يملأ الحاوية ويقسم الأعمدة بشكل مرن */
.table-responsive table,
.table.table {
  width: 100%;
  table-layout: fixed;       /* يجعل الأعمدة ثابتة العرض بالنسبة للعرض الكلي */
  border-collapse: collapse;
  font-size: 14px;           /* تصغير بسيط ليظهر الجدول بشكل أفضل */
}

/* خلايا قابلة للانكسار وقطع النص الطويل بدلاً من دفع العرض */
.table-responsive th,
.table-responsive td {
  padding: 8px 10px;         /* تقليل الحشوة حتى لا يزداد العرض */
  text-align: center;
  vertical-align: middle;
  word-break: break-word;    /* يكسر الكلمات الطويلة */
  white-space: normal;       /* السماح بلف النص داخل الخلية */
  overflow: hidden;
}

/* إن أردت أن تظهر البيانات الطويلة مختصرة مع ثلاث نقاط */
.table-responsive td.truncate {
  white-space: nowrap;
  overflow: hidden;
  text-overflow: ellipsis;
}

/* ضبط رؤوس الجدول (اختياري) */
.table-responsive thead th {
  background: rgba(37,99,235,0.12);
  color: #0b2340;
  font-weight: 600;
}

/* أزرار الإجراءات تصغر لتناسب */
.table-responsive .actions .btn {
  padding: 6px 10px;
  font-size: 13px;
}

/* تحسين للهواتف: تكديس وسهولة التمرير */
@media (max-width: 720px){
  .table-responsive th, .table-responsive td { padding: 8px 6px; font-size: 13px; }
  .sidebar { display: none; } /* إن أردت إخفاء الشريط الجانبي على موبايل لعرض الجدول كامل */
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
        <img class="img" src="../image/logo.png" alt="">
    </div>
    <div>
      <h3><?php echo $_SESSION['user']['name']; ?></h3>
    </div>
    <nav class="nav">
      <a href="#" class="active" id="nav-manage">إدارة الامستخدمين </a>
      <div class="sep">
      </div>
      <a href="../index.php">الرئيسية لاموقع</a>
      <a href="./dashbord.php">ادارة الاعمال</a>
      <a href="./admin/dept.php">الاقسام </a>
      <a href="#">الإعدادات</a>
      <a href="../logen/index.php">تسجيل الخروج</a>
    </nav>
  </aside>

  <!-- Main -->
  <main class="main">
<!-- masseg error delet-->
 <div id="boxMasg"></div>

    <!-- Topbar -->
    <div class="topbar">
      <div class="search"><input id="q" type="search" placeholder="ابحث عن عمل..." /></div>
      <button class="btn" id="btnAddTop">إضافة عمل</button>
    </div>

    <!-- Stats -->
    <section class="stats">
      <div class="card stat"><div class="t">إجمالي المستخدمين</div><div class="k" id="st-total">0</div></div>
      <div class="card stat"><div class="t">مدير</div><div class="k" id="st-logo">0</div></div>
      <div class="card stat"><div class="t">مستخدم عادي </div><div class="k" id="st-adv">0</div></div>
      <div class="card stat"><div class="t">اشعارات</div><div class="k" id="st-sm">0</div></div>
    </section>

    <!-- Controls -->
    <div class="controls">
      <select id="filter" class="select">
      <option value="all">الكل</option>
        <option value="admin"> مدير</option>
        <option value="ContentCreator"> منشئ محتوى</option>
        <option value="user">مستخدم عادي </option>
      </select>
      <select id="sort" class="select">
        <option value="latest">الأحدث</option>
        <option value="oldest">الأقدم</option>
        <option value="az">أ-ي (عنوان)</option>
        <option value="za">ي-أ (عنوان)</option>
      </select>
    
    </div>
 
    <!-- table user -->
     <div class="table-responsive">
    <table width="100%" class="table">
<thead>
<tr>
    <th>#</th>
    <th><span class="las la-sort"></span> المستخدم   </th>
    <th><span class="las la-sort"></span>  البريد  </th>
    <th><span class="las la-sort"></span>  كلمة السر  </th>
    <th><span class="las la-sort"></span> نوع المستخدم  </th>
    <th><span class="las la-sort"></span> تاريخ الانضمام </th>
    <th><span class="las la-sort"></span> ACTIONS</th>
    </tr>
</thead>
<tbody id="tbody"> 

</tbody>
</table>          
    </div>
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
      <form id="frm" class="form">
        <span><input type="hidden" name="iduser" id="iduser"></span>
        <div class="full">
          <label> اسم المستخدم </label>
          <input id="name" name="name" class="input" required autocomplete="off" maxlength="35" />
     </div>
     <div class="full">
          <label> البريد الاكتروني </label>
          <input id="email" name="email" class="input" required autocomplete="off" maxlength="35" />
     </div>
     <div class="full">
          <label> كلمة السر  </label>
          <input id="pass" type="password" class="input" required autocomplete="off" maxlength="35" />
     </div>
        <div>
          <label>نوع المستخدم </label>
          <select id="f-cat" class="select2"  required>
            <option value="admin">مدير </option>
            <option value="ContentCreator"> منشئ محتوى</option>
            <option value="user">مستخدم عادي </option>
          </select>
        </div>
        <div class="ft" id="ft"> 
   <button class="btn danger" id="btnDelete" style="display:none">حذف</button>
  <div style="display:flex;gap:8px;margin-inline-start:auto">
    <button class="btn muted" id="btnCancel">إلغاء</button>
    <button class="btnevent"  type="submit" name="btnSava" id="btnsava" >حفظ</button>
    <div id="boxupdata" >
      <button  class="btn"  type="submit" id='btnupdata' name="btnupdata"> تعديل </button>
    </div>
  </div>
</div>
      </form>
     
<!---->
<!-- Toasts -->
<div class="toasts" id="toasts">
</div>
    </div>
  </div>
</div>



<script src="./js/javauser.js"></script>

</body>
</html>
<?php 
 }else{
  header('location:../index.php');
 }
}?>