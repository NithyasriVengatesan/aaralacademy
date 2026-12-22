<?php
session_start();
require "db.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    /* HASH PASSWORD */
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

    $stmt = $conn->prepare("INSERT INTO students(username, password) VALUES (?,?)");
    $stmt->bind_param("ss", $username, $hashedPassword);

    if ($stmt->execute()) {
        echo "Registration successful ✅ <a href='student_login.php'>Login</a>";
    } else {
        echo "Error registering user";
    }

    exit();
}
?>

<!DOCTYPE html>
<html>
<body>

<h2>Student Register</h2>

<form method="POST">
    <input type="text" name="username" required><br><br>
    <input type="password" name="password" required><br><br>
    <button type="submit">Register</button>
</form>
<script src="clean-url.js"></script>
<?php include "footer.php"; ?>
</body>
</html>
