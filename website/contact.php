
<?php

include('header.php');
include('slider.php');

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <!-- contact section start  -->
     <div class="container">
    
     <div class="row">
        <h3 class="text-center mt-5 mb-2">Contact Us</h3>
        <div class="underline mx-auto mb-5  text-center rounded" style="width: 60px; height: 4px; background-color: rgb(189, 19, 212);"></div>
      </div>
     

     <div class="row">
        <div class="col-md-12 px-5">
            <p class="text-center">We love to hear from you! Whether you have a question about our services, need assistance with your travel plans, or simply want to share your feedback, our team is here to help. Please feel free to reach out to us using the contact form below or through any of the provided contact details. We look forward to assisting you and making your experience with us exceptional!</p>
        </div>
        </div>
       
      
       <div class="row ">
        <div class="col-md-7 map  mr-2 ">
           <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3656.2887241190047!2d72.3738113105514!3d23.593976078688886!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x395c438e010fd7ad%3A0xa97bb52ab1b7204e!2sTCP%20India%20-%20IT%20and%20Software%20Training%20Institute%20in%20Mehsana!5e0!3m2!1sen!2sin!4v1757303888960!5m2!1sen!2sin" width="650" height="457" style="border:1px solid gray;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
        </div>
        <div class="col-md-5 cont_form  border border-1 px-5 py-5 shadow bg-white" >
            <h4 class="text-center mb-3">Get In Touch</h4>
            <form action="" method="post">
            
                <div class="mb-3">
                   <label for="" class="form-label">Your Name : </label>
                   <input type="text" name="name" class="form-control">
              </div>
                    
              <div class="mb-3">
            <label for="" class="form-label"> Email : </label>
            <input type="email" name="email" class="form-control">
            </div>
                                
           <div class="mb-3">
            <label for="" class="form-label">Message : </label>
            <textarea name="message" id="" class="form-control"></textarea>
            </div>
                    
            <button class=" btn btn-primary w-100" type="submit" name = "submit" >Send</button>
            </form>
            
            <div>
            </div>
           

    
            
   
          
           
               
            </div>
      </div>
     </div>
  <!-- contact section end -->
   <?php
include('footer.php');
   ?>

    <script src="js/bootstrap.bundle.min.js"></script>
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