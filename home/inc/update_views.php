<?php 
 include "db.php";
if(isset($_GET['id'])){
    $imagid=(int)$_GET['id'];
   $update="UPDATE portfolio_items SET views=views + 1 WHERE id = $imagid";
   $query=mysqli_query($conn,$update);
   if(!$query){
echo "erroe views";
   }else{
    $result = $conn->query("SELECT views FROM portfolio_items WHERE id=$imagid");
    $row =$result->fetch_assoc();
 
     echo json_encode(['views' =>$row['views'], 'v' => 'عدد المشاهدات ']);
   }

}
$conn->close();
?>