<?php
session_start();
include('header.php');
require('D:\KINJAL\server\htdocs\My Project\website\connection.php');

 $id = $_SESSION['registerID'];
$query = "SELECT registerPassword FROM user_register where registerID = $id";  
$result = mysqli_query($connection,$query);
$row = mysqli_fetch_array($result);

if(isset($_POST['reset']))
{

        $old_pass = $_POST['current_password'];
        $new_pass = $_POST['new_password'] ;
        $confirm_pass = $_POST['confirm_password'] ;
        

    if($old_pass != $row['registerPassword'])
    {
        echo "<script>alert('Old Password Not Match');</script>";
       echo "<script>window.location.href='profile.php';</script>";
        exit();
    }
    elseif($new_pass != $confirm_pass)
    {
        echo "<script>alert('New Password and Confirm Password Not Match');</script>";
        echo "<script>window.location.href='profile.php';</script>";
        exit();
    }
    else
    {
        $updateQuery = "UPDATE user_register set registerPassword = '$new_pass' WHERE registerID = $id ";
  
        $updateResult = mysqli_query($connection,$updateQuery);
    
        if($updateResult == 1)
        {
         
          echo "<script>alert('Password Updated Successfully');</script>";
          echo "<script>window.location.href='profile.php';</script>";
        }
        else
        {
          echo "<script>alert('Password Not Updated');</script>";
          echo "<script>window.location.href='profile.php';</script>";
        }
    }

}



?>

