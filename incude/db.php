<?php
$localhost='localhost';
$localNaem='root';
$password='root1234';
$db='portfolio_db';
$conn =mysqli_connect($localhost,$localNaem,$password,$db);
if(!$conn){
    echo 'ERORR:'.mysqli_connect_erorr();
}
/*
<?php
$localhost='sql113.infinityfree.com';
$localNaem='if0_39979771';
$password='xp80szbJV2Hlr';
$db='if0_39979771_portfolio_db';
$conn =mysqli_connect($localhost,$localNaem,$password,$db);
if(!$conn){
    echo 'ERORR:'.mysqli_connect_erorr();
}
?>
*/
?>