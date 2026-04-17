<?php

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require __DIR__ . '/../PHPMailer/src/Exception.php';
require __DIR__ . '/../PHPMailer/src/PHPMailer.php';
require __DIR__ . '/../PHPMailer/src/SMTP.php';

function sendVerificationEmail($email,$token){

$mail = new PHPMailer(true);

try{

$mail->isSMTP();
$mail->Host = 'smtp.gmail.com';
$mail->SMTPAuth = true;

$mail->Username = 'shubhamku4124@gmail.com';
$mail->Password = 'fzxk rtck alwj tkxk';

$mail->SMTPSecure = 'tls';
$mail->Port = 587;

/* DEBUG (remove later) */
$mail->SMTPDebug = 0;

$mail->setFrom('shubhamku4124@gmail.com','Tourism Management System');

$mail->addAddress($email);

$link = "http://localhost/tourism_management_system/verify.php?token=$token";

$mail->isHTML(true);
$mail->Subject = "Verify your account";

$mail->Body = "
<h3>Email Verification</h3>
<p>Click the link below to verify your account:</p>
<a href='$link'>$link</a>
";

$mail->send();

echo "Verification email sent.";

}catch (Exception $e){

echo "Mailer Error: " . $mail->ErrorInfo;

}

}