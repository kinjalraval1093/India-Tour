<?php 
$pageName="place";
include('../header.php');

require 'D:\KINJAL\server\htdocs\My Project\connection.php';

  $cityName = "SELECT * FROM citymaster";
  $cityResult = mysqli_query($connection,$cityName); 

  $id = $_GET['id'];
  $query = "SELECT * FROM placemaster where placeID = $id";
  $result = mysqli_query($connection,$query);
  $row = mysqli_fetch_array($result);

  if(isset($_POST['submit']))
 {
    $cname = $_POST['cityName'];
    $pname = $_POST['placeTitle'];
    // $desc = $_POST['placeDescription'];
    $desc = mysqli_real_escape_string($connection, $_POST['placeDescription']);
    $price = $_POST['price'];
    $offer = isset($_POST['isOffer'])?1:0 ;
    $offerPrice = $_POST['offerPrice'];
    $time = $_POST['time'];
    $status = isset($_POST['status'])?1:0 ;

      if (!empty($_FILES['placeImage']['name'])) {
        $imageName = $_FILES['placeImage']['name'];
        $tmp_name = $_FILES['placeImage']['tmp_name'];
        $folder = "../image/" . $imageName;
        move_uploaded_file($tmp_name, $folder);

        $updateQuery = "UPDATE placemaster SET 
            cityName = '$cname',
            placeTitle = '$pname',
            placeDescription = '$desc',
            placeImage = '$imageName',
            price = '$price',
            isOffer = '$offer',
            offerPrice = '$offerPrice',
            time = '$time',
            placeStatus = '$status'
            WHERE placeID = $id"; 
    } else {
        $updateQuery = "UPDATE placemaster SET 
            cityName = '$cname',
            placeTitle = '$pname',
            placeDescription = '$desc',
            price = '$price',
            isOffer = '$offer',
            offerPrice = '$offerPrice',
            time = '$time',
            placeStatus = '$status'
            WHERE placeID = $id";
    }
     $updateResult = mysqli_query($connection,$updateQuery);
        if($updateResult == 1)
   {
         echo "<script>window.location.href='/My Project/place';</script>";
        
   }
   
      
  }
?>
  
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Place Edit form</title>
     <link rel="stylesheet" href="css/all.css">
    <link rel="stylesheet" href="css/bootstrap.min.css">
     <link rel="stylesheet" href="../css/create_edit_form.css">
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
              <option value="<?php 
               echo $cityName['cityID']; 
                               ?> " <?php echo  $row['cityName']==$cityName['cityID'] ? "selected": "";  ?>>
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
            <input type="text" name="placeTitle" class="form-control" value="<?php echo $row['placeTitle']; ?>">
            </div>
            <br>

             <div>
            <label for="" class="form-label">Place Description : </label>
            <textarea name="placeDescription" id="" class="form-control" value=""><?php echo $row['placeDescription']; ?>
            </textarea>
            </div>
      <br>
             <div>
            <label for="" class="form-label">Place Image : </label>
            <input type="file" name="placeImage" class="form-control" >
            </div>
            <br>

            <div>
              <label for="" class="form-label">Price</label>
              <input type="text" name="price" class="form-control" value="<?php echo $row['price'];  ?>">
            </div>
            <br>

             <div>
             
              <input type="checkbox" name="isOffer" class="form-check-input" <?php echo $row['isOffer']==1?"checked":"" ;?> > Is any Offer?
         
            <div>
              <br>
              <!-- <div id="dis">
              <label for="" class="form-label">Discount</label>
                <input type="hidden" name="discount" class="form-control" value="<?php echo $row['discount'];  ?>">
              </div> -->
      <br>
            <div>
              <label for="" class="form-label">Offer Price</label>
                <input type="text" name="offerPrice" class="form-control" value="<?php echo $row['offerPrice'];  ?>"> 
            </div>
      <br>

            <div>
              <label for="" class="form-label">Time</label>
                <input type="text" name="time" class="form-control" value="<?php echo $row['time'];  ?>">
            </div>
           
           <br>
            <div>
                

               
            <input type="checkbox" name="status" value="1" class="form-check-input " <?php echo $row['placeStatus']==1?"checked":"" ;?>> Status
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


