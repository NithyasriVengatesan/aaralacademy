<?php session_start(); ?>
<!DOCTYPE html>
<html>
<head>
<head>
    <meta charset="UTF-8">
    <title>Enter New password</title>

    <link rel="stylesheet" href="header.css">
    <link rel="stylesheet" href="student.css">
    <link rel="stylesheet" href="styles.css">
</head>
<body>
<?php include "header.php"; ?>
<h2>Set New Password</h2>

<form action="update_password.php" method="POST">
    <input type="password" name="password" placeholder="New Password" required>
    <button type="submit">Update Password</button>
</form>
<?php include "footer.php"; ?>
<script src="clean-url.js"></script>
</body>
</html>
