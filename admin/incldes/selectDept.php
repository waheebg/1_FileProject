<?php
header("Content-Type: application/json");
include "db.php";
$select="SELECT * FROM deptpro ";
$query=mysqli_query($conn,$select);
while($row=mysqli_fetch_assoc($query)){
$d[]=$row;
}
echo json_encode($d);
mysqli_close($conn);
?>
