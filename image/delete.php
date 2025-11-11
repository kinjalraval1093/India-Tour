<?php
   
   require 'D:\KINJAL\server\htdocs\My Project\connection.php';
   $id = $_GET['id'];
   $query = "DELETE FROM gallary WHERE gallaryID = $id ";
   $result = mysqli_query($connection,$query);

   if($result == 1)
   {
    header('location:index.php');
   }
?>