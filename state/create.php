<?php 
   $pageName="state";

   include('../header.php');
   require 'D:\KINJAL\server\htdocs\My Project\connection.php';
    $region = "SELECT DISTINCT regionName FROM regionmaster";
    $regionResult = mysqli_query($connection, $region);

     $state_name = "SELECT state_name FROM regionmaster";
     $stateResult = mysqli_query($connection, $state_name);
  
  if(isset($_POST['submit']))
  {
     $rname = $_POST['regionName'];
    $sname = $_POST['stateName'];

    $imageName = $_FILES['stateImage']['name'];
    $tmp_name1 = $_FILES["stateImage"]["tmp_name"];
    $folder = "../image/".$imageName;
    

     $map_image = $_FILES['map_image']['name'];
    $tmp_name2 = $_FILES["map_image"]["tmp_name"];
    $folder = "../image/".$map_image;
    
   
     $status = false;
    if(isset($_POST['status'])){
      $status=true;
   }
    if (move_uploaded_file( $imageName, $map_image) && move_uploaded_file($tmp_name1, $tmp_name2)) {

    $query = "INSERT INTO statemaster (regionName,stateName,stateImage,map_image,stateStatus) values('$rname','$sname','$imageName','$map_image','$status')";
    $result = mysqli_query($connection,$query);
    echo "<h4 style='color: #008000; text-align:center;margin-top:10px;'>Record Inserted successfully...</h4>";
    }
  }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>State Create form</title>
     <link rel="stylesheet" href="css/all.css">
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="../css/create_edit_form.css">
  </head>
  <body>

        <div class="container">
          <div class="row">
            <div class="col-md-12 d-flex justify-content-center align-items-center">
       <div class="create_form border border-1 px-5 py-5 shadow bg-white mb-5  ">
       <form action="" method="post" enctype="multipart/form-data">
        <br><br><br>
        <div>
            <label for="" class="form-label">Select Region : </label>
            <select  id="" class="form-select " name="regionName"> 
             <option value="">Select Region of India</option>
              <?php
            while($row = mysqli_fetch_array($regionResult))   
            {
              ?>

              <option value="<?php echo $row['regionName']; ?>"><?php echo $row['regionName']; ?></option>
            <?php
            }
            ?>
              
            </select>
        </div>
        <br><br>
        <div>   
            <label for="" class="form-label">Select State : </label>
            <select name="stateName" id="" class="form-select " >
              <?php
            while($row = mysqli_fetch_array($stateResult))   
            {
              ?>

              <option value="<?php echo $row['state_name']; ?>"><?php echo $row['state_name']; ?></option>
            <?php
            }
            ?>
        </option>
         
       
         
                    
              
            </select>

        <br>
    
         <br>
             <div>
            <label for="" class="form-label">state Image : </label>
            <input type="file" name="stateImage" class="form-control">
            </div>
        
        <br>

        <br>
             <div>
            <label for="" class="form-label">Map Image : </label>
            <input type="file" name="map_image" class="form-control">
            </div>
        
        <br>
        <div>
               
            <input type="checkbox" name="status"  class="form-check-input " > Status
            </div> 
        <br><br>
      
            <button class="btn btn-warning w-25 " type="submit" name="submit" onclick="insert();">Submit</button>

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
