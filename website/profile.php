<?php 

 include('header.php');
 require 'D:\KINJAL\server\htdocs\My Project\connection.php';
   if(!isset($_SESSION['registerID'] ))
   {
    header("location: login.php");
    exit();
   }
    $id = $_SESSION['registerID'];
    $query = "SELECT * FROM user_register where registerID = $id";
    $result = mysqli_query($connection,$query);
    $row = mysqli_fetch_array($result);

   $name = $row["registerName"];
   $email = $row["registerEmail"];
   $cont =  $row["registerContact"];
   $country =  $row["registerCountry"];
   $id_name =  $row["registerIdName"];
   $id_no = $row["registerIdNo"];
   $verify = $row["idVerify"];
   $remark = $row["verify_remark"];
   $status = $row["registerStatus"];
     
   $countryData = ["India", "USA", "UK", "Canada", "Australia", "Germany", "France", "Japan", "China", "Brazil", "Russia", "South Africa" ,"Italy"];

   $IdData = ["Aadhar Card", "Passport", "Voter ID", "Driving License", "PAN Card"," Student ID"];
   
   if(isset($_POST['submit']))
  {
     $file = $_FILES['idImage']['name'];
    $tmp_name = $_FILES["idImage"]["tmp_name"];
    $folder = "../image/".$file;
     move_uploaded_file($tmp_name,$folder);

      $update_query = "UPDATE user_register SET idImage='$file' WHERE registerID=$id";

      $update_result = mysqli_query($connection,$update_query);
      
       if($update_result == 1)
  {
   
    echo "<script>window.location.href='profile.php';</script>";
  }
  }
?>



<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Document</title>
</head>


<body style="margin-top: 100px;background-color: #cae0f6ff;">
  <div class="container">
    <div class="row  text-secondary p-5">
      <div class="col-md-12 border border-1 rounded-4 bg-light shadow">
        <h2 class="text-center text-decoration-underline mt-5">Profile Details</h2>
        <p class="text-center mt-3">Here you can view and edit your profile information.</p>
        <ul class="nav nav-pills justify-content-center bg-light" id="pills-tab">
          <li class="nav-item  text-black">
            <button class="nav-link active" id="pills-profile-tab" data-bs-toggle="pill" data-bs-target="#pills-profile"
              type="button" role="tab">Profile</button>
          </li>
          <li class="nav-item text-black">
            <button class="nav-link" id="pills-edit-profile-tab" data-bs-toggle="pill"
              data-bs-target="#pills-edit-profile" type="button" role="tab">Edit Profile</button>
          </li>
          <li class="nav-item text-black">
             <button class="nav-link" id="pills-contact-verify-tab" data-bs-toggle="pill"
              data-bs-target="#pills-contact-verify" type="button" role="tab">Contact Verification</button>
          </li>
          <li class="nav-item  text-black">
             <button class="nav-link" id="pills-id-verify-tab" data-bs-toggle="pill"
              data-bs-target="#pills-id-verify" type="button" role="tab">ID Verification</button>
          </li>
          <li class="nav-item text-black">
            <button class="nav-link" id="pills-reset-password-tab" data-bs-toggle="pill"
              data-bs-target="#pills-reset-password" type="button" role="tab">Reset Password</button>
          </li>
        </ul>
        <hr class="my-4 bg-body-tertiary">

        <div class="tab-content mt-4" id="pills-tabContent">


          <div class="tab-pane active " id="pills-profile" role="tabpanel">
            <h3 class="text-center">Profile Information</h3>
            <div class="table-responsive mt-5 d-flex justify-content-center align-items-center  ">
              <table class=" table table-bordered table-striped table-hover align-middle w-75 text-center shadow mb-5 ">
                <thead>
                  <tr>
                    <th colspan="2" class="text-center bg-secondary text-white">User Profile</th>
                  </tr>

                </thead>
                <tr class="p-5">
                  <th>Name</th>
                  <td>
                    <?php echo $name; ?>
                  </td>
                </tr>
                <tr>
                  <th>Email</th>
                  <td>
                    <?php echo $email; ?>
                  </td>
                </tr>
                <tr>
                  <th>Contact</th>
                  <td>
                    <?php echo $cont; ?>
                  </td>
                </tr>
                <tr>
                  <th>Country</th>
                  <td>
                    <?php echo $country; ?>
                  </td>
                </tr>
                <tr>
                  <th>ID Name</th>
                  <td>
                    <?php echo $id_name; ?>
                  </td>
                </tr>
                <tr>
                  <th>ID No</th>
                  <td>
                    <?php echo $id_no; ?>
                  </td>
                </tr>
                <tr>
                  <th>Status</th>
                  <td>
                    <?php echo ($status == 1 ? 'Active' : 'Inactive'); ?>
                  </td>
                </tr>
              </table>
            </div>
          </div>

            <div class="tab-pane  p-5" id="pills-edit-profile" role="tabpanel">
              <h3 class="text-center">Edit Profile</h3>
              <form action="update_profile.php" method="post">
                
                <div class="mb-3">
                  <label for="name" class="form-label">Name</label>
                  <input type="text" class="form-control" id="name" name="registerName" value="<?php echo $name; ?>"
                    required>
                </div>
                <div class="mb-3">
                  <label for="email" class="form-label">Email</label>
                  <input type="email" class="form-control" id="email" name="registerEmail" value="<?php echo $email; ?>"
                    required>
                </div>
                <div class="mb-3">
                  <label for="contact" class="form-label">Contact</label>
                  <input type="text" class="form-control" id="contact" name="registerContact"
                    value="<?php echo $cont; ?>" required>
                </div>
                <div class="mb-3">

                  <label for="country" class="form-label">Country</label>
                  <select class="form-select" id="country" name="registerCountry" required>
                    <option value="">Select Country</option>
                    <?php
                  foreach($countryData as $c) {
                  echo "<option value='$c'" . ($country == $c ? " selected" : "") . ">$c</option>";
              }
              ?>
                  </select>

                </div>

                <div class="mb-3">
                  <label for="" class="form-label">ID Name</label>
                  <select class="form-select" id="id_name" name="registerIdName" required>
                    <option value="">Select ID</option>
                    <?php
                  foreach($IdData as $id) {
                  echo "<option value='$id'" . ($id_name == $id ? " selected" : "") . ">$id</option>";
              }
              ?>
                  </select>
                </div>
                <div class="mb-3">
                  <label for="id_no" class="form-label">ID No</label>
                  <input type="text" class="form-control" id="id_no" name="registerIdNo" value="<?php echo $id_no; ?>"
                    required>
                </div>
                

                <div class="mb-3 text-center">
                  <button type="submit" name="submit" class="btn btn-primary">Update Profile</button>
                </div>
              </form>
            </div>


                <div class="tab-pane  p-5" id="pills-reset-password" role="tabpanel">
                  <h3 class="text-center">Reset Password</h3>
                  <form action="reset_password.php" method="post">
                    <div class="mb-3">
                      <label for="current_password" class="form-label">Current Password</label>
                      <input type="password" class="form-control" id="current_password" name="current_password" 
                        required>
                    </div>
                    <div class="mb-3">
                      <label for="new_password" class="form-label">New Password</label>
                      <input type="password" class="form-control" id="new_password" name="new_password" required>
                    </div>
                    <div class="mb-3">
                      <label for="confirm_password" class="form-label">Confirm New Password</label>
                      <input type="password" class="form-control" id="confirm_password" name="confirm_password"
                        required>
                    </div>
                    <div class="mb-3 text-center">
                      <button type="submit" name="reset" class="btn btn-primary">Reset Password</button>
                    </div>
                  </form>
                </div>

                 <div class="tab-pane  p-5" id="pills-id-verify" role="tabpanel">
                  <h3 class="text-center mb-3">ID Verification</h3>
                  <form action="id_verify.php" method="post" enctype="multipart/form-data">
                    <div class="d-flex flex-column justify-content-center align-items-center">
                       <?php
                    if($row['idVerify'] == 1){

                     echo '<i class="fa-solid fa-circle-check" style="font-size:50px;color:Green;margin-block:10px;"></i> ';
                       echo  "<h3 class='mt-3'> $remark</h3>";
                    }
                    else{
                       echo '<i class="fa-solid fa-circle-xmark" style="font-size:50px;color:red;margin-block:10px;"></i> ';
                      
                      echo   "<h3 class='mt-3'> $remark</h3>";
                      ?>
                      <p class="text-center">Please upload a valid ID document for verification.</p>
                     
                    <div class="mt-3">
                      <label for="id_document" class="form-label">Upload ID Document</label>
                      <input type="file" class="form-control" id="id_document" name="id_document" accept=".jpg,.jpeg,.png,.pdf"
                        required>
                        </div>
                    <div class="mb-3 text-center">
                      <button type="submit" name="submit" class="btn btn-primary mt-3">Submit for Verification</button>
                    </div>   
                  

                    <?php
                    }
                      ?>
                    </div>
                   
                     
                  
                    
                   
                  </form>
                </div>

                    <div class="tab-pane  p-5" id="pills-contact-verify" role="tabpanel">
                    <h3 class="text-center mb-3">Contact Verification</h3>
                     <p class="text-center">Please verify your contact information to enhance account security.</p>
                   
                    
                      <div class="row d-flex mb-5 ">
                         
                        <div class="col-md-12 p-5 shadow rounded-4 bg-light my-3 ">
                       
                         <form action="" method="post" class="mx-auto w-50">
                            <div class="mb-3 d-flex gap-2 ">
                              <div class=" input-group">
                              <span class="input-group-text">
                                <img src="images/phone.png" alt="" width="50px" height="50px">
                              </span>
                            

                              <input type="text" class="form-control" name="verify_contact" placeholder="Enter Phone Number" >
                                </div>
                              <button type="button" class="btn btn-success btn-sm" id="verifyPhone" name="verifyPhone">Verify Phone</button>
                               
                            </div>
                            <div class="mb-3">
                             
                              <input type="text" class="form-control d-none" name="otp1" id="otp1" placeholder="Enter OTP">
                            </div>

                             <div class="mb-3 d-flex gap-2 ">
                              <div class=" input-group">
                              <span class="input-group-text">
                                 <img src="images/email.jpg" alt="" width="50px" height="50px">
                              </span>
                             
                              
                              <input type="email" value="<?php echo $email; ?>" readonly class="form-control" id="ve" name="verify_email" placeholder="Enter Email" >
                               </div>
                              <button type="button" class="btn btn-success btn-sm" name="email" id="verifyEmail">Verify Email</button>
                               
                            </div>
                            <div class="mb-3">
                             
                                <input type="email"  class="form-control d-none" id="otp2" name="otp2" placeholder="Enter OTP" >
                            </div>
                            <div class="mb-3 text-center">
                              <button type="submit"  name="send_otp" class="btn btn-primary">Send OTP</button>
                              <button type="submit" name="verify_otp" class="btn btn-success">Verify OTP</button>
                            </div>
                          </form>
                         </div>
                     
                    </div>
                                </div>
            </div>
          </div>
 </div>

      </div>
                  </div>

<?php
     include('footer.php');
    ?>
         <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>      
         

     <script>
      $(document).ready(function(){
     
        $('#verifyPhone').click(function() {

         $('#otp1').toggleClass('d-none')
          
        }
       
      );

       $('#verifyEmail').click(function() {
        var email = $("#ve").val();
        $.ajax({
          url:'sendmail.php',
          method:'get',
          dataType:'json',
          success:function(response){
            alert(response);
          },
          error:function(){
            alert("Error");
          }
        });
        $('#otp2').toggleClass('d-none');
          
        }
       
      );
      

           });
    
  </script>

</body>

</html>

