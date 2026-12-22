<?php
session_start();
require "db.php";



if (!isset($_SESSION['admin'])) {
    header("Location: admin_dashboard.php");
    exit();
}

$admin_name = $_SESSION['admin'];

$student_count = 0;
$material_count = 0;
$course_data = [];

/* ===== TOTAL STUDENTS ===== */
$result1 = $conn->query("SELECT COUNT(*) as total FROM students");
if($result1){
    $row1 = $result1->fetch_assoc();
    $student_count = $row1['total'];
}

/* ===== TOTAL MATERIALS ===== */
$result2 = $conn->query("SELECT COUNT(*) as total FROM pdf_files");
if($result2){
    $row2 = $result2->fetch_assoc();
    $material_count = $row2['total'];
}

/* ===== COURSE-WISE MATERIAL LIST ===== */
$course_data = [];

$sql = "SELECT course, title, id FROM pdf_files ORDER BY course";
$result = mysqli_query($conn, $sql);

while($row = mysqli_fetch_assoc($result)){
    $course = $row['course'];

    $course_data[$course][] = [
        'id' => $row['id'],
        'name' => $row['title']
    ];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>AARAL Admin Dashboard</title>

<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>
:root{
    --primary:#2563eb;
    --primary-dark:#1e40af;
    --primary-light:#dbeafe;
    --sidebar-start:#1e3a8a;
    --sidebar-end:#2563eb;
    --bg-start:#dbeafe;
    --bg-end:#eff6ff;
    --card:#ffffff;
    --text-dark:#1e3a8a;
    --text-light:#475569;
}

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Inter', sans-serif;
}

body{
    display:flex;
    background:linear-gradient(135deg,var(--bg-start),var(--bg-end));
}

/* MAIN CONTENT */
.main{
    margin-left:260px;
    margin-top:150px;
    padding:40px;
    width:calc(100% - 260px);
}

/* TOPBAR */
.topbar{
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-bottom:35px;
    margin-left:50px;
}

.topbar h3{
    font-weight:600;
    color:var(--text-dark);
}

.logout{
    background:linear-gradient(90deg,var(--primary),var(--primary-dark));
    color:white;
    padding:8px 16px;
    border-radius:8px;
    text-decoration:none;
    font-size:14px;
    transition:0.3s;
}

.logout:hover{
    transform:translateY(-2px);
    box-shadow:0 6px 18px rgba(37,99,235,0.3);
}

/* GRID */
.cards{
    display:grid;
    grid-template-columns:repeat(auto-fit, minmax(260px,1fr));
    gap:25px;
}

/* CARD */
.card{
    background:var(--card);
    padding:30px 70px;
    border-radius:30px;
    box-shadow:0 10px 30px rgba(37,99,235,0.08);
    transition:0.3s ease;
    position:relative;
    border:1px solid var(--primary-light);
}

.card:hover{
    transform:translateY(-6px);
    box-shadow:0 18px 40px rgba(37,99,235,0.18);
}

.card-link {
    text-decoration: none; /* removes underline */
    color: inherit;        /* keeps the text color */
    display: block;        /* makes the whole card clickable */
}

.card-link:hover {
    text-decoration: none; /* ensures no underline on hover */
}


.card .icon{
    position:absolute;
    top:20px;
    right:20px;
    font-size:22px;
    color:var(--primary);
    opacity:0.2;
}

.card h3{
    font-size:34px;
    color:var(--text-dark);
    margin-bottom:8px;
}

.card p{
    color:var(--text-light);
    font-size:14px;
}

.section-title{
    margin:90px 50px 20px;
    font-size:18px;
    font-weight:600;
    color:var(--text-dark);
    border-left:4px solid var(--primary);
    padding-left:10px;
}

/* RESPONSIVE */
@media(max-width:768px){

    .main{
        margin-left:300px;
        padding:25px;
    }
}
/* COURSE GRID */
.cards{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(320px,1fr));
    gap:25px;
    margin-left:20px;
    margin-bottom:70px;
}

/* CARD */
.course-card{
    background:white;
    border-radius:18px;
    padding:25px;
    box-shadow:0 10px 25px rgba(0,0,0,0.08);
    transition:0.3s;
    border:1px solid #e2e8f0;
}

.course-card:hover{
    transform:translateY(-5px);
    box-shadow:0 18px 40px rgba(37,99,235,0.15);
}

/* HEADER */
.course-header{
    display:flex;
    align-items:center;
    gap:12px;
    margin-bottom:18px;
    border-bottom:2px solid #eff6ff;
    padding-bottom:10px;
}

.course-header i{
    font-size:20px;
    color:#2563eb;
    background:#dbeafe;
    padding:10px;
    border-radius:10px;
}

.course-header h2{
    color:#1e3a8a;
    font-size:20px;
}

/* MATERIAL LIST */
.material-list{
    list-style:none;
    padding:0;
}

.material-list li{
    display:flex;
    align-items:center;
    gap:10px;
    padding:10px 8px;
    border-radius:8px;
    transition:0.2s;
    font-size:14px;
    color:#334155;
}

.material-list li i{
    color:#ef4444;
}

.material-list li:hover{
    background:#f1f5f9;
    cursor:pointer;
}

</style>
</head>

<body>
<?php include "header.php"; ?>
<!-- MAIN -->
<div class="main">

    <div class="topbar">
        <h3>Welcome back, <?php echo htmlspecialchars($admin_name); ?></h3>
    </div>

    <!-- SUMMARY CARDS -->
    <div class="cards">

    <!-- Touchable card linking to view_registration.php -->
    <a href="view_registration.php" class="card-link">
        <div class="card">
            <div class="icon"><i class="fa-solid fa-users"></i></div>
            <h3><?php echo $student_count; ?></h3>
            <p>Total Registered Students</p>
        </div>
    </a>

    <div class="card">
        <div class="icon"><i class="fa-solid fa-file-pdf"></i></div>
        <h3><?php echo $material_count; ?></h3>
        <p>Total Study Materials</p>
    </div>

</div>

    <!-- COURSE-WISE MATERIALS -->
    <div class="section-title">Course-wise Materials</div>

    <div class="cards">

<?php if(!empty($course_data)): ?>
    <?php foreach($course_data as $course => $materials): ?>

        <div class="course-card">

            <div class="course-header">
                <i class="fa-solid fa-layer-group"></i>
                <h2><?php echo htmlspecialchars($course); ?></h2>
            </div>

            <ul class="material-list">
            <?php foreach($materials as $file): ?>
                <li>
    <span class="pdf-emoji">📚</span>
    <span class="material-text"><?php echo htmlspecialchars($file['name']); ?></span>
</li>
<?php endforeach; ?>
</ul>


        </div>

    <?php endforeach; ?>
<?php else: ?>
    <p>No course materials found.</p>
<?php endif; ?>

</div> 
</div>
<?php include "footer.php"; ?>
<?php include "sidebar.php"; ?>

<script src="clean-url.js"></script>
</body>
</html> 