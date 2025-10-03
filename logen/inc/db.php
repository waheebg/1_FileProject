<?php
$localhost='localhost';
$localNaem='root';
$password='root1234';
$db='portfolio_db';
$conn =mysqli_connect($localhost,$localNaem,$password,$db);
if(!$conn){
    echo 'ERORR:'.mysqli_connect_erorr();
}
?>
