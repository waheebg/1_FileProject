<?php 
header("Content-Type: application/json");
$data=json_decode(file_get_contents("php://input"),true);
$erorrs=[];
include "db.php";
if($_SERVER['REQUEST_METHOD'] == 'POST'){
if(isset($data['action']) == 'updatauser'){
$iduser=(int)$data['idusers'];
$name= mysqli_real_escape_string($conn,$data['name']);
$email=mysqli_real_escape_string($conn,$data['email']);
$pass=filter_var($data['pass'],FILTER_SANITIZE_STRING);
if(empty($name)){
$erorrs[]='يجب ادخال الاسم مطلوب ';
}
if(empty($email)){
$erorrs[]='يجب ادخال البريد الاكتروني ';
}elseif(!filter_var($email, FILTER_VALIDATE_EMAIL)){
$erorrs[]='يجب ادخال بريد صحيح';
}
if(!empty($erorrs)){
echo json_encode(['errors' =>  $erorrs]);
}else{
    if(empty($pass)){
$updata="UPDATE users SET name=?,email=? WHERE id=?";
$stmt=mysqli_prepare($conn,$updata);
mysqli_stmt_bind_param($stmt,"ssi",$name,$email,$iduser);
if(mysqli_stmt_execute($stmt)){
if(mysqli_stmt_affected_rows($stmt)){
echo json_encode(['success'=> 'تم التعديل بنجاح ']);
exit;
}
    }
    }else{
$pass_hash=password_hash($pass,PASSWORD_DEFAULT);
$updata="UPDATE users SET name=?,email=?,password=? WHERE id=?";
$stmt=mysqli_prepare($conn,$updata);
mysqli_stmt_bind_param($stmt,"sssi",$name,$email,$pass_hash,$iduser);
if(mysqli_stmt_execute($stmt)){
if(mysqli_stmt_affected_rows($stmt)){
echo json_encode(['success'=> 'تم التعديل بنجاح ']);
exit;
}
    }
    

} 
}

//
}
}



mysqli_close($conn);
?>