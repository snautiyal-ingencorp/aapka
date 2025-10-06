<?php
include_once('../library/class.phpmailer.php');

$mail=new PHPMailer();

$mail->Host = 'smtpout.secureserver.net';
$mail->SMTPAuth = true;
$mail->Username = 'contact@ifstatic.com';
$mail->Password = 'WdNtRstMe1@';
$mail->SMTPSecure = 'tls';
$mail->Port = 465;

$mail->setFrom('contact@ifstatic.com', 'Aryan Raj');
$mail->addReplyTo('info@mailtrap.io', 'Aryan Raj');
$mail->addAddress('rajaryan9358@gmail.com', 'Aryan');


$mail->Subject = 'Test Email via Mailtrap SMTP using PHPMailer';
$mail->isHTML(true);
$mailContent = "<h1>Send HTML Email using SMTP in PHP</h1>
    <p>This is a test email I’m sending using SMTP mail server with PHPMailer.</p>";
$mail->Body = $mailContent;
if($mail->send()){
    echo 'Message has been sent';
}else{
    echo 'Message could not be sent.';
    echo 'Mailer Error: ' . $mail->ErrorInfo;
}
?>