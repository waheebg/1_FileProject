
<?php
session_start();
session_unset();   // تدمير الجلسة 
header('Location:../index.php');
exit();
?>