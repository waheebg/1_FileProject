<?php 
header("Content-Type: application/json");
$data=json_decode(file_get_contents("php://input"),true);
$erorrs=[];
if($_SERVER['REQUEST_METHOD'] == 'POST'){
if(isset($data['action']) == 'btnupdata'){
include "db.php";
$iduser=(int)$data['iduser'];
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
if(!empty($erorrs)){
echo json_encode(['errors' =>  $erorrs]);
}else{
    $pass_hash=password_hash($pass,PASSWORD_DEFAULT);
$updata="UPDATE users SET name=?,email=?,password=?,role=? WHERE id=?";
$stmt=mysqli_prepare($conn,$updata);
mysqli_stmt_bind_param($stmt,"ssssi",$name,$email,$pass_hash,$role,$iduser);
if(mysqli_stmt_execute($stmt)){
if(mysqli_stmt_affected_rows($stmt)){
echo json_encode(['success'=> 'تم التعديل بنجاح ']);
exit;
}
} 
}

//
}
}



mysqli_close($conn);
?>