<?php
include('header.php');
include('slider.php');
require('D:\KINJAL\server\htdocs\My Project\website\connection.php');

$id = $_GET['id'];
$stateQuery = "select * from statemaster where stateID=$id";
$stateResult = mysqli_query($connection,$stateQuery);

$cityQuery = "SELECT * FROM citymaster where stateName = $id LIMIT 8 ";
$cityResult = mysqli_query($connection, $cityQuery);

$cQuery = "SELECT * From citymaster";
$cResult = mysqli_query($connection , $cQuery);

$pQuery = "SELECT * from placemaster";
$pResult = mysqli_query($connection,$pQuery) ;

$region = "SELECT * from regionmaster";
$regionResult = mysqli_query($connection,$region) ;

$cityData = mysqli_fetch_assoc($cityResult);
$stateData = mysqli_fetch_assoc($stateResult);
$regionData = mysqli_fetch_assoc($regionResult);







?>


<body >
    <div class="container">
       
        <div class="row">
            <div class="text-center">
                <h3 class="text-center mt-5">
                    <?php echo $stateData['stateName']; ?>
                </h3>
                <div class="underline mx-auto mb-5  text-center rounded" style="width: 60px; height: 4px; background-color: rgb(173, 19, 212);"></div>
            </div>
        </div>
        <div class="row mt-3 " style="position:relative;">
           
            
            <div class="col-md-6 text-enter d-flex">
                
               <img src="../image/<?php echo $stateData['map_image']; ?>" width="600" height="430" class="rounded rounded-3 shadow">
            </div>
             <div class="col-md-6 h-75 border border-1 bg-secondary text-white p-4   rounded rounded-3 shadow" style="position:absolute;left:52%;top:14%;">
            <p   style="text-align: justify;">
                <?php echo $stateData['stateDESC'];
                  ?>
                 </p>
        </div>

        
        </div>

        
    <div class="regions">
    <div class="row mt-5">
        <h3 class="text-center mt-5">Cities of <?php echo $stateData['stateName'] ?></h3>
     <div class="underline mx-auto mb-5  text-center rounded" style="width: 60px; height: 4px; background-color: rgb(173, 19, 212);"></div>   
    </div>    
    
            
     
    <div class="row">
     <?php 
              $cityResult = mysqli_query($connection,$cityQuery);
              while($data = mysqli_fetch_array($cityResult))
              {

            ?>
  
      <div class="col-sm-3 mb-3 place ">
        <div class="card">
          <img src="../image/<?php echo $data['cityImage']; ?>" alt="" class="card-img-top">

          <h5 class="mb-0">
             <a href="/My Project/website/place.php?id=<?php echo $data['cityID']; ?> " onclick="fetchplace('')"> 
                  <?php echo $data['cityName']; ?>
              </a></h5>
        </div>
      </div>

   <?php
    }
    ?>
    </div>
   
    </div>
</div>
    <?php
    include('footer.php');
    ?>

    <script>
   function fetchplace(place) {
    if(place == 'all') {
           $(".place").show();
        }
        else{
          $(".place").hide();
           $("."+place).show();
        }
      }
</script>
</body>
</html>