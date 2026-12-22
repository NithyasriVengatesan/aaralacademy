<?php
session_start();
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Student Dashboard</title>

<style>

/* ===== RESET ===== */
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:Segoe UI, sans-serif;
}

/* ===== LAYOUT ===== */
body{
    background:#eef2f8;
    display:flex;
}
/* ===== MAIN AREA ===== */
.main{
    margin-top:150px;
    margin-left:240px;
    width:100%;
    padding:30px;
}

/* TOP BAR */
.topbar{
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-bottom:25px;
}

.logout{
    background:#2f5bd3;
    color:white;
    border:none;
    padding:10px 16px;
    border-radius:8px;
    cursor:pointer;
}

/* ===== CARDS ===== */
.cards{
    display:grid;
    grid-template-columns: repeat(auto-fit,minmax(220px,1fr));
    gap:20px;
    margin-bottom:30px;
}

.card{
    background:white;
    padding:25px;
    border-radius:14px;
    box-shadow:0 6px 18px rgba(0,0,0,0.1);
}

.card h1{
    color:#2f5bd3;
}

/* ===== SECTION TITLES ===== */
.section-title{
    margin:25px 0 15px;
    font-size:20px;
    color:#2f5bd3;
}

/* ===== COURSE CARD ===== */
.course-card{
    background:white;
    padding:25px;
    border-radius:14px;
    box-shadow:0 6px 18px rgba(0,0,0,0.1);
    width:320px;
    margin-bottom:20px;
}

.enter-btn{
    margin-top:12px;
    padding:8px 14px;
    background:#2f5bd3;
    color:white;
    border:none;
    border-radius:8px;
    cursor:pointer;
}

/* ===== MOCK TEST CARD ===== */
.mock-card{
    background:white;
    padding:25px;
    border-radius:14px;
    box-shadow:0 6px 18px rgba(0,0,0,0.1);
    width:320px;
}

.start-btn{
    margin-top:12px;
    padding:8px 14px;
    background:#16a34a;
    color:white;
    border:none;
    border-radius:8px;
    cursor:pointer;
}

/* ===== PROFILE BOX ===== */
.profile-box{
    background:white;
    padding:25px;
    border-radius:14px;
    box-shadow:0 6px 18px rgba(0,0,0,0.1);
    width:350px;
}

.profile-box p{
    margin-bottom:8px;
}

</style>
</head>

<body>
<?php include "header.php"; ?>
<?php include "sidebar1.php"; ?>

<!-- MAIN CONTENT -->
<div class="main">

    <div class="topbar">
        <h2>Welcome back!☺️</h2>
        
        <?php 
    if (!empty($student_name)) {
        echo htmlspecialchars($student_name); 
    } 
    ?>
    </div>


    <!-- COURSE SECTION -->
    <div class="section-title">
        Select Your Course
    </div>

    <div class="course-card">
        <h3>TNPSC Group 4</h3>
        <p>Complete preparation materials, mock tests & updates.</p>

        <button class="enter-btn"
            onclick="location.href='group4_dashboard.php'">
            Enter Course
        </button>
    </div>
</div>
<?php include "footer.php"; ?>
<script src="clean-url.js"></script>
</body>
</html>