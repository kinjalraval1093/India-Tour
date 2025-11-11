<?php
session_start();
require('D:\KINJAL\server\htdocs\My Project\website\connection.php');

 $id = $_SESSION['registerID'];
$query = "SELECT * FROM user_register where registerID = $id";
$result = mysqli_query($connection,$query);

$countryData = ["India", "USA", "UK", "Canada", "Australia", "Germany", "France", "Japan", "China", "Brazil", "Russia", "South Africa" ,"Italy"];
$IdData = ["Aadhar Card", "Passport", "Voter ID", "Driving License", "PAN Card"," Student ID"];
$row = mysqli_fetch_array($result);

if(isset($_POST['submit']))
{

      

        $reg_name = $_POST['registerName'];
        $reg_email = $_POST['registerEmail'] ;
        $reg_cont = $_POST['registerContact'] ;
        $reg_country = $_POST['registerCountry'];
        $reg_id_name = $_POST['registerIdName'] ;
        $reg_id_no = $_POST['registerIdNo'] ;
        

  
  $updateQuery = "UPDATE user_register set registerName = '$reg_name',registerEmail = '$reg_email',registerContact = '$reg_cont',registerCountry = '$reg_country',registerIdName = '$reg_id_name',registerIdNo = '$reg_id_no' WHERE registerID = $id ";
  
  $updateResult = mysqli_query($connection,$updateQuery);
  

  

  if($updateResult == 1)
  {
   
    echo "<script>window.location.href='profile.php';</script>";
  }
  else
  {
    echo "<script>alert('Profile Not Updated');</script>";
    echo "<script>window.location.href='profile.php';</script>";
  }



}

?>