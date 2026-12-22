<?php
// Enable error reporting (for debugging)
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Make sure PHPMailer files exist in this path
require_once '/Applications/XAMPP/xamppfiles/htdocs/aaral/PHPMailer/src/Exception.php';
require_once '/Applications/XAMPP/xamppfiles/htdocs/aaral/PHPMailer/src/PHPMailer.php';
require_once '/Applications/XAMPP/xamppfiles/htdocs/aaral/PHPMailer/src/SMTP.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // Sanitize input
    $name = htmlspecialchars(trim($_POST['name']));
    $email = htmlspecialchars(trim($_POST['email']));
    $mobile = htmlspecialchars(trim($_POST['mobile']));
    $message = htmlspecialchars(trim($_POST['message']));

    $mail = new PHPMailer(true);

    try {
        // Server settings
        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com';
        $mail->SMTPAuth = true;
        $mail->Username = 'aaralsportsacademy23@gmail.com'; // Your Gmail
        $mail->Password = 'vrqegxygmakrlxrb';        // Gmail App Password
        $mail->SMTPSecure = 'tls';
        $mail->Port = 587;

        // Recipients
        $mail->setFrom($email, $name);              // sender is user
        $mail->addAddress('aaralsportsacademy23@gmail.com'); // your email (admin)

        // Content
        $mail->isHTML(true);
        $mail->Subject = "New Contact Message from Website";
        $mail->Body = "
            <b>Name:</b> {$name} <br>
            <b>Email:</b> {$email} <br>
            <b>Mobile:</b> {$mobile} <br>
            <b>Message:</b> {$message}
        ";

        // Send email
        $mail->send();

        echo "<script>alert('Message Sent Successfully!'); window.location='contact.php';</script>";
        exit;

    } catch (Exception $e) {
        echo "<b>Message could not be sent.</b> Mailer Error: {$mail->ErrorInfo}";
        exit;
    }
} else {
    // If someone accesses this page directly
    echo "Invalid request method.";
    exit;
}
?>
