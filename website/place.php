<?php
include('header.php');
include('slider.php');
require('D:\KINJAL\server\htdocs\My Project\website\connection.php');

$id = $_GET['id'];
$cityQuery = "SELECT * from citymaster where cityID = $id";

$cityResult = mysqli_query($connection,$cityQuery);

$placeQuery = "SELECT * FROM placemaster where cityName=$id";
$placeResult = mysqli_query($connection, $placeQuery);

$placeData = mysqli_fetch_assoc($cityResult);

?>


<body>
    <div class="container">
        <!-- <div class="row">
            <div class="text-center">
                <h3 class="text-center text-danger mt-4 mb-2">
                    <?php echo $placeData['cityName']; ?>
                </h3>
                <div class="underline mx-auto mb-5  text-center rounded" style="width: 60px; height: 4px; background-color: rgb(189, 19, 212);"></div>
            </div>
        </div> -->
        <div class="row">
             <div>
            <!-- <p>
                <?php echo $placeData['placeDescription'];  ?>      </p> -->
        </div>

        
        

        
    <div class="regions t">
    <div class="row mt-5">
        <h3 class="text-center mt-3">Places of <?php echo $placeData['cityName'] ?></h3>
        <div class="underline mx-auto mb-5  text-center rounded" style="width: 60px; height: 4px; background-color: rgb(173, 19, 212);"></div>
         
    </div>     
    <div class="row">
    
              <?php 
              $result = mysqli_query($connection,$placeQuery);
              while($data = mysqli_fetch_array($result))
              {
                   $placeTitle = $data['placeTitle'];
                    $rName = str_replace(' ', '_', $placeTitle);
            ?>
  
      <div class="col-sm-3 mb-3 <?php  echo $rName; ?>">
        <div class="card">
          <img src="../image/<?php echo $data['placeImage']; ?>" alt="" class="card-img-top">

           <h5 class="mb-0">
             <a href="/My Project/website/place_desc.php?id=<?php echo $data['placeID']; ?> " >   <?php echo $data['placeTitle']; ?>
              </a></h5>
        
        </div>
      </div>

   <?php
    }
    ?>
    </div>
    <!-- <div class="row text-center my-5">
        <div>
            <a href="" class="btn btn-danger">View more</a>
        </div>
        
    </div> -->
    </div>
</div></div>
    <?php
    include('footer.php');
    ?>

    



</body>
</html>