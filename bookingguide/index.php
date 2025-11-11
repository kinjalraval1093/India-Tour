<?php
 require 'D:\KINJAL\server\htdocs\My Project\connection.php';
 

//  $query = "SELECT b.*, c.cityName, p.placeTitle, g.guideName
//    FROM bookingmaster b
//    JOIN citymaster c ON b.cityName = c.cityID
//    JOIN placemaster p ON b.placeName = p.placeID
//    JOIN guidemaster g ON b.guideName = g.guideID
//   ";

  $query = "SELECT b.*, p.placeTitle
    FROM bookingmaster b
    JOIN placemaster p ON b.placeName = p.placeID
   ";
 $result = mysqli_query($connection,$query);
 



?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Guide Index</title>
     <link rel="stylesheet" href="css/all.css">
    <link rel="stylesheet" href="css/bootstrap.min.css">
    
    <style>
      .table{
        width:500px;

      }
     
    </style>
  </head>

    
<body>
 
    
      <?php
       $pageName="bookingGuide";
       include('../header.php');

       ?>
   
  
         
   
   <div class="container">
       <div class="row ">
      
         
         <table class="table table-bordered ">
          <tr class="text-center">
            <!-- <th>State ID</th> -->
            
            <th>Place Name</th>
            
            <th>Booking Name</th>
            <th>Booking Email</th>
            <th>Booking Contact</th>
            <th>Booking Date</th>
            <th>Booking Price</th>
            <th>Booking Offer Price</th>
            <th>Booking Language</th>
            <th>Booking status</th>
            <th>Action</th>                                                                        
          </tr>

            <?php 
              $result = mysqli_query($connection,$query);
              while($data = mysqli_fetch_array($result))
              {


            ?>
          <tr class="text-center">
            <!-- <td>
             
            </td> -->
            
             <td>
               <?php echo $data['placeTitle']; ?>
             </td>
             
              <td>
               <?php echo $data['bookingName']; ?>
             </td>
             <td>
               <?php echo $data['bookingEmail']; ?>
             </td>
              <td>
               <?php echo $data['bookingContact']; ?>
             </td>
              <td>
               <?php echo $data['bookingDate']; ?>
             </td>
              <td>
               <?php echo $data['bookingPrice']; ?>
              </td>
              <td>
                 
               <?php echo $data['book_offer_price']; ?>
              </td>
              <td>

               <?php echo $data['bookingLanguage']; ?>
             </td>
              <td>
               <?php echo $data['bookingStatus']; ?>
             </td>
             
             
            <td>
             

          <button type="button" onclick="deleteData(<?php echo $data['bookingID']; ?>)" class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#dltModal">
            Delete
            </button>
          <a href="edit.php?id=<?php echo $data['bookingID']; ?>" class="btn btn-success">Edit</a>
         
            </td>
          </tr>
          <?php 
              }
              ?>

</table>

</div>
      </div>

      <div class="modal fade" id="dltModal" tabindex="-1" >
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Delete Record</h5>
        <button type="button" class="btn-close text-bg-dark" data-bs-dismiss="modal" ></button>
      </div>
      <div class="modal-body">
        <h6>Are you want to delete this Record ?</h6>
       
      </div>
      <div class="modal-footer">
        <a id="btnDelete" class="btn btn-danger" >Delete</a>
        <button type="button" class="btn btn-primary">Cancel</button>
      </div>
    </div>
  </div>
</div>

<?php

       include('../footer.php');

       ?>
        
      <script src="../jQuery/jquery-3.7.1.js"></script>        
        <script>
     function deleteData(id)
     {
        var link = "delete.php?id="+id;
        $("#btnDelete").attr('href',link);
     }

</script>
  
</body>
</html>