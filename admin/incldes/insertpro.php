<?php
session_start();
//header("Content-Type: application/json");
$iduser=$_SESSION['user']['id'];
include "db.php";
$errors=[];
if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $title=mysqli_real_escape_string($conn,$_POST['title']);
    $desc=mysqli_real_escape_string($conn,$_POST['desc']);
    $cat=mysqli_real_escape_string($conn,$_POST['cat']);
    $tm=md5(time());
    $fnm=$_FILES['image']['name'];
    $dst="../../image/".$tm.$fnm;
    $dst1="image/".$tm.$fnm;
if(empty($title)){
    $errors[]='حقل العنوان مطلوب ';
    $_SESSION['titleERORRs']=$errors;
}
if(empty($desc)){
    $errors[]='حقل الوصف مطلوب ';
}
if(empty($cat)){
$errors[]='حقل التصنيف مطلوب ';
}
if(!move_uploaded_file($_FILES['image']['tmp_name'],$dst)){
//$errors[]="حدث خطاء اثناء رفع الصورة ".$dst1;
$up="UPDATE portfolio_items SET  title='$title' ,description='$desc', classl='$cat' ,user_id='$iduser'  where id=$id_u";
$qu=mysqli_query($conn,$up);
if($qu){
    header("Location:./../dashbord.php");
    exit;
} else{
    echo "error in quer".mysqli_error($conn);
}

}
   if($conn){
    if(!$errors){
        $sql="INSERT INTO portfolio_items (title, description,classl,path,user_id)
        VALUES 
       ('$title','$desc','$cat','$dst1','$iduser')";
        $query=mysqli_query($conn,$sql);
       if($query){
        $_SESSION['masinsert']="تم الحفظ بنجاح";
        header("Location:./../dashbord.php");
        exit;
       }else{
        echo "خطاء في الاحفظ";
        exit;
       }
      
       //
       

    }else{
        echo($errors);
        print_r($errors);
//echo json_encode(['errors'=> $errors]);
//exit;
}
   }
}

//

?>
