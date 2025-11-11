
<?php 
    
    session_start();
    require 'D:\KINJAL\server\htdocs\My Project\connection.php';

    if(isset($_POST['login']))
    {

        $email = $_POST['email'];
        $pwd = $_POST['password'];
        

        $query = "SELECT * FROM adminmaster WHERE `adminEmail` = '$email' AND `adminPassword` = '$pwd' AND `adminStatus` = '1'";
;
    
        $result = mysqli_query($connection,$query);
        $rows = mysqli_num_rows($result);
        if($rows == 1)
        {
            $data = mysqli_fetch_array($result);
            $_SESSION['adminID'] = $data['adminID'];
            $_SESSION['adminName'] = $data['adminName'];
            header('location:dashboard.php');
        }
        else{
            echo "invalid credentials";
        }
    }

?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Page</title>
    <link rel="stylesheet" href="CSS/all.css">
    <link rel="stylesheet" href="CSS/bootstrap.min.css">
    <link rel="stylesheet" href="CSS/login.css">

   

     
</head>
<body class="d-flex align-items-center justify-content-center bg-light">
    
            <div class="login_form border border-1 px-5 py-5 shadow bg-white mb-5">
                <form action="" method="post">

                    <img src="image\logo.png" alt="" width="120px" class=" d-block mx-auto">
                    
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
       
</body>
</html>