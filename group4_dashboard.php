<?php
session_start();
require "db.php";

/* ---------------- LOGIN CHECK ---------------- */
if (!isset($_SESSION['student_id'])) {
    header("Location: student_login.php");
    exit();
}

$student_id = $_SESSION['student_id'];
$student_username = $_SESSION['student_username'] ?? 'Student';

/* -------- FETCH STUDY MATERIALS -------- */
$course = "group4"; // later you can fetch from students table

$stmt = $conn->prepare("SELECT id, title FROM pdf_files WHERE course=? ORDER BY id DESC");
$stmt->bind_param("s", $course);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html>
<head>
    <title>TNPSC Group 4 Dashboard</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        body { margin:0; font-family: 'Segoe UI', Tahoma, sans-serif; background: #f4f6f9; }
        .header { background: linear-gradient(90deg, #1e3c72, #2a5298); color:white; padding:18px 40px; font-size:20px; display:flex; justify-content:space-between; align-items:center; }
        .logout-btn { background:white; color:#1e3c72; padding:6px 14px; border-radius:6px; text-decoration:none; font-size:14px; font-weight:600; }
        .logout-btn:hover { background:#ddd; }
        .container { padding:40px;margin-left:250px; margin-top:200px;}
        .dashboard-title { font-size:26px; margin-bottom:30px; color:#333; }
        .card { background:white; padding:25px; border-radius:15px; box-shadow:0 8px 20px rgba(0,0,0,0.05); margin-bottom:30px; }
        .card h3 { margin-top:0; margin-bottom:15px; color:#1e3c72; }
        .pdf-link { display:block; text-decoration:none; background:#2a5298; color:white; padding:10px 14px; border-radius:6px; margin:8px 0; font-size:14px; transition:0.2s; }
        .pdf-link:hover { background:#1e3c72; }
    </style>
</head>

<body>
<?php include "header.php"; ?>
<?php include "sidebar1.php"; ?>

<div class="container">

    <div class="dashboard-title">
        Welcome, <?php echo htmlspecialchars($student_username); ?> 😁
    </div>

    <div class="card">
        <h3>📚 Study Materials</h3>

        <?php
        if($result->num_rows > 0){
            while($row = $result->fetch_assoc()){
                echo '<a class="pdf-link" href="view_pdf.php?id='.$row['id'].'" target="_blank">'
                . htmlspecialchars($row['title']) .
                '</a>';
            }
        } else {
            echo "<p>No PDFs uploaded yet.</p>";
        }
        ?>

    </div>

</div>
<?php include "footer.php"; ?>
</body>
</html>