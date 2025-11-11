<?php
$to = "safin.tcpindia@gmail.com";
$subject = "Mail For Testing";
$message = "Hello! This is a simple email message.";
$headers = "From: kinjalraval1093@gmail.com";

if(mail($to, $subject, $message, $headers)){
    echo "Success";
}
else{
    echo "Error";
}


?>


