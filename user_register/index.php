<?php
 require 'D:\KINJAL\server\htdocs\My Project\connection.php';
 

 $query = "SELECT * FROM user_register";

 $result = mysqli_query($connection,$query);
 



?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration Index</title>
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
       $pageName="userRegister";
       include('../header.php');

       ?>
   
  
         
   
   <div class="container">
       <div class="row ">
      
         
         <table class="table table-bordered ">
          <tr class="text-center">
            <!-- <th>State ID</th> -->
            <th>User Name</th>
            <th>User Email</th>
            <th>User Contact</th>
            <th>User Country</th>
            <th>User Id Card</th>
            <th>User Id Image</th>
            <th>User Id Card No</th>
            <th>Document Verify</th>
            <th>User Status</th>
           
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
               <?php echo $data['registerName']; ?>
             </td>
             <td>
               <?php echo $data['registerEmail']; ?>
             </td>
              <td>
               <?php echo $data['registerContact']; ?>
             </td>
              <td>
               <?php echo $data['registerCountry']; ?>
             </td>
             <td>
               <?php echo $data['registerIdName']; ?>
             </td>
             <td>
                <img src="../image/<?php echo $data['idImage']; ?>" alt="" width="200px" height="100px">
             </td>
              <td>
               <?php echo $data['registerIdNo']; ?>
             </td>
             <td>
              <?php
              if($data['idVerify']==1)
              {
                echo "<span class='badge bg-success'>Verified</span>";
              }
              else{
                echo "<span class='badge bg-danger'>Not Verified</span>";
              }
                ?>
             </td>
             <td>
              <?php 
              if($data['registerStatus'] == 1)
              {
                echo "<span class='badge bg-success'>Active</span>";
              }
              else{
                echo "<span class='badge bg-danger'>Pending</span>";
              }
              ?>
            </td>
              
             
             
            <td>
             

          <button type="button" onclick="deleteData(<?php echo $data['registerID']; ?>)" class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#dltModal">
            Delete
            </button>
          <a href="edit.php?id=<?php echo $data['registerID']; ?>" class="btn btn-success">Edit</a>
         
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