<?php 
session_start();
$role=$_SESSION['user']['role'];
if(!isset($_SESSION['user'])){
    header('Location: index.php');
    exit;
}else{ 
    if($role == 'user'){
?>
<!DOCTYPE html>
<html lang="en">    
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/styleAssocs.css">
    <title>ادارة الحساب</title>
    
</head>
<body>
    <div class="navbar">  
        <div class="container">
            <ul>
 <li><a href="../index.php" class="active">الصفحة الرئسية </a></li><li>
  <a href="updataA.php" class="nav-item"> تعديل الحساب  </a></li><li><a href="../index.php" class="nav-item"> معرض الصور  </a></li><li><a href="" class="nav-item" id="madia">المدونة </a></li><li><a href="logout.php" class="nav-item">تسجيل الخروج</a></li>
            </ul>
        </div>
    </div><br><br>
<h1><p>مرحبا بك <?php echo $_SESSION['user']['name']; ?></p></h1>
    <center>
    <div class="hero-section">
        <img src="../image/logo.png" alt="">
    </div>
    </center>
   <script>
    let madia=document.getElementById("madia");
    madia.addEventListener("click",function(){
alert("سيتم اضافتة قريبا");
});
   </script>
</body>
</html>
<?php   
    }else if($role == 'admin'){
        header('location:../admin/');
        //exit();
    }else if($role == 'ContentCreator'){
        header('location:ContentCreator.php');
    }else{
        header('Location: ../index.php');
    }
    exit();
}

?>