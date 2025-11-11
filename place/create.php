<?php 
 $pageName="place";
  include('../header.php');
  require 'D:\KINJAL\server\htdocs\My Project\connection.php';

       $cityName = "SELECT * FROM citymaster";
       $cityResult = mysqli_query($connection,$cityName);      

  if(isset($_POST['submit']))
  {
    $cname =  mysqli_real_escape_string($connection,$_POST['cityName']);
    $pname =mysqli_real_escape_string($connection, $_POST['placeTitle']);
    $desc = mysqli_real_escape_string($connection,$_POST['placeDescription']);
     
      $price = mysqli_real_escape_string($connection,$_POST['price']);
      
      $offerPrice = mysqli_real_escape_string($connection,$_POST['offerPrice']);
      $time = mysqli_real_escape_string($connection,$_POST['time']);

    $imageName = $_FILES['placeImage']['name'];
    $tmp_name = $_FILES["placeImage"]["tmp_name"];
    $folder = "../image/".$imageName;
     move_uploaded_file($tmp_name,$folder);
    
   $offer = false;
    if(isset($_POST['isOffer'])){
      $offer=true;
    } 
    $status = false;
    if(isset($_POST['status'])){
      $status=true;
    }

    $query = "INSERT INTO placemaster(cityName,placeTitle,placeDescription,placeImage,price,isOffer,offerPrice,time,placeStatus) values ('$cname','$pname','$desc','$imageName','$price','$offerPrice','$time','$offer','$status')";
    $result = mysqli_query($connection,$query);
    echo "<h4 style='color: #008000; text-align:center;margin-top:10px;'>Record Inserted successfully...</h4>";
    
  }

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Place Create form</title>
     <link rel="stylesheet" href="css/all.css">
    <link rel="stylesheet" href="css/bootstrap.min.css">
     <link rel="stylesheet" href="../css/create_edit_form.css">
    <style>
      .create_form
      {
      
      }
    </style>
    
</head>
        
     <body>
      <div class="container">
        <div class="row">
          <div class="col-md-12 d-flex justify-content-center align-items-center">
         <div class="create_form border border-1 px-5 py-5 shadow bg-white mb-5" style="min-height:600px;">
     <form action="" method="post" enctype="multipart/form-data">
     
     <div>
            <label for="" class="form-label">Select City : </label>
           <select name="cityName" id="" class="form-select " >
            <option value="">Select City</option>
            <?php
              $cityResult = mysqli_query($connection,$cityName);
              while($cityName = mysqli_fetch_array($cityResult))
              {
                ?>
              <option value="<?php echo $cityName['cityID']; ?>">
                <?php echo $cityName['cityName']; ?>
              </option>
            <?php    
              }
            ?>
            </select>
            </div>
            <br>
           
            <div>
            <label for="" class="form-label">Place Name : </label>
            <input type="text" name="placeTitle" class="form-control">
            </div>
            <br>

             <div>
            <label for="" class="form-label">Place Description : </label>
            <textarea name="placeDescription" id="" class="form-control"></textarea>
            </div>
      <br>
             <div>
            <label for="" class="form-label">Place Image : </label>
            <input type="file" name="placeImage" class="form-control">
            </div>
            <br>

            <div>
            <label for="" class="form-label">Price : </label>
            <input type="text" name="price" class="form-control">
            </div>
         
            <br>
            <div>
               
            <input type="checkbox" id="offr" name="isOffer" value="1" class="form-check-input " > Is any Offer ?
            </div> 
             <br>
              <div class=""  id="dis">
              
                <input type="hidden" name="discount" class="form-control" >
              </div>
      <br>
      <div>
            <label for="" class="form-label">Offer Price : </label>
            <input type="text" name="offerPrice" class="form-control">
            
      </div>
      <br>
      <div>
            <label for="" class="form-label">Time : </label>
            <input type="text" name="time" class="form-control">
      </div>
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

    <script src="../jQuery/jquery-3.7.1.js"></script>
    <script>
          $(document).ready(function(){
           
  $('#offr').click(function() {
     
    if( $('#offr').is(':checked') ) {
      $('#dis input').attr('type','text');
    } else {
      $('#dis input').attr('type','hidden');
    }
   
  });
});
    </script>

    
</body>
</html>
