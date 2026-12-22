<?php
session_start();
require "db.php"; // your DB connection

if($_SERVER['REQUEST_METHOD'] === 'POST'){

    $username = $_POST['username'];
    $password = $_POST['password'];

    // Fetch user
    $stmt = $conn->prepare("SELECT id, password, password_changed FROM students WHERE username=? LIMIT 1");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if($result->num_rows === 1){
        $user = $result->fetch_assoc();

        // Verify password
        if(password_verify($password, $user['password'])){
            
            $_SESSION['student_id'] = $user['id'];

            // Check if password_changed is 0
            if($user['password_changed'] == 0){
                header("Location: change_password.php");
                exit;
            }

            // Login successful
            header("Location: student_dashboard.php");
            exit;

        } else {
            $_SESSION['error'] = "Invalid username or password.";
            header("Location: student_login.php");
            exit;
        }

    } else {
        $_SESSION['error'] = "Invalid username or password.";
        header("Location: student_login.php");
        exit;
    }

}
?>