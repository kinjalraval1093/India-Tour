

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
            z-index: 99;
            -display: none;
        }
</style>

<body>
   <a href="#" class="btn btn-secondary rounded-pill " id="top">
        <i class="fa-solid fa-arrow-down-long"></i>
     </a>
  <!-- nav section start -->
  <nav class="navbar header navbar-expand-lg  text-white">
    <div class="container">

      <a class="navbar-brand" href="#">
        <img src="images/Incredible_India_campaign_logo.png" alt="" width="170" height="50">
      </a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbar">
        <span class="navbar-toggler-icon bg-white border-0 shadow-none rounded-1"></span>
      </button>
      <div class="collapse navbar-collapse" id="navbar">
        <ul class="navbar-nav m-auto mb-2 mb-lg-0 gap-2 text-center">
          <li class="nav-item">
            <a class="nav-link active" href="index.php">Home</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="about.php">About Us</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="state.php">Destination</a>
          </li>

         
          <li class="nav-item">
            <a class="nav-link" href="contact.php">Contact</a>
          </li>
          <li class="nav-item dropdown ">
            <a class="nav-link dropdown-toggle" href="" id="navbarDropdown" role="button" data-bs-toggle="dropdown">
              <i class="fa-solid fa-user"></i>
            </a>
            <ul class="dropdown-menu">
              <?php
              session_start();
              if(!isset($_SESSION['registerEmail'])) {
              ?>
              <li><a class="dropdown-item" href="login.php">Login</a></li>
              <li><a class="dropdown-item" href="user_registration.php">Registration</a></li>
              
              <?php
          } else {
                ?>
                <li><a class="dropdown-item" href="profile.php">Profile</a></li>
                <li><a class="dropdown-item" href="logout.php">Logout</a></li>
                <?php
              }
              ?>
              <!-- <li><hr class="dropdown-divider"></li>
            <li><a class="dropdown-item" href="#"></a></li> -->
            </ul>
          </li>

        </ul>
        <form class="d-flex ms-3" method="get" action="search.php">
          <input class="form-control me-2" type="search" name="search_place" placeholder="Search Place Here...">
           <button class="btn btn-warning rounded rounded-5" type="submit" name="search">Search</button>
        </form>
      </div>
    </div>
  </nav>
  <!-- nav section end -->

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

    </body>
</html>