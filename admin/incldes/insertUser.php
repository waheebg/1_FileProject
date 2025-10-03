<?php 
header("Content-Type: application/json");
//$respons =['success' => false , 'errors' => []];
$data=json_decode(file_get_contents("php://input"),true);
$erorrs=[];
if($_SERVER['REQUEST_METHOD'] == 'POST'){
if(isset($data['action']) == 'btnSave'){
   // echo json_encode(['success' => $_POST['name']]);
   include "db.php";
   $name= mysqli_real_escape_string($conn,$data['name']);
   $email=mysqli_real_escape_string($conn,$data['email']);
   $pass=filter_var($data['pass'],FILTER_SANITIZE_STRING);
   $role=mysqli_real_escape_string($conn,$data['role']);


   if(empty($name)){
       $erorrs[]='يجب ادخال الاسم مطلوب ';
    }
    if(empty($pass)){
      $erorrs[]= 'يجب ادخال كلمة سر ';
     }
     if(empty($role)){
       $erorrs[]="يجب ادخال  نوع المستخدم ";
       }
   if(empty($email)){
      $erorrs[]='يجب ادخال البريد الاكتروني ';
   }elseif(!filter_var($email, FILTER_VALIDATE_EMAIL)){
         $erorrs[]='يجب ادخال بريد صحيح';
          }
          $stm="SELECT email FROM users WHERE email ='$email'";
   $q=$conn->prepare($stm);
   $q->execute();
   $datag=$q->fetch();

   if($datag){ // شرط ان لايكون البريد مكرر 
     $erorrs[]="البريد مستخدم  من قبل ير جاء كتابة بريد اخرى";
   }
    if(!empty($erorrs)){
      echo json_encode(['errors' =>  $erorrs]);
      // echo $erorrs;
      exit;
    }else{
      $pass_hash=password_hash($pass,PASSWORD_DEFAULT);
      $insert="INSERT INTO users (name, email,password,role) VALUES('$name','$email','$pass_hash','$role')";
      if(mysqli_query($conn,$insert)){
          echo json_encode(['success' => 'تم الاضافة بنجاح']);
          exit;
    }
}}
}
mysqli_close($conn);
?>