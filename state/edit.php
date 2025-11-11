<?php 
$pageName="state";
include('../header.php');
require 'D:\KINJAL\server\htdocs\My Project\connection.php';

$id = $_GET['id'];
$query = "SELECT * FROM statemaster where stateID = $id";
$result = mysqli_query($connection,$query);
$row = mysqli_fetch_array($result);

if(isset($_POST['submit']))
{
    $name = $_POST['stateName'];
     $status = $_POST['status'];
     $imageName = $row['stateImage'];
    $map_image = $row['map_image'];

   
      if (!empty($_FILES['stateImage']['name']) ) {
        $imageName = $_FILES['stateImage']['name'];
        $tmp_name = $_FILES['stateImage']['tmp_name'];
        $folder = "../image/" . $imageName;
        move_uploaded_file($tmp_name, $folder);
      }
      if(!empty($_FILES['map_image']['name']))   { 
        $map_image = $_FILES['map_image']['name'];
        $tmp_name = $_FILES['map_image']['tmp_name'];
        $folder = "../image/" . $map_image;
        move_uploaded_file($tmp_name, $folder);
      }
        $updateQuery = "UPDATE statemaster SET 
            stateName = '$name',
            stateImage = '$imageName',
            map_image = '$map_image',
            stateStatus = '$status'
            WHERE stateID = $id";
    
    
        
    $updateResult = mysqli_query($connection,$updateQuery);
   
    if($updateResult == 1)
    {
      echo "<script>window.location.href='/My Project/state';</script>";
    }
  }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title> State Edit form</title>
     <link rel="stylesheet" href="css/all.css">
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="../css/create_edit_form.css">
   
</head>
<body>
    <div class="container">
          <div class="row ">
            <div class="col-md-12 d-flex justify-content-center align-items-center">
        <div class="edit_form border border-1 px-5 py-5 shadow bg-white mb-5">
        <form action="" method="post" enctype="multipart/form-data">
          <br><br>
            <div>
            <label for="" class="form-label">State Name : </label>
            <input type="text" name="stateName" class="form-control" value="<?php echo $row['stateName']; ?>">
            </div>
              <br>
             <div>
            <label for="" class="form-label">state Image : </label>
            <input type="file" name="stateImage" class="form-control">
            </div>
            
            
            <br>
         
             <div>
            <label for="" class="form-label">Map Image : </label>
            <input type="file" name="map_image" class="form-control">
            </div>
</br>
            <div>
              <input type="checkbox" name="status" value="1" class="form-check-input"
              <?php echo $row['stateStatus']==1?"checked":"" ;?> > Status
            </div> 
            <br>
           <br>
      
            <button class="btn btn-warning w-25 " type="submit" name="submit" >Submit</button>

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