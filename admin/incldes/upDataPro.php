<?php
session_start();
$iduser=$_SESSION['user']['id'];
include "db.php";
if($_SERVER['REQUEST_METHOD'] == 'POST'){
if(isset($_POST['updatepro'])){
    $id_u=$_POST['idimg'];
     $title=mysqli_real_escape_string($conn,$_POST['title']);
     $desc=mysqli_real_escape_string($conn,$_POST['desc']);
     $cat=mysqli_real_escape_string($conn,$_POST['cat']);
     $tm=md5(time());
     $fnm=$_FILES['image']['name'];
     $dst="../../image/".$tm.$fnm;
     $dst1="image/".$tm.$fnm;
     if(!move_uploaded_file($_FILES['image']['tmp_name'],$dst)){
      // echo " خطار في رفع الصورة ";
      $up="UPDATE portfolio_items SET  title='$title' ,description='$desc', classl='$cat' ,user_id='$iduser'  where id=$id_u";
    $qu=mysqli_query($conn,$up);
    if($qu){
        header("Location:./../dashbord.php");
        exit;
    } else{
        echo "error in quer".mysqli_error($conn);
    }
    
    }else{
        $update="UPDATE portfolio_items SET  title =?,description=?,classl=?,path=?  where id=?";
        $stmtp=mysqli_prepare($conn,$update);
        mysqli_stmt_bind_param($stmtp,"ssssi",$title,$desc,$cat,$dst1,$id_u);
         // تنفيذ الاستعلام 
         if(mysqli_stmt_execute($stmtp)){
            // التاكد من صحة التعديل 
            if(mysqli_stmt_affected_rows($stmtp)){
               echo "تم التعديل بنجاح ";
               header("Location:./../dashbord.php");
               exit();
                }
               }else{
                   echo "no upDate".mysqli_stmt_error($stmtp);
                  }
                  mysqli_stmt_close($stmtp);
                  exit;
     }
    
}
mysqli_close($conn);
exit;
        //اغلاق ال statement
       

}
?>
