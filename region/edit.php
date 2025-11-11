<?php 
$pageName="region";
include('../header.php');
require '..\..\My Project\connection.php';
// require 'D:\KINJAL\server\htdocs\My Project\connection.php';

  $regionName = "SELECT * FROM regionmaster";
 $regionResult = mysqli_query($connection, $regionName);

 $state_name = "SELECT * FROM regionmaster";
 $stateResult = mysqli_query($connection, $state_name);
$regionData = ["North India", "South India", "East India", "West India", "North East India", "Central India"];
$stateData = ["Maharashtra", "Gujarat", "Rajasthan", "Punjab", "Haryana", "Bihar", "West Bengal", "Assam", "Kerala", "Tamil Nadu", "Karnataka", "Andhra Pradesh", "Telangana", "Odisha", "Uttar Pradesh", "Madhya Pradesh", "Chhattisgarh", "Jharkhand", "Himachal Pradesh", "Jammu and Kashmir", "Uttarakhand"," Delhi", "Goa", "Sikkim", "Arunachal Pradesh", "Nagaland", "Manipur", "Mizoram", "Tripura", "Meghalaya", "Andaman and Nicobar Islands", "Lakshadweep", "Puducherry", "Dadra and Nagar Haveli and Daman and Diu", "Chandigarh"]; 


$id = $_GET['id'];
$query = "SELECT * FROM regionmaster where regionID = $id";
$result = mysqli_query($connection,$query);
$row = mysqli_fetch_array($result);

if(isset($_POST['submit']))
{
    $rname = $_POST['regionName'];
    $sname = $_POST['state_name'];
    $status = $_POST['status'];
    


    $updateQuery = "UPDATE regionmaster set regionName = '$rname',state_name = '$sname',
    regionStatus = '$status' WHERE regionID = $id ";
    
    $updateResult = mysqli_query($connection,$updateQuery);
  

    if($updateResult == 1)
    {
         echo "<script>window.location.href='/My Project/region';</script>";
    }


}
?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Region Edit form</title>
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

     <br>
            <div>
            <label for="" class="form-label">Select Region : </label>
             
           <select  id="" class="form-select " name="regionName"> 
            <option>Select Region</option>
              <?php
           foreach($regionData as $region)

           {
             ?>
             <option value="<?php echo $region ?>"
              <?php echo $row['regionName'] == $region ? "selected" : ""; ?>>
                <?php echo $region; ?>
             </option> 



            <?php  
            }
            ?>
           </select>
            </div>        
           
                 <br> 
            
            
               <div>
            <label for="" class="form-label">Select State : </label>
           <select  id="" class="form-select " name="state_name"> 
            <option>Select State</option>
            <?php
            foreach($stateData as $state)
            {
              ?>
              <option value="<?php echo $state  ?>"<?php echo $row['state_name']==$state ? "selected":""; ?>>
                <?php  echo $state;?>
              </option>
              <?php
            }
            ?>

           

            
           </select>
            </div>

              <div>
            <label for="" class="form-label">map image : </label>
            <input type="file" name="map" class="form-control">
            </div>
            <br>
         
            <div>
              <input type="checkbox" name="status" value="1" class="form-check-input"
              <?php echo $row['regionStatus']==1?"checked":"" ;?> > Status
            </div> 
      
                <br>
            <button class="btn btn-warning w-25 " type="submit" name="submit">Submit</button>

            <a href="index.php" class="btn btn-danger w-25 ms-5 ">Back</a>
           
        </form> 
</div>
      </div>
    </div>
  </div>
       
<?php
  include('../footer.php');
 ?>
</body>
</html>