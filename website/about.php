<?php
include 'header.php';
include 'slider.php';


?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us</title>
</head>
<body>
    <div class="container">
        <div class="row">
            <h3 class="text-center mt-5 mb-2">About Us</h3>
            <div class="underline mx-auto mb-5  text-center rounded" style="width: 60px; height: 4px; background-color: rgb(189, 19, 212);"></div>

             <img src="../gallary_image/Indiabanner.png" alt="" height="400px" width="100%  " class="mb-5">

            <p style="text-align:justify;">
                India is one of the oldest civilizations in the world with a kaleidoscopic variety and rich cultural heritage. It has achieved all-round socio-economic progress since Independence. As the 7th largest country in the world, India stands apart from the rest of Asia, marked off as it is by mountains and the sea, which give the country a distinct geographical entity. Bounded by the Great Himalayas in the north, it stretches southwards and at the Tropic of Cancer, tapers off into the Indian Ocean between the Bay of Bengal on the east and the Arabian Sea on the west.

             </p>
             
            <p style="text-align:justify;">
                India is one of the oldest civilizations in the world, spanning a period of more than 4000 years, and witnessing the fusion of several customs and traditions, which are reflective of the rich culture and heritage of the Country.

             The history of the nation gives a glimpse into the magnanimity of its evolution - from a Country reeling under colonialism, to one of the leading economies in the global scenario. More than anything, the nationalistic fervour of the people is the contributing force behind the culmination of such a development. This transformation of the nation instills a sense of national pride in the heart of every Indian within the Country and abroad, and this section is a modest attempt at keeping its flame alive.
            </p>
            
            <p style="text-align:justify;">
                According to spending data released by Visa Asia Pacific in March 2006, India has emerged as the fastest growing market in the Asia-Pacific region in terms of international tourist spending. The data revealed that international tourists spent US$372 million in India in the fourth quarter (October–December) of 2005, 25% more than in the fourth quarter of 2004. China, which came second in the region, managed to raise US$784 million from international tourism in Q4 2005, a growth of 23% over its Q4 2004 figures. The tourist spending figures for India would have satisfied the Indian tourism ministry, which had been targeting the high-end market through its long running Incredible India communication campaign.
            </p>
            <p style="text-align:justify;">
                While in India, you have a plenty of options for tourism that will make your holiday in India truly memorable. Kerala – A home to spectacular beaches & backwaters; Rajasthan – the Royal Land of heritage monuments; Goa - the happening land of Sun, Sand, Surf & Sea; Agra - the abode of Taj Mahal; Kashmir - the Heaven on the Earth; Himachal Pradesh - A charming & captivating state are some prominent travel destinations in the county. These destinations are worth visiting and attract tourists & holiday makers from across the world.
            </p>
        </div>
    </div>
    <?php
    include('footer.php');
    ?>

<script src="jquery-3.7.1.js"></script>
     <script src="js/bootstrap.bundle.min.js"></script>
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