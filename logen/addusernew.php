<?php 
if(isset($_POST['submit'])){ //   فلترة البيانات 
    include './../incude/db.php';// عملة تستدعي ملف الاتصال بي قاعدة البيانات
       $name=filter_var($_POST['name'],FILTER_SANITIZE_STRING); //عمل فلترة لبيانات لكي لايحدث خطاء 
       $password=filter_var($_POST['password'],FILTER_SANITIZE_STRING);
       $email=filter_var($_POST['email'],FILTER_SANITIZE_EMAIL);
       $errors=[];   // لاتخزين الاخطاء
       // valiterdate name
       if(empty($name)){   
           $errors[]="يجب كتابة الاسم";
       }elseif(strlen($name)>60){
           $errors[]="يجب ان لايكون الاسم اكبر من 60 حرف ";
       }
       // validate email
       if(empty($email)){
        $errors[]="يجب كتابة البريد الاكترونى";
       }elseif(filter_var($email,FILTER_VALIDATE_EMAIL)==false){
        $errors[]="البريد الاكترونى غير صالح";
       }
       $stm="SELECT email FROM users WHERE email ='$email'";
       $q=$conn->prepare($stm);
       $q->execute();
       $data=$q->fetch();
    
       if($data){ // شرط ان لايكون البريد مكرر 
         $errors[]="البريد الاكترونى موجود بالفعل";
       }
    
    
       // validate password
       if(empty($password)){
            $errors[]="يجب كتابة  كلمة المرور ";
       }elseif(strlen($password)<6){
        $errors[]="يجب ان لايكون كلمة المرور  اقل  من 6 حرف ";
    }
       // insert or errros 
       if(empty($errors)){
          // echo "insert db";
          $password=password_hash($password,PASSWORD_DEFAULT); // لتشفير كلمة المرور 
          $stm="INSERT INTO users (name,email,password,role) VALUES ('$name','$email','$password','user')";
          $conn->prepare($stm)->execute();
         echo "تم الاضافة";
        
         $_POST['name']='';
       $_POST['email']='';
    
       $_SESSION['user']=[
         "name"=>$name,
         "email"=>$email,
       ];
      
    
          //header('location:profile.php?n=1');
        
       }
    }
    
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>انشاء  بحساب جديد</title>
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
        <h2>التسجيل</h2>
        <form id="register-form" action="addusernew.php" method='post'>
            <div class="form-group">
                <label for="name">الاسم</label>
                <input type="text" id="name" name="name" required>
            </div>
            <div class="form-group">
                <label for="email">البريد الإلكتروني</label>
                <input type="email" id="email" name="email" required>
            </div>
            <div class="form-group">
                <label for="password">كلمة المرور</label>
                <input type="password" id="password" name="password" required>
            </div>
            <button type="submit"  name="submit" value ="submit">تسجيل</button>
        </form>
        <center>
        <p>لديك حساب؟ <a href="index.php">سجل دخول</a></p>
        </center>
        
    </div>
   
</body>
</html>

