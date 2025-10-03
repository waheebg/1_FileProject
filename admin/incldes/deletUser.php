<?php 
header("Content-Type: application/json");
if(isset($_POST['action']) == 'delet'){
    include "db.php";
    $idDelet=$_POST['idDelet'];
    //$id=mysqli_real_escape_string($conn,$id);
    $del="DELETE  FROM users where id=?";
    $stmt=mysqli_prepare($conn,$del);
    mysqli_stmt_bind_param($stmt,"i",$idDelet);
    if(mysqli_stmt_execute($stmt)){
      echo json_encode(['success'=> 'تم الحذف بنجاح']);
      exit;
    }else{
      $ero= "no delete".mysqli_stmt_error($stmt);
      echo json_encode(['errors'=>$ero]);
      exit;
    }
    mysqli_stmt_close($stmt);
    
}
?>