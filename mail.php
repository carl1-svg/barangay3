<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require __DIR__ . "/vendor/autoload.php";

$mail = new PHPMailer(true);
$mail->isSMTP();
$mail->Host       = 'smtp.gmail.com';
$mail->SMTPAuth   = true;
$mail->Username   = 'jcarlclapano2004@gmail.com';
$mail->Password   = ' ehjxgtpwjiwnohgc'; // Gmail App Password
$mail->SMTPSecure = 'tls';
$mail->Port       = 587;

$mail->setFrom('yourgmail@gmail.com', 'Barangay System');
$mail->isHTML(true);
