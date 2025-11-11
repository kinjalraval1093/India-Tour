<?php 
 $pageName="gallary";
  include('../header.php');
  require 'D:\KINJAL\server\htdocs\My Project\connection.php';

       $placeName = "SELECT * FROM placemaster";
       $placeResult = mysqli_query($connection,$placeName);      

  if(isset($_POST['submit']))
  {
    $pname = $_POST['placeTitle'];

   $imageName = $_FILES['placeImage']['name'];
    $tmp_name = $_FILES["placeImage"]["tmp_name"];
    $folder = "../image/".$imageName;
     move_uploaded_file($tmp_name,$folder);
    
   $desc = $_POST['placeDescription'];
   
    $query = "INSERT INTO gallary(placeTitle,placeImage,placeDescription) values ('$pname','$imageName','$desc')";
    $result = mysqli_query($connection,$query);
    echo "<h4 style='color: #008000; text-align:center;margin-top:10px;'>Record Inserted successfully...</h4>";
    
  }

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gallary Create form</title>
     <link rel="stylesheet" href="css/all.css">
    <link rel="stylesheet" href="css/bootstrap.min.css">
     <link rel="stylesheet" href="../css/create_edit_form.css">
    <style>
     
    </style>
    
</head>
        
     <body>
      <div class="container">
        <div class="row">
          <div class="col-md-12 d-flex justify-content-center align-items-center">
         <div class="create_form border border-1 px-5 py-5 shadow bg-white mb-5" style="min-height:600px;">
     <form action="" method="post" enctype="multipart/form-data">
     
     <div>
            <label for="" class="form-label">Select Place : </label>
           <select name="placeTitle" id="" class="form-select border px-3" >
            <option value="">Select Place</option>
            <?php
              $placeResult = mysqli_query($connection,$placeName);
              while($placeName = mysqli_fetch_array($placeResult))
              {
                ?>
              <option value="<?php echo $placeName['placeID']; ?>">
                <?php echo $placeName['placeTitle']; ?>
              </option>
            <?php    
              }
            ?>
            </select>
            </div>
            <br>
           
            <div>
            <label for="" class="form-label">Place Image : </label>
            <input type="file" name="placeImage" class="form-control border">
            </div>
            <br>

             <div class="mb-4">
            <label for="" class="form-label">Place Description : </label>
            <textarea name="placeDescription" id="" class="form-control border px-3"></textarea>
            </div>
     
               
            
      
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
