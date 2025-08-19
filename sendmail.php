<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'PHPMailer/src/Exception.php';
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name    = $_POST['name'];
    $phone   = $_POST['phone'];
    $email   = $_POST['email'];
    $message = $_POST['message'];

    $mail = new PHPMailer(true);

    try {
        // SMTP server settings
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';   // e.g. Gmail SMTP server
        $mail->SMTPAuth   = true;
        $mail->Username   = 'youremail@gmail.com'; // your Gmail
        $mail->Password   = 'your-app-password';   // 🔑 App password (not normal password)
        $mail->SMTPSecure = 'tls';  // or 'ssl'
        $mail->Port       = 587;    // 465 for ssl, 587 for tls

        // Sender & recipient
        $mail->setFrom('youremail@gmail.com', 'Website Form');
        $mail->addAddress('info@hackerade.com');  // Where the form should go

        // Email content
        $mail->isHTML(true);
        $mail->Subject = "New Contact Form Message";
        $mail->Body    = "
            <b>Name:</b> $name <br>
            <b>Phone:</b> $phone <br>
            <b>Email:</b> $email <br>
            <b>Message:</b><br> $message
        ";
        $mail->AltBody = "Name: $name\nPhone: $phone\nEmail: $email\nMessage:\n$message";

        $mail->send();
        echo "✅ Message has been sent!";
    } catch (Exception $e) {
        echo "❌ Message could not be sent. Mailer Error: {$mail->ErrorInfo}";
    }
}
?>
