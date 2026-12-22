<?php
session_start();
require "db.php";

if (!isset($_SESSION['student_id'])) {
    header("Location: student_login.php");
    exit;
}

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $newPassword = $_POST['new_password'];
    $confirm = $_POST['confirm_password'];

    // Check if passwords match
    if ($newPassword !== $confirm) {
        $error = "Passwords do not match";
    }

    // Password strength validation
    $pattern = "/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[\W_]).{8,}$/";

    if (!$error && !preg_match($pattern, $newPassword)) {
        $error = "Password must contain:
        - 8+ characters
        - 1 uppercase
        - 1 lowercase
        - 1 number
        - 1 special character";
            }

    // Update password only if no errors
    if (!$error) {

        $hash = password_hash($newPassword, PASSWORD_DEFAULT);

        $stmt = $conn->prepare("UPDATE students SET password=?, password_changed=1 WHERE id=?");
        $stmt->bind_param("si", $hash, $_SESSION['student_id']);
        $stmt->execute();

        // logout after password change
        session_destroy();

        header("Location: student_login.php");
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<link rel="stylesheet" href="css/header.css">
<link rel="stylesheet" href="css/student.css">
<link rel="stylesheet" href="css/styles.css">

<title>Change Password | Aaral Academy</title>

<style>

html, body {
    height: 100%;
    margin: 0;
    font-family: "Segoe UI", Arial, sans-serif;
    background: #f4f7fb;
}

.center-container {
    margin-top:350px;
    margin-bottom:200px;
    display:flex;
    justify-content:center;
    align-items:center;
    height:100%;
}

.password-card {
    background:#fff;
    padding:40px 30px;
    border-radius:12px;
    box-shadow:0 6px 20px rgba(0,0,0,0.1);
    width:100%;
    max-width:400px;
    text-align:center;
}

.password-card h2 {
    color:#1b3c73;
    margin-bottom:25px;
}

.password-card input[type="password"] {
    width:100%;
    padding:12px;
    margin-bottom:20px;
    font-size:16px;
    border-radius:6px;
    border:1px solid #ccc;
    outline:none;
    transition: border 0.3s;
}

.password-card input[type="password"]:focus {
    border-color:#1b3c73;
}

.password-card button {
    width:100%;
    padding:12px;
    font-size:16px;
    background:#1b3c73;
    color:#fff;
    border:none;
    border-radius:6px;
    font-weight:600;
    cursor:pointer;
    transition: background 0.3s;
}

.password-card button:hover {
    background:#164471;
}

.error-box{
    background:#ffe5e5;
    color:#b30000;
    padding:10px;
    border-radius:6px;
    margin-bottom:15px;
    text-align:left;
    font-size:14px;
}

@media(max-width:500px){
    .password-card{
        padding:30px 20px;
    }
}

</style>
</head>

<body>

<?php include "header.php"; ?>

<div class="center-container">

<div class="password-card">

<h2>Change Password</h2>

<?php if($error): ?>
<div class="error-box">
<?= nl2br(htmlspecialchars($error)) ?>
</div>
<?php endif; ?>

<form method="POST">

<input type="password" name="new_password" placeholder="New Password" required>

<input type="password" name="confirm_password" placeholder="Confirm Password" required>

<button type="submit">Change Password</button>

</form>

</div>

</div>

<?php include "footer.php"; ?>

<script src="clean-url.js"></script>

</body>
</html>