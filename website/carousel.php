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
   
        .owl-carousel .item img 
   {
     filter: brightness(60%) contrast(100%);
   }
  
</style>
 <body>

 <!-- place section start -->
   
  <div class="container-fluid atraction">
     
    <div class="row mt-5 ">
      <h3 class="text-center">Attraction Of India</h3>
       <div class="underline mx-auto mb-5  text-center rounded" style="width: 60px; height: 4px; background-color: rgb(189, 19, 212);"></div>
    </div>
    <div class="row mt-5">
      <div class="owl-carousel owl-theme">
        <div class="item ">
          <img src="../image/ambaji1.jpg" alt="" class="rounded-2 ">
            <div class="content">
              <h5 class="text-center">Ambaji</h5>
            </div>
        </div>
        <div class="item">
          
            <img src="images/red-fort-delhi1-attr-hero.jpeg" alt="">
            <div class="content">
              <h5 class="text-center">Red Fort</h5>
            </div>
         
        </div>
        
        <div class="item">
          
            <img src="../image/golden1.jfif" class="d-block m-0" alt="">
            <div class="content">
              <h5 class="text-center">Golden Temple</h5>
            </div>
          
        </div>
        <div class="item">
          
            <img src="../image/rock1.jpeg" alt="">
            <div class="content">
              <h5 class="text-center">Rock Garden</h5>
            </div>
          
        </div>
        <div class="item">
          
            <img src="../image/roh1.jfif" alt="">
            <div class="content">
              <h5 class="text-center">Rohtang Pass</h5>
            </div>
          
        </div>
        <div class="item">
          
            <img src="../image/taj1.jfif" alt="">
            <div class="content">
              <h5 class="text-center">Taj Mahal</h5>
            </div>
          
        </div>
        <div class="item">
          
            <img src="../image/dzoku.jfif" alt="">
            <div class="content">
              <h5 class="text-center">Dzukou Valley</h5>
            </div>
          
        </div>
        <div class="item">
          
            <img src="../image/mahabodhi1.jfif" alt="">
            <div class="content">
              <h5 class="text-center">Mahabodhi Temple</h5>
            </div>
          
        </div>
        <div class="item">
          
            <img src="images/bodhgaya.jpg" alt="">
            <div class="content">
              <h5 class="text-center">Bodhgaya</h5>
            </div>
         
        </div>
        <div class="item">
          
            <img src="../image/hawa3.jfif" alt="">
            <div class="content">
              <h5 class="text-center">Hawa Mahal</h5>
            </div>
          
        </div>
        <div class="item">
          
            <img src="images/fatepur sikari.jpeg" alt="">
            <div class="content">
              <h5 class="text-center">fatehpur sikri</h5>
            </div>
         
        </div>

        <div class="item">
          
            <img src="../image/gateway1.jfif" alt="">
            <div class="content">
              <h5 class="text-center">Gateway Of India</h5>
            </div>
         
        </div>
      </div>
      
    </div>
  </div>
  <!-- place section end -->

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