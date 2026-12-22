<?php
session_start();
require "db.php";
if (!isset($_SESSION['student_id'])) {
    header("Location: student_login.php");
    exit;
}

error_reporting(E_ALL);
ini_set('display_errors', 1);

// Allow only POST requests
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    $new_password = password_hash($_POST['new_password'], PASSWORD_DEFAULT);
$id = $_SESSION['student_id'];

$stmt = $conn->prepare(
    "UPDATE students 
     SET password = ?, password_changed = 1 
     WHERE id = ?"
);
$stmt->bind_param("si", $new_password, $id);
$stmt->execute();

header("Location: student_dashboard.php");
exit;

}

// Get session data safely
$username = $_SESSION['reset_username'] ?? null;
$email    = $_SESSION['reset_email'] ?? null;

// Validate session
if (!$username || !$email) {
    session_destroy();
    exit("Session expired ❌");
}

// Validate password input
if (!isset($_POST['password']) || empty($_POST['password'])) {
    exit("Password cannot be empty ❌");
}

$password = $_POST['password'];

// Optional strength check
if (strlen($password) < 6) {
    exit("Password must be at least 6 characters ❌");
}

// Hash password securely
$hashed = password_hash($password, PASSWORD_DEFAULT);

// Prepare query safely
$stmt = $conn->prepare(
    "UPDATE students
     SET password=?, reset_otp=NULL, otp_expiry=NULL
     WHERE username=? AND email=?"
);

if (!$stmt) {
    exit("Database error ❌");
}

// Bind + execute
$stmt->bind_param("sss", $hashed, $username, $email);

if (!$stmt->execute()) {
    exit("Failed to update password ❌");
}

// Cleanup
$stmt->close();
session_regenerate_id(true);
session_destroy();

echo "Password updated successfully 🎉";
?>