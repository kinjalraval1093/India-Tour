  <?php
  session_start();
  include('header.php');
  include('slider.php');
  require('D:\KINJAL\server\htdocs\My Project\website\connection.php');

  $id = $_GET['id'];

  $placeQuery = "select * from placemaster where placeID = '$id'";
  $placeResult= mysqli_query($connection,$placeQuery);
  $placeData= mysqli_fetch_assoc($placeResult);
  $placename = $placeData['placeTitle'];
  $gallaryQuery = "SELECT * FROM gallary where placeTitle= '$id'";
  $gallaryResult = mysqli_query($connection, $gallaryQuery);

  $place = "SELECT * FROM placemaster where cityName = {$placeData['cityName']}";
  $ptResult = mysqli_query($connection, $place);



      $city = "SELECT * FROM citymaster";
      $cityResult = mysqli_query($connection, $city);
      $cityData = mysqli_fetch_assoc($cityResult);

      $guide = "SELECT * FROM guidemaster";
      $guideResult = mysqli_query($connection, $guide);

      $guideLanguage = ["English", "Hindi", "Gujarati", "Marathi", "Bengali", "Punjabi", "Tamil", "Telugu", "Kannada", "Malayalam", "Odia", "Urdu", "Assamese","Other"];
      


  if(isset($_POST['submit']))
    {
      $pname = implode(",", $_POST['placeTitle']);
     
      $bname = $_POST['bookingName'];
      $email = $_POST['bookingEmail'];
      $cont = $_POST['bookingContact'];
      $date = $_POST['bookingDate'];
      $lang = implode(",",$_POST['lang']);
      $status = "Pending"; 
    

      $query = "INSERT INTO bookingmaster (placeName,bookingName,bookingEmail,bookingContact,bookingDate,bookingLanguage,bookingStatus) values('$pname','$bname','$email','$cont','$date','$lang','$status')";
      $result = mysqli_query($connection,$query);
      
    
      }
      if(isset($_SESSION['registerID'])){
      $id = $_SESSION['registerID'];
      $register_query = "SELECT * FROM user_register where registerID = $id";
      $registerResult = mysqli_query($connection,$register_query);
      $row = mysqli_fetch_array($registerResult);
      }
      
    

      
  ?>
  <link rel="stylesheet" href="css/owl.carousel.css">
  <link rel="stylesheet" href="css/owl.theme.default.min.css">


  <body>
    <div class="container-fluid bg-light">
      <div class="row ">
        <div class="text-center">
          <h3 class="text-center text-danger my-5">
            <?php echo $placeData['placeTitle']; ?>
          </h3>
        </div>
      </div>

      <div>

        <?php 
                $result = mysqli_query($connection,$placeQuery);
                while($data = mysqli_fetch_array($result))
                {
                    $placeTitle = $data['placeTitle'];
                      $rName = str_replace(' ', '_', $placeTitle);
              ?>
        <div class="row px-5 py-5">
          <div class="place_img col-md-7">
            <div class="text-center <?php  echo $rName; ?>">

              <img src="../image/<?php echo $data['placeImage']; ?>" alt="" widht="350" height="350"
                class="border  rounded-2  shadow-lg object-fit-cover">


            </div>
          </div>
          <div class="place_des col-md-5">
            <div class="des">

              <?php echo $placeData['placeDescription'];  ?>
            </div>
            <?php
        if(isset($_SESSION['registerID'])){
          ?>
            <div class="price my-3 border-top border-2 pt-3">

              <h4 class="">
                Price : <span class="text-primary">
                  <?php echo $placeData['price'];  ?> Rs
                </span>
              </h4>

              <h5 class="">Offer Price :
                <span class="text-primary">
                  <?php echo $placeData['offerPrice'];  ?> Rs
                </span>
              </h5>
              <h5 class="">Time:
                <span class="text-primary">
                  <?php echo $placeData['time'];  ?>
                  hours
                </span>
              </h5>



            </div>
            <?php
    }
    ?>
          </div>

        </div>
        <?php
      }
      ?>

        <div class="text-center">
          <?php
        if(isset($_SESSION['registerID'])){
          ?>
          <button type="button" class="btn btn-danger my-3" data-bs-toggle="modal" data-bs-target="#exampleModal"
            id="book_guide">Book a Guide</button>
          <?php
        }
        
        ?>
          <!-- Button trigger modal -->

        </div>



        <!-- Modal -->
        <div class="modal fade " id="exampleModal">
          <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
            <div class="modal-content">
              <div class="modal-header text-center mt-0">
                <h1 class="modal-title  fs-5" id="exampleModalLabel">Book a Guide</h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
              </div>

              <div class="modal-body  bg-light  d-flex ">
                <div class="row ">
                  <div class="guide_form  border border-1 py-3 px-5 shadow rounded-2 ">
                    <form action="" method="post">

                      <div class="mb-3">
                        <label for="" class="form-label">Select Place:</label>
                        <div class="dropdown " data-control="checkbox-dropdown">

                          <label class="dropdown-label form-select "></label>

                          <div class="dropdown-list " style="z-index: 999;">
                            <a href="#" data-toggle="check-all" class="dropdown-option">
                              Check All
                            </a>
                            <?php
                
                while($place = mysqli_fetch_array($ptResult))
                {              
                ?>
                            <label class="dropdown-option">
                              <input 
                              onclick="setLocation
                              (<?php echo $place['placeID'] ?>,
                              '<?php echo $place['placeTitle'] ?>',
                              <?php echo $place['price'] ?>,
                                <?php echo $place['offerPrice'] ?>,
                                <?php echo $place['isOffer'] ?>)"
                                
                              type="checkbox" name="placeTitle[]" 
                              id="<?php echo $place['placeID'] ?>" 
                              value="<?php echo $place['placeID']; ?>" 
                              <?php echo  
                                $placename==$place['placeTitle']? "checked" : "" ; ?>>

                              <?php echo $place['placeTitle']; ?>
                              <span class="float-end">
                                
    <?php if (!empty($place['offerPrice']) && $place['offerPrice'] < $place['price']) { ?>
      <span class="text-muted text-decoration-line-through">
        <?php echo $place['price']; ?> Rs
      </span>
      <span class="text-success fw-bold ms-2">
        <?php echo $place['offerPrice']; ?> Rs
      </span>
    <?php } else { ?>
      <span class="text-primary">
        <?php echo $place['price']; ?> Rs
      </span>
    <?php } ?>
  </span>


                              <!-- <span class="text-success float-end">
                                Price:
                                <?php echo $place['price'];?> Rs
                                <span class="text-danger float-end mx-3">
                                  <?php echo $place['offerPrice'];?> Rs
                                </span> 
                              </span> -->


                            </label>
                            <?php
              }
              ?>

                          </div>

                        </div>
                      </div>


                      <div class="row">
                        <div class="col-md-6">


                          <div class="mb-3">
                            <label for="name" class="form-label">Name :</label>
                            <input type="text" class="form-control" id="name" name="bookingName" required>
                          </div>
                          <div class="mb-3">
                            <label for="email" class="form-label">Email :</label>
                            <input type="email" class="form-control" id="email" name="bookingEmail" required>
                          </div>

                        </div>

                        <div class="col-md-6">
                          <div class="mb-3">
                            <label for="phone" class="form-label">Contact :</label>
                            <input type="text" class="form-control" id="phone" name="bookingContact" required>
                          </div>
                          <div class="mb-3">
                            <label for="date" class="form-label">Date</label>
                            <input type="date" class="form-control" id="date" name="bookingDate" required>
                          </div>
                        </div>
                      </div>






                      <div class="mb-3">
                        <label for="" class="form-label">Guide Language :</label>
                        <br>
                        <?php
                  foreach($guideLanguage as $language){
                    ?>
                        <input type="checkbox" name="lang[]" value="<?php echo $language;  ?>"
                          class="form-check-input mx-2">
                        <?php echo $language; ?><br>

                        <?php
                  }
                ?>
                      </div>
                      <div>
                      </div>
                  </div>
                  <div class="modal-footer">
                    <button type="submit" name="submit" class="btn btn-primary" onclick="insert();">Submit</button>
                    <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Cancel</button>

                  </div>
                  </form>
                </div>
                <div class="price  ms-5 border-start border-2 ps-5">

                  <h5 class="text-primary text-decoration-underline ms-5 mb-3">Place Price Details</h5>

                  <div class="ms-5 ">
                    <ul id="slocations"></ul>
                  
                    <div class="d-flex justify-content-between pt-3">
                      <h5 class="text-danger">Total Price :</h5>
                    <span id="totalPrice" class=""></span>
                  </div>
                  
                    <!-- <?php 
                    $placeResult = mysqli_query($connection,$placeQuery);
                    while($data = mysqli_fetch_array($placeResult))
                    {
                    ?>
                    <p class="text-secondary"> <span class="text-dark">
                        <?php echo $data['placeTitle']; ?> :
                      </span>
                      <?php echo $data['price']; ?> Rs
                    </p>
                    <?php
                    }
                    ?> -->
                  </div>
                </div>

              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- place section start -->

      <div class="container-fluid atraction">

        <div class="row mt-5 ">
          <h3 class="text-center">Attraction Of
            <?php echo $placeData['placeTitle']; ?>
          </h3>
        </div>

        <?php 
              $gallaryResult = mysqli_query($connection,$gallaryQuery);
                while($data = mysqli_fetch_array($gallaryResult))
                {
                    ?>
        <!-- <img src="../image/<?php echo $data['placeImage']; ?>" alt="" class="card-img-top" height="300" width="100"> -->
        <?php
                    
              ?>
        <div class="row mt-5">
          <div class="owl-carousel owl-theme">
            <?php
          $gallaryResult = mysqli_query($connection,$gallaryQuery);
          while($data = mysqli_fetch_array($gallaryResult)){
  ?>
            <div class="item <?php   ?>">

              <img src="../image/<?php echo $data['placeImage']; ?>" alt="" class="rounded-2">


            </div>
            <?php
          }
          ?>


          </div>
        </div>
        <?php
      }
      ?>
      </div>



      <!-- place section end -->


      <?php
      include('footer.php');
      ?>


      <script src="jQuery/jquery-3.7.1.js"></script>
      <script src="js/bootstrap.bundle.min.js"></script>
      <script src="js/owl.carousel.min.js"></script>



      <script>

        (function ($) {
          var CheckboxDropdown = function (el) {
            var _this = this;
            this.isOpen = false;
            this.areAllChecked = false;
            this.$el = $(el);
            this.$label = this.$el.find('.dropdown-label');
            this.$checkAll = this.$el.find('[data-toggle="check-all"]').first();
            this.$inputs = this.$el.find('[type="checkbox"]');
            this.$searchInput = this.$el.find('.search-input');
            this.$options = this.$el.find('.dropdown-option');

            this.onCheckBox();

            this.$label.on('click', function (e) {
              e.preventDefault();
              _this.toggleOpen();
            });

            this.$checkAll.on('click', function (e) {
              e.preventDefault();
              _this.onCheckAll();
            });

            this.$inputs.on('change', function (e) {
              _this.onCheckBox();
            });

            this.$searchInput.on('input', function () {
              _this.filterOptions();
            });

            // Hide search input initially
            this.$searchInput.hide();
          };

          CheckboxDropdown.prototype.onCheckBox = function () {
            this.updateStatus();
          };

          CheckboxDropdown.prototype.updateStatus = function () {
            var checked = this.$el.find(':checked');

            this.areAllChecked = false;
            this.$checkAll.html('Select All');

            if (checked.length <= 0) {
              this.$label.html('Select');
            } else if (checked.length === 1) {
              this.$label.html(checked.parent('label').text());
            } else if (checked.length === this.$inputs.length) {
              this.$label.html('All Selected');
              this.areAllChecked = true;
              this.$checkAll.html('Unselect All');
            } else {
              this.$label.html(checked.length + ' Selected');
            }
          };

          CheckboxDropdown.prototype.onCheckAll = function (checkAll) {
            if (!this.areAllChecked || checkAll) {
              this.areAllChecked = true;
              this.$checkAll.html('Uncheck All');
              this.$inputs.prop('checked', true);
            } else {
              this.areAllChecked = false;
              this.$checkAll.html('Check All');
              this.$inputs.prop('checked', false);
            }

            this.updateStatus();
          };

          CheckboxDropdown.prototype.toggleOpen = function (forceOpen) {
            var _this = this;

            if (!this.isOpen || forceOpen) {
              this.isOpen = true;
              this.$el.addClass('on');
              this.$searchInput.show(); // Show search input when dropdown is opened
              $(document).on('click', function (e) {
                if (!$(e.target).closest('[data-control]').length) {
                  _this.toggleOpen();
                }
              });
            } else {
              this.isOpen = false;
              this.$el.removeClass('on');
              this.$searchInput.hide(); // Hide search input when dropdown is closed
              $(document).off('click');
            }
          };

          CheckboxDropdown.prototype.filterOptions = function () {
            var searchTerm = this.$searchInput.val().toLowerCase();

            this.$options.each(function () {
              var optionText = $(this).text().toLowerCase();
              var isVisible = optionText.includes(searchTerm);
              $(this).toggle(isVisible);
            });
          };

          var checkboxesDropdowns = document.querySelectorAll('[data-control="checkbox-dropdown"]');
          for (var i = 0, length = checkboxesDropdowns.length; i < length; i++) {
            new CheckboxDropdown(checkboxesDropdowns[i]);
          }
        })(jQuery);
      </script>

      <script>
      $(document).ready(function(){
        var pTitle = '<?php echo $placeData['placeTitle']; ?>';
          var pId= '<?php echo $placeData['placeID']; ?>';
          var price = '<?php echo $placeData['price']; ?>';
          var oPrice = '<?php echo $placeData['offerPrice']; ?>';
          var isOffer = '<?php echo $placeData['isOffer']; ?>';
          setLocation(pId,pTitle,parseInt(price),parseInt(oPrice),isOffer);
         
          
        });

        $('.owl-carousel').owlCarousel({
          loop: true,
          margin: 10,
          nav: false,
          dots: true,
          autoplay: true,
          autoplayTimeout: 2000,
          stagePadding: 30,
          smartSpeed: 450,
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
        });

        
        var locations = [];
        var totalPrice=0;
        
      
        function setLocation(placeId,placeTitle,price,offerPrice,isOffer){
             
          totalPrice=0;
          document.getElementById('slocations').innerHTML="";
          if(offerPrice==0)
          {
            locations.push({placeId:placeId,placeTitle:placeTitle,price:price});
            
          }
          else{
            locations.push({placeId:placeId,placeTitle:placeTitle,price:offerPrice});
          
          }
           
          locations.forEach(function(location){
          totalPrice=totalPrice+location.price;
          var str = '<li>' + location.placeTitle + ' : ' + location.price + ' Rs</li>';
          document.getElementById('slocations').innerHTML += str;
                   
          });
          
          document.getElementById('totalPrice').innerHTML = totalPrice + ' Rs';
         
          
        
        }

        function removeLocation(placeId,placeTitle,price,offerPrice,isOffer)
        {
          totalPrice=0;
          document.getElementById('slocations').innerHTML="";
          locations = locations.filter(function(location){
            return location.placeId !== placeId;
          });   
          locations.forEach(function(location){
            var str = '<li>' + location.placeTitle + ' : ' + location.price + ' Rs</li>';
            document.getElementById('slocations').innerHTML += str;
          
            });
            document.getElementById('totalPrice').innerHTML = totalPrice + ' Rs';
        }
      

      </script> 

  </body>

  </html>