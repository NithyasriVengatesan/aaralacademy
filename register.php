<?php
session_start();
require "db.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Get form values
    $name = $_POST['name'];
    $father_name = $_POST['father_name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $whatsapp = $_POST['whatsapp'];
    $dob = $_POST['dob'];
    $age = $_POST['age'];
    $gender = $_POST['gender'];
    $degree = $_POST['degree'];
    $address = $_POST['address'];
    $aadhar = $_POST['aadhar'];
    $course = $_POST['course'];
    $community = $_POST['community'];
    $caste = $_POST['caste'];
    $religion = $_POST['religion'];
    $nationality = $_POST['nationality'];

    // 🔹 1. Insert into registration table
    $stmt = $conn->prepare("INSERT INTO registration 
        (name, father_name, email, phone, whatsapp, dob, age, gender, degree, address, aadhar, course, community, caste, religion, nationality)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");

    $stmt->bind_param("ssssssisssssssss", 
        $name, $father_name, $email, $phone, $whatsapp, $dob, $age,
        $gender, $degree, $address, $aadhar, $course,
        $community, $caste, $religion, $nationality
    );

    $stmt->execute();


    // 🔹 2. Insert into students table
    $default_password = "1234";
    $hashed_password = password_hash($default_password, PASSWORD_DEFAULT);

    $stmt2 = $conn->prepare("INSERT INTO students 
        (username, password, email, password_changed)
        VALUES (?, ?, ?, 0)");

    $stmt2->bind_param("sss", $email, $hashed_password, $email);
    $stmt2->execute();

    echo '
<!DOCTYPE html>
<html>
<head>
    <title>Registration Success</title>
    <style>
        body{
            font-family: Arial, sans-serif;
            background:#eef3ff;
            display:flex;
            justify-content:center;
            align-items:center;
            height:100vh;
            margin:0;
        }
        .box{
            background:#fff;
            padding:40px 50px;
            border-radius:14px;
            box-shadow:0 10px 25px rgba(0,0,0,0.15);
            text-align:center;
        }
        h2{
            color:#2e5cff;
            margin-bottom:10px;
        }
        p{
            margin-bottom:25px;
        }
        a{
            text-decoration:none;
            background:#2e5cff;
            color:#fff;
            padding:12px 25px;
            border-radius:8px;
            display:inline-block;
        }
        a:hover{
            background:#1d3ed6;
        }
    </style>
</head>
<body>

<div class="box">
    <h2>Registration Successful</h2>

    <a href="index.php">Go to Home</a>
</div>
<script src="clean-url.js"></script>
</body>
</html>
';

}
?>
