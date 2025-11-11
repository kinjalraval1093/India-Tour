<?php
include('header.php');
#include('slider.php');
require('D:\KINJAL\server\htdocs\My Project\website\connection.php');
$searchResult = null;

if (isset($_GET['search_place']) && !empty($_GET['search_place']))
{
    $search = $_GET['search_place'];
   
 
    $searchQuery = "SELECT * FROM placemaster  WHERE placeTitle LIKE '%$search%' ";
   

   
   
    $searchResult = mysqli_query($connection, $searchQuery);
   
  
}

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Search</title>
</head>

<body class="mt-5">
    <div class="container">
        <div class="row">
            <div class="col-md-12 mt-5">
                <h3 class="text-center">Search Results</h3>
                <div class="underline mx-auto mb-5  text-center rounded"
                    style="width: 60px; height: 4px; background-color: rgb(189, 19, 212);"></div>
            </div>

        </div>

        <?php
                if ($searchResult && mysqli_num_rows($searchResult) > 0) {
                    while ($row = mysqli_fetch_assoc($searchResult)) {
                ?>
        <div class="row border  shadow px-4 py-4 bg-light mb-2">
            <div class="col-md-12 my-3">
                <h1>
                    <?php echo $row['placeTitle']; ?>
                </h1>
            </div>
            <div class="col-md-6 ">
                <img src="../image/<?php echo $row['placeImage']; ?>" width="500px" class="rounded rounded-2 shadow">
            </div>
            <div class="col-md-6">
                <p class="text-justify" style="text-align: justify;">
                    <?php echo $row['placeDescription']; ?>
                </p>
            </div>
            <div class="col-md-12 text-center mt-5">
                <a href="place_desc.php?id=<?php echo $row['placeID']; ?>" class="btn btn-success ">
                    Discover more
                </a>
            </div>
        </div>
        <?php
                    }
                }
                elseif ($searchResult !== null) {
    echo "<p class='text-center'>No results found!</p>";
}

            ?>

</div>




        <?php include('footer.php'); ?>
</body>

</html>