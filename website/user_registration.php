<?php
include('header.php');
#include('slider.php');
require('D:\KINJAL\server\htdocs\My Project\website\connection.php');

if(isset($_POST['submit']))
  {


     $reg_name = $_POST['registerName'];
     $reg_email = $_POST['registerEmail'];
     $reg_password = $_POST['registerPassword'];
     $reg_cont = $_POST['registerContact'];
     $reg_country = $_POST['registerCountry'];
     $reg_id_name = $_POST['registerIdName'];
     $reg_id_no = $_POST['registerIdNo'];


     $file = $_FILES['idImage']['name'];
    $tmp_name = $_FILES["idImage"]["tmp_name"];
    $folder = "../image/".$file;
     move_uploaded_file($tmp_name,$folder);
     
    $status = false;
    if(isset($_POST['registerStatus'])){
      $status=true;
   }
    $query = "INSERT INTO user_register 
    (registerName,registerEmail,registerPassword,registerContact,registerCountry,registerIdName,idImage,registerIdNo,registerStatus,verify_email,verify_contact,is_otp)
     values
     ('$reg_name','$reg_email','$reg_password','$reg_cont','$reg_country','$reg_id_name','$file','$reg_id_no','$status',false,false,false)";
   
    $result = mysqli_query($connection,$query);
    
    
   
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Registration</title>
    <style>
      .registration
       {
       -background-color: #c2d5e8ff;
       -background-image: url("../images/connect-us.jpg");
      background-size: cover;
      background-size: 100% 100%;
      
        
       }
        .reg_form {
            width: 600px;
            margin: auto;
            background-color: #fff;
            padding: 20px;
            border-radius: 5px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            margin-top: 50px;
        }
        .reg_form h2 {
            text-align: center;
            margin-bottom: 20px;
        }
    </style>
</head>
<body>
    <div class="container-fluid " style="min-height: 80vh;margin-top: 100px;">
          <div class="row registration bg-secondary mt-5">
            <div class="col-md-12 d-flex justify-content-center align-items-center">
       <div class="reg_form border border-1 px-5 py-5 shadow bg-white mb-5  ">
        <h2 class="text-center mb-4">User Registration</h2>
       <form action="" method="post" enctype="multipart/form-data">

        <div class="mb-3">
          <label class="form-label">Name :</label>
          <input type="text" class="form-control"  name="registerName" required>
        </div>

        <div class="mb-3">
        <label  class="form-label">Email :</label>
        <input type="email" class="form-control"  name="registerEmail" required>
        </div>

        <div class="mb-3">
        <label class="form-label">Password :</label>
        <input type="password" class="form-control"  name="registerPassword" required>
        </div>

         <div class="mb-3">
        <label  class="form-label">Contact :</label>
        <input type="text" class="form-control"  name="registerContact" required>
        </div>

         <div class="mb-3">
         <label for="name" class="form-label">Country :</label>
         <select  id="" class="form-select " name="registerCountry"> 
         <option value="">Select Country</option>
         <option value="India">India</option>
         <option value="USA">USA</option>
         <option value="UK">UK</option>
         <option value="Canada">Canada</option>
         <option value="Australia">Australia</option>
         <option value="Germany">Germany</option>
         <option value="France">France</option>
         <option value="Japan">Japan</option>
         <option value="China">China</option>
         <option value="Brazil">Brazil</option>
         <option value="Russia">Russia</option>
         <option value="South Africa">South Africa</option>
          <option value="Italy">Italy</option>
         </select>
         </div>

       <div class="mb-3">
         <label for="name" class="form-label">ID Card :</label>
         <select  id="" class="form-select " name="registerIdName"> 
         <option value="">Select ID Card</option>
            <option value="Aadhar Card">Aadhar Card</option>
            <option value="Passport">Passport</option>
            <option value="Voter ID">Voter ID</option>
            <option value="Driving License">Driving License</option>
            <option value="PAN Card">PAN Card</option>
            <option value="Student ID">Student ID</option>
        </select>
       </div>

       <div CLASS="mb-3">
        <label for="formFile" class="form-label">Upload ID Image :</label>
        <input class="form-control" type="file"  name="idImage" required>
       </div>

        <div class="mb-3">
        <label  class="form-label">ID Card No :</label>
        <input type="text" class="form-control" id="" name="registerIdNo" required>
        </div>

        <div class="mb-3">
        Status 
        <input type="checkbox" class="form-check-input" id="" name="registerStatus" >
        </div>

        <div class="mb-3 d-flex justify-content-center gap-5">
         <button type="submit"  name="submit" class="btn btn-primary">Submit</button>
         <button type="button"  name="cancel" class="btn btn-danger">Cancel</button>
        </div>
        
        <a href="login.php">Login</a>

</form>
</div>
</div>
</div>
</div>
<?php 
include('footer.php');
?>
</body>
</html>