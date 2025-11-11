<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'vendor/autoload.php';

echo "Test";

if(isset($_POST['emailVerification']))
{
    $mail = new PHPMailer(true);

try{

    $mail->isSMTP();
    $mail->Host = 'smtp.gmail.com';
    $mail->SMTPAuth=true;
    $mail->Username='kinjalraval1093@gmail.com';
    $mail->Password='xzaqdapdvhlyaumc';
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    $mail->Port=587;

    $mail->setFrom('kinjalraval1093@gmail.com','My Mail');
    $mail->addAddress('kinjalraval1093@gmail.com');

    $mail->isHTML(true);
    $mail->Subject='This is Test';
    $mail->Body='<h2 style="color:red;border:1px solid black;">This is test mail</h2>';

    $mail->send();
    echo "otp will send in email";

}
catch(Exception $e){
    echo "Error Occurred";
}
}

?>