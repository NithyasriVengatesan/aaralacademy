<?php
session_start();
require "db.php"; // your database connection

// Get user input safely
$username = trim($_POST['username'] ?? '');
$password = trim($_POST['password'] ?? '');

// Validate input
if (empty($username) || empty($password)) {
    die("Please provide both username and password ❌");
}

// Prepare SQL query to prevent SQL injection
$stmt = $conn->prepare("SELECT id, username, password FROM students WHERE username = ?");
if (!$stmt) {
    die("Prepare failed: " . $conn->error);
}

// Bind parameters and execute
$stmt->bind_param("s", $username);
$stmt->execute();

// Get result
$result = $stmt->get_result();
if (!$result) {
    die("Query failed: " . $conn->error);
}

// Fetch user data
$data = $result->fetch_assoc();

// Check if user exists
if (!$data) {
    die("Invalid user ❌");
}

// Verify password (assuming passwords are hashed)
if (!password_verify($password, $data['password'])) {
    die("Incorrect password ❌");
}

// Login successful: store session and redirect
$_SESSION['user_id'] = $data['id'];
$_SESSION['username'] = $data['username'];

header("Location: student_dashboard.php");
exit();
?>
