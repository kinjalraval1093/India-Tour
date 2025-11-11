
<?php 
    session_start();
     include('header.php');
     
   
    require 'D:\KINJAL\server\htdocs\My Project\connection.php';

    if(isset($_POST['login']))
    {
        $email = $_POST['email'];
        $pwd = $_POST['password'];
        

        $query = "SELECT * FROM user_register WHERE `registerEmail` = '$email' AND `registerPassword` = '$pwd' AND `registerStatus` = '1'";
;
    
        $result = mysqli_query($connection,$query);
        $rows = mysqli_num_rows($result);
        
        if($rows == 1)
        {
            $data = mysqli_fetch_array($result);
            $_SESSION['registerID'] = $data['registerID'];
            $_SESSION['registerEmail'] = $data['registerEmail'];
            $_SESSION['registerName'] = $data['registerName'];
            $_SESSION['registerContact'] = $data['registerContact'];
            $_SESSION['registerCountry'] = $data['registerCountry'];
            $_SESSION['registerIdName'] = $data['registerIdName'];
            $_SESSION['registerIdNo'] = $data['registerIdNo'];
            $_SESSION['registerStatus'] = $data['registerStatus'];    
            
            header('location: profile.php');
        }
        else{
            echo "invalid credentials";
        }
    }

?>




    <div class="container" style="margin-top: 100px;">
        <div class="row mt-5 d-flex justify-content-center align-items-center">

            <div class="login_form border border-1 px-5 py-5 shadow bg-white mb-5" style="width: 500px;">
                <form action="" method="post">

                    <!-- <img src="image\logo.png" alt="" width="120px" class=" d-block mx-auto"> -->
                    
                    <h3 class="text-center mb-4">login Here ...</h3>
                    
                    <div class="mb-3 input-group input-group-lg ">
                        <span class="input-group-text">
                            <i class="fa-solid fa-envelope"></i>
                        </span>
                        <input type="email" class="form-control ps-3" name="email"  placeholder="Email" >
                    </div>

                    <div class="mb-3 input-group input-group-lg">
                    <span class="input-group-text">
                        <i class="fa-solid fa-lock"></i>
                    </span>
                        <input type="password" class="form-control" name="password"  placeholder="Password">
                    </div>

                    <a href="#" class="">Forgot Password ?</a>

                    <button class="  btn btn-primary w-100 login" type="submit" name = "login" >Login</button>
                </form>
            </div>
            </div>
            </div>
          
       <?php
    include('footer.php');
    ?>  
