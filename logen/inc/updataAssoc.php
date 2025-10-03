<?php 
//header("Content-Type: application/json");
//$data=json_decode(file_get_contents("php://input"),true);
//include "./inc/db.php";
if($_SERVER['REQUEST_METHOD'] === 'POST'){
  if(isset($_POST['btnSava'])){
    echo $_POST['email'];
  }

}
?>