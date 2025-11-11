<?php 
   $pageName="guide";

   include('../header.php');
   require 'D:\KINJAL\server\htdocs\My Project\connection.php';
    $place = "SELECT * FROM placemaster";
    $placeResult = mysqli_query($connection, $place);

    $city = "SELECT * FROM citymaster";
    $cityResult = mysqli_query($connection, $city);

    $guide = "SELECT * FROM guidemaster";
    $guideResult = mysqli_query($connection, $guide);

    
  
  if(isset($_POST['submit']))
  {
   
     $pname = $_POST['placeName'];
     $bname = $_POST['bookingName'];
     $bemail = $_POST['bookingEmail'];
     $bcont = $_POST['bookingContact'];
     $date = $_POST['bookingDate'];
     $lang = $_POST['bookingLanguage'];
     $price = $_POST['bookingPrice'];
     $offerPrice = $_POST['book_offer_price'];
    
    
      
     $status = false;
    if(isset($_POST['status'])){
      $status=true;
   }

    $query = "INSERT INTO bookingmaster (cityName,placeName,guideName,bookingName,bookingEmail,bookingContact,bookingDate,bookingPrice,book_offer_price,bookingLanguage,bookingStatus) values('$cname','$pname','$gname','$bname','$bemail','$bcont','$date','$lang','$price','$offerPrice','$status')";
    $result = mysqli_query($connection,$query);
    echo "<h4 style='color: #008000; text-align:center;margin-top:10px;'>Record Inserted successfully...</h4>";
    }

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>booking Create form</title>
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
            <label for="" class="form-label">Select City : </label>
            <select  id="" class="form-select " name="cityName"> 
             <option value="">Select City of India</option>
               <?php
              $cityResult = mysqli_query($connection,$city);
              while($city = mysqli_fetch_array($cityResult))
              {
                ?>
              <option value="<?php echo $city['cityID']; ?>">
                <?php echo $city['cityName']; ?>
              </option>
            <?php
            }
            ?>
              
            </select>
        </div>
        <br>

         <div>
            <label for="" class="form-label">Select Place : </label>
            <select  id="" class="form-select " name="cityName"> 
             <option value="">Select Place of India</option>
               <?php
              $placeResult = mysqli_query($connection,$place);
              while($place = mysqli_fetch_array($placeResult))
              {
                ?>
              <option value="<?php echo $place['placeID']; ?>">
                <?php echo $place['placeTitle']; ?>
              </option>
            <?php
            }
            ?>
              
            </select>
        </div>
        <br>
         <div>
            <label for="" class="form-label">place Name : </label>
            <input type="text" name="guideName" class="form-control">
            </div>  
        <br>

         <div>
            <label for="" class="form-label">Guide Name : </label>
            <input type="text" name="guideName" class="form-control">
            </div>
        <br>

          <div>
            <label for="" class="form-label">Guide Contact : </label>
            <input type="text" name="guideContact" class="form-control">
            </div>
        <br>
      
        <br>
       
        <br>
        <div>
        <label for="" class="form-label">Guide is Free </label>
    <div class="form-check form-check-inline">
  <input class="form-check-input" type="radio" name="guideIsFree" value="1">
     
    Yes
  
<div class="form-check form-check-inline">
  <input class="form-check-input" type="radio" name="guideIsFree"  value="0" >
      No 
</div>
        </div>
         <br>
           
        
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
