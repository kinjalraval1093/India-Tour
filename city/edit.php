<?php 
$pageName="city";
include('../header.php');
require 'D:\KINJAL\server\htdocs\My Project\connection.php';

  $stateName = "SELECT * FROM statemaster";
  $stateResult = mysqli_query($connection,$stateName);



$id = $_GET['id'];
$query = "SELECT * FROM citymaster where cityID = $id";
$result = mysqli_query($connection,$query);
$row = mysqli_fetch_array($result);

if(isset($_POST['submit']))
{
    $sname = $_POST['stateName'];
    $cname = $_POST['cityName'];
    $status = $_POST['status'];
    


    $updateQuery = "UPDATE citymaster set stateName = '$sname',cityName = '$cname',cityStatus = '$status' WHERE cityID = $id ";
    
    $updateResult = mysqli_query($connection,$updateQuery);
  

    if($updateResult == 1)
    {
         echo "<script>window.location.href='/My Project/city';</script>";
    }


}
?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>City Edit form</title>
     <link rel="stylesheet" href="css/all.css">
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="../css/create_edit_form.css">
   
</head>
<body>
  <div class="container">
    <div class="row">
      <div class="col-md-12 d-flex justify-content-center align-items-center">
           <div class="edit_form border border-1 px-5 py-5 shadow bg-white mb-5">
     <form action="" method="post">

     <br>
              <div>
            <label for="" class="form-label">City Name : </label>
            <input type="text" name="cityName" class="form-control" value="<?php echo $row['cityName']; ?>">
            </div>
            
             <br>
            <div>
            <label for="" class="form-label">Select State : </label>
           <select name="stateName" id="" class="form-select " >
            <?php
              $stateResult = mysqli_query($connection,$stateName);
              while($stateName = mysqli_fetch_array($stateResult))
              {
                ?>
              <option value="<?php 
               echo $stateName['stateID']; 
                               ?> " <?php echo  $row['stateName']==$stateName['stateID'] ? "selected": "";  ?>>
                <?php echo $stateName['stateName']; ?>
              </option>
            <?php    
              }

            ?>
            
           </select>
            </div>

  <br>
         
            <div>
              <input type="checkbox" name="status" value="1" class="form-check-input"
              <?php echo $row['cityStatus']==1?"checked":"" ;?> > Status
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
  include('../footer.php');
 ?>
</body>
</html>