
<?php 
 $pageName="city";
  include('../header.php');
  require 'D:\KINJAL\server\htdocs\My Project\connection.php';

       $stateName = "SELECT * FROM statemaster";
       $stateResult = mysqli_query($connection,$stateName);
      

  if(isset($_POST['submit']))
  {
    $sname = $_POST['stateName'];
    $cname = $_POST['cityName'];

     $imageName = $_FILES['cityImage']['name'];
    $tmp_name = $_FILES["cityImage"]["tmp_name"];
    $folder = "../image/".$imageName;
     move_uploaded_file($tmp_name,$folder);
    $status = false;
    if(isset($_POST['status'])){
      $status=true;
    }

    $query = "INSERT INTO citymaster(stateName,cityName,cityImage,cityStatus) values ('$sname','$cname','$imageName','$status')";
    $result = mysqli_query($connection,$query);
    echo "<h4 style='color: #008000; text-align:center;margin-top:10px;'>Record Inserted successfully...</h4>";
    
  }


 
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>City Create form</title>
     <link rel="stylesheet" href="css/all.css">
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="../css/create_edit_form.css">
    
</head>
        
     <body>
      <div class="container">
        <div class="row">
          <div class="col-md-12 d-flex justify-content-center align-items-center">
         <div class="create_form border border-1 px-5 py-5 shadow bg-white mb-5">
     <form action="" method="post" enctype="multipart/form-data">
        <br><br><br>
            <h3 class="text-center">City Create Form</h3>
            <hr>


     <br><br>


            <div>
            <label for="" class="form-label">City Name : </label>
            <input type="text" name="cityName" class="form-control">
            </div>
            <br>
      <div>
            <label for="" class="form-label">Select State : </label>
           <select name="stateName" id="" class="form-select " >
            <option value="">Select State</option>
            <?php
              $stateResult = mysqli_query($connection,$stateName);
              while($stateName = mysqli_fetch_array($stateResult))
              {
                ?>
              <option value="<?php echo $stateName['stateID']; ?>">
                <?php echo $stateName['stateName']; ?>
              </option>
            <?php    
              }

            ?>
            
           </select>
            </div>
            
              <br>

              <div>
            <label for="" class="form-label">City Image : </label>
            <input type="file" name="cityImage" class="form-control">
            </div>
        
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