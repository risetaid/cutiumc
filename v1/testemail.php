<?php
    // require 'vendor/autoload.php'; // Removed - vendor directory deleted
    // use PHPMailer\PHPMailer\PHPMailer; // Removed - using custom PHPMailer class
    include('class/phpmailer.php'); // Use custom PHPMailer class
   $mail = new PHPMailer;
   $mail->isSMTP();
   $mail->SMTPDebug = 0;
   $mail->Host = 'smtp.hostinger.com';
   $mail->Port = 587;
   $mail->SMTPAuth = true;
   $mail->Username = 'info@cutiumc.site';
   $mail->Password = 'Cpanel2512!';
   $mail->setFrom('info@cutiumc.site', 'Aplikasi Cuti');
   $mail->addReplyTo('info@cutiumc.site', 'Aplikasi Cuti UMC');
   $mail->addAddress('windra.swastika@machung.ac.id', 'Windra');
   $mail->Subject = 'Checking if PHPMailer works';
   $mail->msgHTML(file_get_contents('message.html'), __DIR__);
   $mail->Body = "Silahkan memberikan approval Anda melalui <a href='https://cutiumc.site'>aplikasi cuti</a>.";
   //$mail->addAttachment('attachment.txt');
   if (!$mail->send()) {
       echo 'Mailer Error: ' . $mail->ErrorInfo;
   } else {
       echo 'The email message was sent.';
   }
?>