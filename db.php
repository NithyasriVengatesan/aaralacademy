<?php
$servername = "localhost";
$db_username = "aaralaca_root";      // your DB username
$db_password = "Goa@2026";          // your DB password
$dbname = "aaralaca_aaral";          // your database name

$conn = new mysqli($servername, $db_username, $db_password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
