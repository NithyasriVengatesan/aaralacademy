<?php
session_start();
require "db.php"; // Database connection

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Collect POST data
$aadhar      = $_POST['aadhar'];
$name        = $_POST['name'];
$father_name = $_POST['father_name'];
$email       = $_POST['email'];
$phone       = $_POST['phone'];
$whatsapp    = $_POST['whatsapp'];
$dob         = $_POST['dob'];
$age         = $_POST['age'];
$gender      = $_POST['gender'];
$degree      = $_POST['degree'];
$course      = $_POST['course'];
$address     = $_POST['address'];

try {

    // Start transaction
    $conn->begin_transaction();

    // 1️⃣ Get current email from registration table
    $stmtCheck = $conn->prepare("SELECT email FROM registration WHERE aadhar=?");
    $stmtCheck->bind_param("s", $aadhar);
    $stmtCheck->execute();
    $stmtCheck->bind_result($currentEmail);
    $stmtCheck->fetch();
    $stmtCheck->close();


    // 2️⃣ Update registration table
    $stmt = $conn->prepare("UPDATE registration SET 
        name=?, father_name=?, email=?, phone=?, whatsapp=?, dob=?, age=?, gender=?, degree=?, course=?, address=? 
        WHERE aadhar=?");

    $stmt->bind_param(
        "ssssssisssss",
        $name,
        $father_name,
        $email,
        $phone,
        $whatsapp,
        $dob,
        $age,
        $gender,
        $degree,
        $course,
        $address,
        $aadhar
    );

    if(!$stmt->execute()){
        throw new Exception($stmt->error);
    }

    $stmt->close();


    // 3️⃣ Update BOTH username and email in students table
    if ($email !== $currentEmail) {

        $stmt2 = $conn->prepare("UPDATE students SET username=?, email=? WHERE username=?");

        $stmt2->bind_param(
            "sss",
            $email,        // new username
            $email,        // new email
            $currentEmail  // old username
        );

        if(!$stmt2->execute()){
            throw new Exception($stmt2->error);
        }

        $stmt2->close();
    }


    // Commit transaction
    $conn->commit();

    echo "<script>
    alert('Updated Successfully');
    window.location='admin_dashboard.php';
    </script>";

} catch (Exception $e) {

    $conn->rollback();

    echo "Error updating data: " . $e->getMessage();
}

$conn->close();
?>