
<?php 
 $pageName="region";
  include('../header.php');
  require '..\..\My Project\connection.php';

  // require 'D:\KINJAL\server\htdocs\My Project\connection.php';

      //  $stateName = "SELECT * FROM regionmaster";
      //  $stateResult = mysqli_query($connection,$stateName);
      

  if(isset($_POST['submit']))
  {
    $rname = $_POST['regionName'];
    $sname = $_POST['state_name'];

     

    $status = false;
    if(isset($_POST['status'])){
      $status=true;
    }

    $query = "INSERT INTO regionmaster(regionName,state_name,regionStatus) values ('$rname','$sname',$status')";
    $result = mysqli_query($connection,$query);
    echo "<h4 style='color: #008000; text-align:center;margin-top:10px;'>Record Inserted successfully...</h4>";
    
  }


 
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Region Create form</title>
     <link rel="stylesheet" href="css/all.css">
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="../css/create_edit_form.css">
    
</head>
        
     <body>
      <div class="container">
        <div class="row">
          <div class="col-md-12 d-flex justify-content-center align-items-center">
         <div class="create_form border border-1 px-5 py-5 shadow bg-white mb-5">
     <form action="" method="post" enctype="multipart/formdata">

        <div>
            <label for="" class="form-label">Select Region : </label>
           <select  id="" class="form-select " name="regionName"> >
            <option value="">Select Region of India</option>
             <option value="North India">North India</option>
             <option value="South India">South India</option>
             <option value="East India">East India</option>
             <option value="West India">West India</option>
             <option value="North East India">North East India</option>
             <option value="Central India">Central India</option>            
           </select>
          </div>
            
     <br><br>
      <div>
            <label for="" class="form-label">Select Category : </label>
           <select name="state_name" id="" class="form-select " >
            <option value="">Select State</option>
             <option value="Delhi(UT)">Delhi(UT)</option>
             <option value="Haryana">Haryana</option>
             <option value="Himachal Pradesh">Himachal Pradesh</option>
             <option value="Jammu Kashmir(UT)">Jammu Kashmir(UT)</option>
             <option value="Ladakh(UT)">Ladakh(UT)</option>
             <option value="Punjab">Punjab</option>    
             <option value="Rajasthan">Rajasthan</option>        
             <option value="Uttar Pradesh">Uttar Pradesh</option>
             <option value="Uttrakhand">Uttrakhand</option>
             <option value="Chandigarh(UT)">Chandigarh(UT)</option>
             <option value="Andhra Pradesh">Andhra Pradesh</option>
             <option value="Karnataka">Karnataka</option>
             <option value="Kerala">Kerala</option>
             <option value="Tamil Nadu">Tamil Nadu</option>
             <option value="Telangana">Telangana</option>
             <option value="puducherry(UT)">puducherry(UT)</option>
             <option value="Lakshadweep(UT)">Lakshadweep(UT)</option>
             <option value="Bihar">Bihar</option>
             <option value="Jharkhand">Jharkhand</option>
             <option value="Odisha">Odisha</option>
             <option value="West Bengal">West Bengal</option>
             <option value="Andaman and Nicobar Islands(UT)">Andaman and Nicobar Islands(UT)</option>
             <option value="Goa">Goa </option>
             <option value="Gujarat">Gujarat</option>
             <option value="Maharastra">Maharastra</option>
             <option value="Dadra and Nagar Haveli and Daman and diu(UT)">Dadra and Nagar Haveli and Daman and diu(UT)</option>
             <option value="Assam">Assam</option>
             <option value="Manipur">Manipur</option>
             <option value="Meghalaya">Meghalaya</option>
             <option value="Mizoram">Mizoram</option>
             <option value="Nagaland">Nagaland</option>
             <option value="Sikkim">Sikkim</option>
             <option value="Tripura">Tripura</option>
             <option value="Arunachal Pradesh">Arunachal Pradesh</option>
             <option value="Madhya Pradesh">Madhya Pradesh</option>
             <option value="Chhattisgarh">Chhattisgarh</option>
             
           </select>
            </div>

         <br>
        
         <br>                     
            <div>
               
            <input type="checkbox" name="status" value="1" class="form-check-input " > Status
            </div> 
      <br>
           <br>
      
            <button class="btn btn-warning w-25 " type="submit" name="submit">Submit</button>

            <a href="index.php" class="btn btn-danger w-25 ms-5 ">Back</a>
           
        </form> 
</div>
          </div>
        </div>
      </div>
     
      

    <?php 
    include('../footer.php')
    ?>
</body>
</html>