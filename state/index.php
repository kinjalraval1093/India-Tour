<?php
 require 'D:\KINJAL\server\htdocs\My Project\connection.php';
 $query = "SELECT * From statemaster";
 $result = mysqli_query($connection,$query);



?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>State Index</title>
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
       $pageName="state";
       include('../header.php');

       ?>
   
  
         
   
   <div class="container">
       <div class="row ">
      
         <a href="create.php" class="btn btn-primary w-25 mb-5">Add New</a>
         <table class="table table-bordered ">
          <tr class="text-center">
            <!-- <th>State ID</th> -->
            <th>State Name</th>
            <th>State Image</th>
            <th>Map</th>
            <th>State status</th>
            <th>Action</th>                                                                        
          </tr>

            <?php 
              $result = mysqli_query($connection,$query);
              while($data = mysqli_fetch_array($result))
              {


            ?>
          <tr class="text-center">
            <!-- <td>
              <?php echo $data['stateID']; ?>
            </td> -->
            <td>
              <?php echo $data['stateName']; ?>
            </td>
             <td>
               <img src="../image/<?php echo $data['stateImage']; ?>" alt="" width="200px" height="100px">

             
            </td>
             <td>
               <img src="../image/<?php echo $data['map_image']; ?>" alt="" width="200px" height="100px">

             
            </td>
            <td>
              <?php 
              if($data['stateStatus'] == 1)
              {
                echo "<span class='badge bg-success'>Active</span>";
              }
              else{
                echo "<span class='badge bg-danger'>Deactive</span>";
              }
              ?>
            </td>
            <td>
             

          <button type="button" onclick="deleteData(<?php echo $data['stateID']; ?>)" class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#dltModal">
            Delete
            </button>
          <a href="edit.php?id=<?php echo $data['stateID']; ?>" class="btn btn-success">Edit</a>
         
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