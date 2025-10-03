<?php
header("Content-Type: application/json");
    include "db.php";
    $errors=[];
    if(isset($_POST['Deletebtnpro'])){
        $id=$_POST['Deletebtnpro'];
        $del="DELETE  FROM portfolio_items where id=?";
        $stmt=mysqli_prepare($conn,$del);
        mysqli_stmt_bind_param($stmt,"i",$id);
        if(mysqli_stmt_execute($stmt)){
         // echo "تم الحذف ";
          //exit();
         echo json_encode(['success' => 'تم الحذف بي نجاح ']);
        }else{
          $errors[]= "no delete".mysqli_stmt_error($stmt);
          echo json_encode(['errors'=> $errors]);
        }
    }
    mysqli_stmt_close($stmt);
?>