<?php
session_start();
$email=$_SESSION['user']['email'];
require "./inc/db.php";
$stmt=$conn->prepare("SELECT * FROM users WHERE email =?");
$stmt->bind_param("s",$email);
$stmt->execute();
$result=$stmt->get_result();
if($result->num_rows > 0){
    $row=$result->fetch_assoc();
    $id=$row['id'];
    $name=$row['name'];
    $email=$row['email'];
}
$erorrs=[];
if($_SERVER['REQUEST_METHOD'] === "POST"){
if(isset($_POST['updata'])){
$id_u=(int)$_POST['idu'];
//echo $id_u;
$name_u= mysqli_real_escape_string($conn,$_POST['name']);
$email_u=mysqli_real_escape_string($conn,$_POST['email']);
$pass_u=filter_var($_POST['password'],FILTER_SANITIZE_STRING);

if(empty($name_u)){
    $erorrs[]='يجب ادخال الاسم مطلوب ';
    }
    if(empty($pass_u)){
    $erorrs[]= 'يجب ادخال كلمة سر ';
    }
    if(empty($email_u)){
    $erorrs[]='يجب ادخال البريد الاكتروني ';
    }elseif(!filter_var($email_u, FILTER_VALIDATE_EMAIL)){
    $erorrs[]='يجب ادخال بريد صحيح';
    }
    //
    if(empty($errors)){
        $pass_hash=password_hash($pass_u,PASSWORD_DEFAULT);
        $updata="UPDATE users SET name=?,email=?,password=? WHERE id=?";
        $stmt=mysqli_prepare($conn,$updata);
        mysqli_stmt_bind_param($stmt,"sssi",$name_u,$email_u,$pass_hash,$id_u);
        if(mysqli_stmt_execute($stmt)){
        if(mysqli_stmt_affected_rows($stmt)){
        $_SESSION['success']='تم التعديل ';
        header("Location:index.php");
        exit;
        }
        }
    }
   
   
        mysqli_close($conn);
        
//
}}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>  تعديل حساب </title>
    <link rel="stylesheet" href="./css/style.css">
</head>
<script>    // لكي لايعيد ارسال النموذج مره اخرا 
  if(window.history.replaceState){
    window.history.replaceState(null,null,window.location.href);
  }

 </script>
<body>
<div class="container">
        <center>
            <div class="img">
                <img src="../image/logo.png" alt="">
            </div>
        </center>
        <h2>تسجيل الدخول</h2>
        <form id="login-form"  method='POST'>
            <?php 
             if(isset($errors)){
                if(!empty($errors)){
                    foreach($errors as $msg){
                        echo $msg;
                        exit;
                    }
                }
            }
            ?>
        <div class="form-group">
            <input type="hidden" name="idu" value="<?php  echo $id;?>">
                <label for="name">الاسم </label>
                <input type="text" id="name" name="name" value="<?php echo $name ;?>" autocomplete="off" required>
            </div>
            <div class="form-group">
                <label for="email">البريد الإلكتروني</label>
                <input type="text" id="email" name="email" autocomplete="off" required>
            </div>
            <div class="form-group">
                <label for="password">كلمة المرور</label>
                <input type="password" id="password" name="password" autocomplete="off"  required>
            </div>
            <button type="submit" name="updata">تعديل</button>
        </form>
       
    </div>
</body>
</html>