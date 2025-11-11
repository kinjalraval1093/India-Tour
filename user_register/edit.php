<?php 
$pageName="userRegister";
include('../header.php');
require 'D:\KINJAL\server\htdocs\My Project\connection.php';

$id = $_GET['id'];
$query = "SELECT * FROM user_register where registerID = $id";
$result = mysqli_query($connection,$query);

$row = mysqli_fetch_array($result);

if(isset($_POST['submit']))
{
     $remark = $_POST['verify_remark'];
     $verify = false;
    if(isset($_POST['idVerify'])){
      $verify=true;
    }
      
     $updateQuery = "UPDATE user_register set verify_remark = '$remark',idVerify = '$verify' WHERE registerID = $id ";
    
    $updateResult = mysqli_query($connection,$updateQuery);

      if($updateResult == 1)
    {
         echo "<script>window.location.href='/My Project/user_register';</script>";
    }
   
} 
    
?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Guide Edit form</title>
     <link rel="stylesheet" href="css/all.css">
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="../css/create_edit_form.css">
   
</head>
<body>
  <div class="container">
    <div class="row">
        
      <div class="col-md-12 d-flex justify-content-center align-items-center">
           <div class="edit_form border border-1 px-5 py-5 shadow bg-white mb-5">

     <form action="" method="post" enctype="multipart/form-data">

  
        <div class="mb-2">
            <label >User Name : </label>
             <?php echo $row['registerName']; ?>
        </div>
                 
         <div class="mb-2">
            <label for="" class="form-label">User ID Name : </label>
             <?php echo $row['registerIdName'] ?>        
         </div>
     
        
         <div class="mb-3">
            <label for="" class="form-label">User ID No : </label>
            <?php echo $row['registerIdNo']; ?>
           
            </div>
     
         <div class="mb-3">
              <label for="" class="form-label">User ID Image : </label> <br>
            <img src="../image/<?php echo $row['idImage']; ?>" alt="" width="400px" height="200px">
            </div>
        
            <div class="mb-3">

              <input type="checkbox" name="idVerify" value="1" class="form-check-input"
              > Document Verification
            </div> 
     
      
           <div class="mb-3">
            <label for="" class="form-label">Verification Remark :</label>
            <textarea name="verify_remark"  class="form-control"></textarea>
           </div>
          



            <button class="btn btn-warning w-25 " type="submit" name="submit">Submit</button>

            <a href="index.php" class="btn btn-danger w-25 ms-5 ">Back</a>
           
        </form> 
</div>
      </div>
    </div>
  </div>

    
       
<script src="js/bootstrap.bundle.min.js"></script>
</body>
</html>