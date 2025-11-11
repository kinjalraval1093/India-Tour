<?php

    
 $db_servername = "localhost";
 $db_username = "root";
 $db_password = "";
 $db_database = "tourism_db";

 $connection = mysqli_connect
               (
                $db_servername,
                $db_username,
                $db_password,
                $db_database
               ) ;

 if(!$connection)
 {
    echo "Not Connected ";
    exit;
 }        