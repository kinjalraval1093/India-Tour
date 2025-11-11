<?php
session_start();
//include('header.php');
include('D:\KINJAL\server\htdocs\My Project\website\connection.php');

if (isset($_POST['submit'])) {
    
    $id_card = $_FILES['id_document']['name'];
    $tempname = $_FILES['id_document']['tmp_name'];
    $folder = "uploads/image/" . $id_card; 
    
    $id = $_SESSION['registerID'];

   
    $query = "UPDATE user_register 
              SET idImage = '$id_card', registerStatus = 'Pending', verify_remark='Document verification is pending ...
              ' 
              WHERE registerID = $id";

    $result = mysqli_query($connection, $query);
    
    if ($result) {
        if (move_uploaded_file($tempname, $folder)) {
            echo "<script>alert('ID Card uploaded successfully.')</script>";
        } else {
            echo "<script>alert('Failed to move uploaded file.')</script>";
        }
        echo "<script>window.location.href='profile.php'</script>";
    } else {
        echo "<script>alert('Failed to upload ID Card.')</script>";
        echo "<script>window.location.href='profile.php'</script>";
    }
}
?>