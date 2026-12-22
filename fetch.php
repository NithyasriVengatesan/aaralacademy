<?php
header("Content-Type: application/json");

require "db.php";

if ($conn->connect_error) {
    echo json_encode(["status" => "error", "message" => "DB Connection Failed"]);
    exit;
}

if (!isset($_GET['aadhar'])) {
    echo json_encode(["status" => "error", "message" => "Aadhar missing"]);
    exit;
}

$aadhar = $_GET['aadhar'];

$stmt = $conn->prepare("SELECT name, father_name, email, phone, whatsapp, dob, age, gender, degree, course, address 
                        FROM registration 
                        WHERE aadhar = ?");
$stmt->bind_param("s", $aadhar);
$stmt->execute();

$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();
    $row["status"] = "success";
    echo json_encode($row);
} else {
    echo json_encode(["status" => "error"]);
}

$stmt->close();
$conn->close();
?>