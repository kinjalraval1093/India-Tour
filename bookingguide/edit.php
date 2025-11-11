<?php 
$pageName="bookingGuide";
include('../header.php');


require 'D:\KINJAL\server\htdocs\My Project\connection.php';

  $city = "SELECT * FROM citymaster";
  $cityResult = mysqli_query($connection,$city);

   $place = "SELECT * FROM placemaster";
  $placeResult = mysqli_query($connection,$place);

    $guide = "SELECT * FROM guidemaster";
  $guideResult = mysqli_query($connection,$guide);



$id = $_GET['id'];
$query = "SELECT * FROM bookingmaster where bookingID = $id";
$result = mysqli_query($connection,$query);
$row = mysqli_fetch_array($result);

if(isset($_POST['submit']))
{
    $cname = $_POST['cityName'];
     $pname = $_POST['placeName'];
     $gname = $_POST['guideName'];
     $bname = $_POST['bookingName'];
     $bemail = $_POST['bookingEmail'];
     $bcont = $_POST['bookingContact'];
     $date = $_POST['bookingDate'];
    $lang = isset($_POST['lang']) ? implode(",", $_POST['lang']) : '';
     $status = $_POST['status'];
    


    $updateQuery = "UPDATE bookingmaster set cityName = '$cname',placeName = '$pname',guideName = '$gname',bookingName = '$bname',bookingEmail = '$bemail',bookingContact='$bcont',bookingDate = '$date',bookingLanguage='$lang',bookingStatus = '$status' WHERE bookingID = $id ";
    
    $updateResult = mysqli_query($connection,$updateQuery);
  

    if($updateResult == 1)
    {
         echo "<script>window.location.href='/My Project/bookingGuide';</script>";
    }


}
?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Guide Edit form</title>
     <link rel="stylesheet" href="css/all.css">
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="../css/create_edit_form.css">
   
</head>
<body>
  <br><br><br><br><br>
  <div class="container">
    <div class="row">
      <div class="col-md-12 d-flex justify-content-center align-items-center">
           <div class="edit_form border border-1 px-5 py-5 shadow bg-white mb-5">
            <?php
           $oldlang = explode(",", $row['bookingLanguage']);
           $newlang = ["English", "Hindi", "Gujarati", "Marathi", "Bengali", "Punjabi", "Tamil", "Telugu", "Kannada", "Malayalam", "Odia", "Urdu", "Assamese"];
           ?>
     <form action="" method="post">
        <br>
            <div>
            <label for="" class="form-label">Select City : </label>
           <select name="cityName" id="" class="form-select " >
            <?php
              $cityResult = mysqli_query($connection,$city);
              while($city = mysqli_fetch_array($cityResult))
              {
                ?>
              <option value="<?php 
               echo $city['cityID']; 
                               ?> " <?php echo  $row['cityName']==$city['cityID'] ? "selected": "";  ?>>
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
           <select name="placeName" id="" class="form-select " >
            <?php
              $placeResult = mysqli_query($connection,$place);
              while($place = mysqli_fetch_array($placeResult))
              {
                ?>
              <option value="<?php 
               echo $place['placeID']; 
                               ?> " <?php echo  $row['placeName']==$place['placeID'] ? "selected": "";  ?>>
                <?php echo $place['placeTitle']; ?>
              </option>
            <?php    
              }

            ?>
            
           </select>
            </div>

            
              <br>
            <div>
            <label for="" class="form-label">Select Guide : </label>
           <select name="guideName" id="" class="form-select " >
            <?php
              $guideResult = mysqli_query($connection,$guide);
              while($guide = mysqli_fetch_array($guideResult))
              {
                ?>
              <option value="<?php 
               echo $guide['guideID']; 
                               ?> " <?php echo  $row['guideName']==$guide['guideID'] ? "selected": "";  ?>>
                <?php echo $guide['guideName']; ?>
              </option>
            <?php    
              }

            ?>
            
           </select>
            </div>

             <br>
              <div>
            <label for="" class="form-label">Booking Name : </label>
            <input type="text" name="bookingName" class="form-control" value="<?php echo $row['bookingName']; ?>">
            </div>
             <br>
              <br>
              <div>
            <label for="" class="form-label">Booking Email : </label>
            <input type="email" name="bookingEmail" class="form-control" value="<?php echo $row['bookingEmail']; ?>">
            </div>
            <br>
             <div>
            <label for="" class="form-label">Booking Contact : </label>
            <input type="text" name="bookingContact" class="form-control" value="<?php echo $row['bookingContact']; ?>">
            </div>

             <br>
             <div>
            <label for="" class="form-label">Booking Date : </label>
            <input type="date" name="bookingDate" class="form-control" value="<?php echo $row['bookingDate']; ?>">
            </div>
       
             <br>

             
          <div>
               <label for="" class="form-label">Booking Language :</label>
                <?php
       foreach ($newlang as $lang) {
       $isChecked = in_array($lang, $oldlang) ? "checked" : "";
            echo "<div class='form-check form-check-inline'>
              <input type='checkbox' name='lang[]' value='$lang' class='form-check-input' $isChecked>
              <label class='form-check-label'>$lang</label>
            </div>";
    }
    ?>
            </div> 
             <br>
             <div>
            <label for="" class="form-label">Booking Status : </label>
            <input type="text" name="status" class="form-control" value="<?php echo $row['bookingStatus']; ?>">
            </div>

  
      <br>
            <button class="btn btn-warning w-25 " type="submit" name="submit">Submit</button>

            <a href="index.php" class="btn btn-danger w-25 ms-5 ">Back</a>
           
        </form> 
</div>
      </div>
    </div>
  </div>
       

</body>
</html>