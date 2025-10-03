<?php 
header("Content-Type: application/json");
include "db.php";
$sql="SELECT * FROM portfolio_items";
$query=mysqli_query($conn,$sql);
while($row=mysqli_fetch_assoc($query)){
    $dataProj[]=$row;
   }
   echo json_encode($dataProj);
   mysqli_close($conn);



?>