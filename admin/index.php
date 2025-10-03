<?php
session_start();
$role=$_SESSION['user']['role'];
if($role == 'admin'){
    header('location:dashbord.php');
    exit();
}elseif($role == 'user'){
    header('location:../index.php');
    exit();
}else{
    header('location:../index.php');
    exit();
}

?>