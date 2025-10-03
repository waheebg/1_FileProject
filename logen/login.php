<?php 
session_start();
if(isset($_SESSION['user'])){     // شرط اذا كان المستخدم موجود ينقله الى الصفحة تم التسجيل 
    header('location:../index.php');
  exit();
}
//session_unset(); 
require "./../incude/db.php";
$errors=[];
if($_SERVER['REQUEST_METHOD'] === "POST"){
    if(isset($_POST['submit'])){
 $email=mysqli_real_escape_string($conn,$_POST['email']);
 $password=$_POST['password'];
 // validate email
 if(empty($email)){
    $errors[]="يجب كتابة البريد الاكترونى";
   }
   // validate password
   if(empty($password)){
        $errors[]="يجب كتابة  كلمة المرور ";
   }
$stmt=$conn->prepare("SELECT * FROM users WHERE email =?");
$stmt->bind_param("s",$email);
$stmt->execute();
$result=$stmt->get_result();
if($result->num_rows >0){
$row=$result->fetch_assoc();
$pass=$row['password'];
//echo $pass;
if(password_verify($password,$pass)){
   // $_SESSION['user']=$row['name'];
    //$_SESSION['useremail']=$row['email'];
    $_SESSION['user']=[
        "id"=>$row['id'],
        "name"=>$row['name'],
        "email"=>$row['email'],
        "role"=>$row['role'],
      ];
     
        header('location:res.php');
        exit;
      
}else{
    echo 'كلمة المرور غير صحيحة ';
}
}else{
    echo 'المستخدم غير موجود ';
}
    }
}
mysqli_close($conn);
/*


*/
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تسجيل الدخول</title>
    <link rel="stylesheet" href="./css/style.css">
    <style>
        .container {
  width: 50%;
  max-width: 1200px;
  margin: 20px auto;
}
    </style>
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
        <form id="login-form"  method='post'>
            <center>
        <?php     //  كود الذي يعرض ريسالة الخطاء
        if(isset($errors)){
            if(!empty($errors)){
                foreach($errors as $msg){
                    echo $msg . "<br>";
                }
            }
        }
    ?></center>
            <div class="form-group">
                <label for="email">البريد الإلكتروني</label>
                <input type="text" id="email" name="email" autocomplete="off" required>
            </div>
            <div class="form-group">
                <label for="password">كلمة المرور</label>
                <input type="password" id="password" name="password" autocomplete="off"  required>
            </div>
            <button type="submit" name="submit">دخول</button>
        </form>
        <center>
        <p>ليس لديك حساب؟ <a href="addusernew.php">سجل هنا</a></p>
        </center>
       
    </div>
    
</body>
</html>
