<?php
session_start();
$idUSER=$_SESSION['user']['id'];
//echo $idUSER;
 include "db.php";
if($_SERVER['REQUEST_METHOD'] == 'POST'){
    if(isset($_POST['Savaimg']))
    $title=mysqli_real_escape_string($conn,$_POST['title']);
    $desc=mysqli_real_escape_string($conn,$_POST['desc']);
    $cat=mysqli_real_escape_string($conn,$_POST['cat']);
    $tm=md5(time());
    $fnm=$_FILES['image']['name'];
    $dst="../../image/".$tm.$fnm;
    $dst1="image/".$tm.$fnm;
    if(!move_uploaded_file($_FILES['image']['tmp_name'],$dst)){
$erorrs[]="حدث خطاء اثناء رفع الصورة ".$dst1;
    } 
    if(empty($title)){
       $erorrs[]='يرجاء ادخال العنوان مطلوب';
    }
    if(empty($desc)){
      $erorrs[]= 'الوصف مطلوب';
     }
     if(empty($cat)){
       $erorrs[]="نوع القسم مطلوب ";
       }
     if($erorrs){
 echo $erorrs;
     }else{
$sql="INSERT INTO portfolio_items (title, description,classl,path,user_id)
        VALUES 
       ('$title','$desc','$cat','$dst1','$idUSER')";
        $query=mysqli_query($conn,$sql);
       if($query){
        $_SESSION['masinsert']="تم الحفظ بنجاح";
         unset($_POST);
        header("Location:./../gallery.php");
        exit;
       }else{
        echo "خطاء في الاحفظ";
        exit;
       }
//header("Location:./../.php");
exit;
     }

    
    
}

/*
$title=mysqli_real_escape_string($conn,$_POST['title']);
    $desc=mysqli_real_escape_string($conn,$_POST['desc']);
    $cat=mysqli_real_escape_string($conn,$_POST['cat']);
    
    $tm=md5(time());
    $fnm=$_FILES['image']['name'];
    $dst="../../image/".$tm.$fnm;
    $dst1="image/".$tm.$fnm;
    move_uploaded_file($_FILES['image']['tmp_name'],$dst)
    */
?>