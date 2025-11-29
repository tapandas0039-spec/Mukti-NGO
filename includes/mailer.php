<?php
// includes/mailer.php   ← call this file anywhere to send email

require_once dirname(__DIR__) . '/vendor/autoload.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;

function sendOTP($toEmail, $otp) {
    $mail = new PHPMailer(true);

    try {
        // Server settings – CHANGE THESE FOR LIVE
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';              // change if using Zoho/Office365
        $mail->SMTPAuth   = true;
        $mail->Username   = 'tapan.das@muktiweb.org';        // ← change
        $mail->Password   = 'oyje conv sjji inzw';           // ← Gmail App Password
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = 587;

        // Recipients
        $mail->setFrom('no-reply@muktiweb.org', 'Mukti NGO');
        $mail->addAddress($toEmail);

        // Content
        $mail->isHTML(true);
        $mail->Subject = "Your Login OTP - Mukti Child Attendance";
        $mail->Body    = "<h2>Your OTP is: <b style='color:green;font-size:32px;'>$otp</b></h2><p>Valid for 5 minutes.</p>";

        $mail->send();
        return true;
    } catch (Exception $e) {
        // For testing on XAMPP you can comment this line
         error_log("Mailer Error: {$mail->ErrorInfo}");
        return false;
    }
}
?>