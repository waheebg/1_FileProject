<?php
header("Content-Type: application/json");
include "db.php";
$sql="SELECT * FROM portfolio_items GROUP BY views DESC LIMIT 3 ";
$query=mysqli_query($conn,$sql);
while($row=mysqli_fetch_assoc($query)){
    $dat[]=$row;
   }
   echo json_encode($dat);
   mysqli_close($conn);

?>