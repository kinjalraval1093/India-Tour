<style>
  /* hover style */
  .btn-outline-info:hover {
    color: white !important;
  }
</style>
<?php
include('header.php');
require('D:\KINJAL\server\htdocs\My Project\website\connection.php');
$query = "SELECT * from statemaster";
$esult = mysqli_query($connection, $query);

$rQuery = "SELECT distinct regionName from regionmaster";
$rResult = mysqli_query($connection, $rQuery);

$rsQuery = "SELECT * FROM regionmaster join statemaster on regionmaster.state_name = statemaster.stateName";
$rsResult = mysqli_query($connection, $rsQuery);

$stQyery = "SELECT * FROM statemaster";
$stResult = mysqli_query($connection,$stQyery);
$rNo=0;

// $place = "SELCT * From Placemaster";
// $placeResult = mysqli_query($connection,$place);
?>


<!-- slider section start -->

  <?php
    include('slider.php');  
  ?>
  <!-- slider section end -->

 

  <!-- state section start -->

  <div class="container">
    <div class="row mt-2">
      <h3 class="text-center mt-5 ">States and Union Territories of India</h3>
       <div class="underline mx-auto mb-5  text-center rounded" style="width: 150px; height: 4px; background-color: rgb(173, 19, 212);"></div>

      <p style="text-align: justify;">India, a union of states, is a Sovereign, Secular, Democratic Republic with a Parliamentary system of Government. The President is the constitutional head of Executive of the Union. In the states, the Governor, as the representative of the President, is the head of Executive. The system of government in states closely resembles that of the Union. There are 28 states and 8 Union territories in the country. Union Territories are administered by the President through an Administrator appointed by him/her. From the largest to the smallest, each State/UT of India has a unique demography, history and culture, dress, festivals, language etc. This section introduces you to the various States/UTs in the Country and urges you to explore their magnificent uniqueness...</p>
    </div>
    <div class="row mt-4 text-center my-5 ">

    <div class="region d-flex justify-content-evenly">
      <?php
      $rNo = 0;
      $rResult = mysqli_query($connection,$rQuery);
      if(mysqli_num_rows($rResult)>0)
      {
        ?>
        
      
     <div class="btn-group" role="group">
    <button id="<?php echo $rNo; ?>" type="button" class="btn btn-outline-info dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false"  onclick="fetchStates('all')">
      All States
    </button>
    <ul class="dropdown-menu" aria-labelledby="<?php echo $rNo;?>">
     
      <?php
       while($rs = mysqli_fetch_array($rsResult)){
          
            ?>
          <li><a class="dropdown-item" href="#" >
            <?php echo $rs['state_name']; ?>
          </a></li>
          <?php
          }
        }
          ?>
    
    </ul>
  </div>
      <?php
        while($r = mysqli_fetch_array($rResult)) {
          $rNo++;
          $rsResult = mysqli_query($connection, $rsQuery);
          $regionName = $r['regionName'];
          $rName = str_replace(' ', '_', $regionName);
          
          ?>
          <div class="btn-group" role="group">
    <button id="btnGroupDrop<?php echo $rNo; ?>" type="button" class="btn btn-outline-info dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false" onclick="fetchStates('<?php echo $rName; ?>')">
     <?php echo $regionName; ?>
    </button>
    <ul class="dropdown-menu" aria-labelledby="btnGroupDrop<?php echo $rNo; ?>" onclick="fetchplace('')">
      <?php
        while($rs = mysqli_fetch_array($rsResult)){
          if($regionName == $rs['regionName']) {
            ?>
          <li><a class="dropdown-item" href="city.php?id=<?php echo $rs['stateID']; ?>" >
            <?php echo $rs['state_name']; ?>
          </a></li>
          <?php
          }
          
        }
      ?>
    
      
    </ul>
  </div>
          <?php
        }
      ?>
     
    

 
    </div>
  </div>
</div>
<div class="container-fluid px-5 py-5" style="background-image: url(../image/body.jpg);" >
    <div class="regions">
    <div class="row mt-5">

     <?php 
              $result = mysqli_query($connection,$query);
              while($data = mysqli_fetch_array($result))
              {
                   $regionName = $data['regionName'];
                    $rName = str_replace(' ', '_', $regionName);
            ?>
  
      <div class="col-sm-3 mb-3 state <?php  echo $rName; ?>">
        <div class="card border border-2 border-info">
          <img src="../image/<?php echo $data['stateImage']; ?>" alt="" class="card-img-top">

          <h5 class="mb-0">  
          <a href="/My Project/website/city.php?id=<?php echo $data['stateID']; ?>">  <?php echo $data['stateName']; ?></a>
          </h5>
        </div>
      </div>

   <?php
    }
    ?> 
    </div>
  </div>
</div>

  


  <!-- state section end -->

<?php
include('footer.php')
?>

 <script src="js/bootstrap.bundle.min.js"></script>
 <script src="jquery-3.7.1.js"></script>
<script>
   function fetchStates(region) {
    if(region == 'all') {
           $(".state").show();
        }
        else{
          $(".state").hide();
           $("."+region).show();
        }
      }
        $(window).on("scroll",function()
    {
        if($(this).scrollTop()>150)
        {
            $("#top").fadeIn("slow")
        }
        else
        {
            $("#top").fadeOut("slow")
        }
    })

    
</script>
 
    <script>

        $(window).on("scroll",function()
    {
        if($(this).scrollTop()>150)
        {
            $("#top").fadeIn("slow")
        }
        else
        {
            $("#top").fadeOut("slow")
        }
    })

    
    </script>