<?php 
session_start();
$id=$_SESSION['user']['id'];
header("Content-Type: application/json");
include "db.php";
//$sql="SELECT * FROM portfolio_items ";
$sql="SELECT portfolio_items.*,users.name AS user_name 
FROM portfolio_items JOIN users ON portfolio_items.user_id=users.id WHERE portfolio_items.user_id=$id";
$query=mysqli_query($conn,$sql);
while($row=mysqli_fetch_assoc($query)){
    $dataProj[]=$row;
   }
   echo json_encode($dataProj);
   mysqli_close($conn);



?>