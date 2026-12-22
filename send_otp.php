<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);

require "db.php";   // DB connection

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'PHPMailer/src/Exception.php';
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';

/* -------------------------
   Validate input
--------------------------*/
if (empty($_POST['username'])) {
    header("Location: forgot_password.php");
    exit();
}

$username = trim($_POST['username']);

/* -------------------------
   Check username exists and get email
--------------------------*/
$check = $conn->prepare("SELECT email FROM students WHERE username=?");
$check->bind_param("s", $username);
$check->execute();
$res = $check->get_result();

if ($res->num_rows === 0) {
    die("Username not registered ❌");
}

$row = $res->fetch_assoc();
$userEmail = $row['email'];

/* -------------------------
   Store username in session
--------------------------*/
$_SESSION['reset_username'] = $username;

/* -------------------------
   Generate OTP
--------------------------*/
$otp = random_int(100000, 999999);
$expiry = date("Y-m-d H:i:s", time() + 300); // 5 mins

/* -------------------------
   Store OTP in DB
--------------------------*/
$stmt = $conn->prepare("
    UPDATE students
    SET reset_otp=?, otp_expiry=?
    WHERE username=?
");
$stmt->bind_param("sss", $otp, $expiry, $username);
$stmt->execute();

/* -------------------------
   Send OTP Mail
--------------------------*/
$mail = new PHPMailer(true);

try {
    $mail->isSMTP();
    $mail->Host       = 'smtp.gmail.com';
    $mail->SMTPAuth   = true;
    $mail->Username   = 'aaralsportsacademy23@gmail.com';
    $mail->Password   = 'vrqegxygmakrlxrb'; // app password
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    $mail->Port       = 587;

    $mail->setFrom('aaralsportsacademy23@gmail.com', 'Aaral Academy');
    $mail->addAddress($userEmail);

    $mail->isHTML(true);
    $mail->Subject = 'OTP Verification';

    $mail->Body = "
        <h2>Your OTP Code</h2>
        <h1 style='letter-spacing:4px;'>$otp</h1>
        <p>This OTP is valid for 5 minutes.</p>
    ";

    $mail->send();

    /* save username for next page */
    $_SESSION['reset_email'] = $userEmail; // optional, needed for display in verify_otp.php

    header("Location: verify_otp.php");
    exit();

} catch (Exception $e) {
    die("Mail sending failed: " . $mail->ErrorInfo);
}
?>
