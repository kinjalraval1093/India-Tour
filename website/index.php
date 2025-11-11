
<?php

require('D:\KINJAL\server\htdocs\My Project\website\connection.php');
$query = "SELECT * from statemaster LIMIT 8";
$result = mysqli_query($connection, $query);

?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Homepage</title>
  <link rel="stylesheet" href="../css/bootstrap.min.css">
  <link rel="stylesheet" href="../css/all.css">
  <link rel="stylesheet" href="css/homepage.css">
  <link rel="stylesheet" href="css/owl.carousel.css">
  <link rel="stylesheet" href="css/owl.theme.default.min.css">
  <!-- <link rel="stylesheet" href="css/owl.theme.green.css"> -->
</head>
<style>
    #top{
            position:fixed;
            right: 35px;
            bottom: 55px;
            -display: none;
        }
        .carousel-item img 
   {
     filter: brightness(48%) contrast(100%);
   }
  

</style>
<body>
     <a href="#" class="btn btn-secondary rounded-pill" id="top">
        <i class="fa-solid fa-arrow-down-long"></i>
     </a>
 <?php
 include('header.php');
 ?>

  <!-- slider section end -->
   <?php
   include('slider.php'); 
   ?>
  <!-- slider section end -->

 

  <!-- About us section start -->
  <div class="container-fluid">
    <div class="row mt-5 px-5 py-3 bg-light">
      <h3 class="text-center mb-3">About Us</h3>
       <div class="underline mx-auto mb-5  text-center rounded" style="width: 60px; height: 4px; background-color: rgb(189, 19, 212);"></div>
      <div>
        <p style="text-align:justify;">India is part of the continent of Asia. Most of India forms a peninsula, which means it is surrounded by
          water on three sides. The world's highest mountain range, the Himalaya, rises in the north. The southeast is
          bordered by the Bay of Bengal, and the southwest is bordered by the Arabian Sea.</p>

        <p style="text-align:justify;"> India's terrain varies widely, from the Thar Desert in the west to jungles in the northeast. A fertile area
          called the Ganges Plain covers much of northern India. This formation was created from soil that was deposited
          by rivers running from the Himalaya. In some places, this layer of silt is over 25,000 feet (7,620 meters)
          deep.</p>
      </div>

      <div>
        <p style="text-align:justify;"> Society throughout India is divided into social ranks, called castes. Caste is determined by birth and there
          is almost no way to change it. High castes include priests, landowners, and soldiers. So-called Untouchables
          have no caste and do the most menial jobs.</p>
        <p style="text-align:justify;">India is the world's largest democracy. It has a president, a prime minister, and a parliament. The country
          is divided into 28 states and 8 union territories. Each state has its own government.</p>
        <p style="text-align:justify;">India is a very spiritual country. It has no official religion, but more than 80 percent of Indians are
          Hindu. About 13 percent are Muslim. Other religions include Buddhism, Sikhism, and Jainism, which all began in
          India.</p>
      </div>



    </div>
  </div>

  <!-- About us section start -->

  <!-- state section start -->

  <div class="container-fluid py-3" style="background-image: url(../image/body.jpg);" >
   
    <div class="row mt-5" >
      <h3 class="text-center text-white ">Regions in India</h3>
       <div class="underline mx-auto mb-5  text-center rounded" style="width: 60px; height: 4px; background-color: rgb(209, 212, 19);"></div>
    </div>
   
        <div class="regions px-5 py-5">
          <div class="row mt-3">
           <?php 
              $result = mysqli_query($connection,$query);
              while($data = mysqli_fetch_array($result))
              {

            ?>
  
      <div class="col-sm-3 mb-3">
        <div class="card border border-2 border-info">
          <img src="../image/<?php echo $data['stateImage']; ?>" alt="" class="card-img-top d-block m-0">

          <h5 class="mb-0">  
          <a href="/My Project/website/city.php?id=<?php echo $data['stateID']; ?>" class="text-decoration-none text-white">  <?php echo $data['stateName']; ?></a>
          </h5>
        </div>
      </div>

   <?php
    }
    ?>
    </div>
    </div>
    <div class="text-center my-5">
 <a href="state.php" class="btn btn-outline-warning rounded rounded-5 shadow text-center" >Discover more State</a>  
    </div>
    
   </div>
    
   
  </div>
  </div>
  </div>
 


  <!-- state section end -->

  <!-- place section start -->

  <?php
   include('carousel.php');

  ?>
  <!-- place section end -->

  
  <!-- contact section start  -->

      <div class="container-fluid contact">
        <div class="row">
             <h3 class="text-center mt-3 text-white">Contact Us</h3>
              <div class="underline mx-auto mb-5  text-center rounded" style="width: 60px; height: 4px; background-color: rgb(217, 239, 21);"></div>
        </div>
        <div class="row">
          <div class="col-md-6 p-5">
            <h5 class="text-center text-white">
              India Tourism
            </h5>
            <p class=" my-3 text-white" style="text-align: justify">India is a country that attracts millions of tourists every year and is considered one of the most popular tourist
               destinations in the world. These visitors are attracted to its natural beauty and cultural heritage. It has many
                historic sites as well like the Taj Mahal, Golden Temple, Red Fort, etc. With so much to offer, it’s no surprise 
                that tourism is one of the main sources of revenue for the country! ndia is a vast country with a lot to offer. Therefore, it comes as no surprise that millions of people pay India a visit every year. The country offers a variety of sights and sounds to enjoy, from the vibrant cities to the peaceful countryside. With its diversity of tourist attractions, India is also known for yoga and meditation. From the snow-capped Himalayas to the tropical beaches of Goa, from the wildlife of Assam to the largest tea field of Kerala, there is something new in every corner of this country. Moreover, with major cities such as Mumbai, Bangalore, Chandigarh, and Delhi being so well connected by air, road, and rail networks from across the globe, it’s easy to get around and explore some of the most iconic landmarks in India.</p>

          </div>
          <div class="col-md-6 px-5 mb-5">
             <div class="contact_form border border-2 border-success rounded rounded-4 px-5 py-5 shadow bg-white  ">
                <form action="" method="post">
                     <div>
            <label for="" class="form-label">Your Name : </label>
            <input type="text" name="name" class="form-control">
            </div>
            <br>
              <div>
            <label for="" class="form-label"> Email : </label>
            <input type="email" name="email" class="form-control">
            </div>
                                
              <br>     
                    
                  

                    <div>
            <label for="" class="form-label">Message : </label>
            <textarea name="message" id="" class="form-control"></textarea>
            </div>
                    
<br>
                    <button class=" btn btn-primary w-100" type="submit" name = "submit" >Send Message</button>
                </form>
            </div>
       
          </div>
        </div>

      </div>
  <!-- contact section end -->

  


 <?php
   include('footer.php');
 ?>
 <script src="jquery/jquery-3.7.1.js"></script>  
  <script src="js/bootstrap.bundle.min.js"></script>
  <script src="js/owl.carousel.min.js"></script>

</body>
</html>



     
   

 <script src="jquery-3.7.1.js"></script>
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



  <!-- <script src="https://code.jquery.com/jquery-3.7.1.min.js"
    integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script> -->
  <script src="jquery/jquery-3.7.1.js"></script>  
  <script src="js/bootstrap.bundle.min.js"></script>
  <script src="js/owl.carousel.min.js"></script>


  <script>
    $('.owl-carousel').owlCarousel({
      loop: true,
      margin: 10,
      nav: false,
      dots:true,
      autoplay:true,
      autoplayTimeout:5000,
      stagePadding:30,
      smartSpeed:450,
      responsive: {
        0: {
          items: 1
        },
        600: {
          items: 3
        },
        1000: {
          items: 4
        }
      }
    })

  </script>
</body>

</html>