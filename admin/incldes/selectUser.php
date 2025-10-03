<?php
header("Content-Type: application/json");
include "db.php";
$select="SELECT * FROM users ";
$query=mysqli_query($conn,$select);
while($row=mysqli_fetch_assoc($query)){
$dataA[]=$row;
}
echo json_encode($dataA);
mysqli_close($conn);
?>
