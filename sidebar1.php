<?php
// sidebar1.php
?>

<style>
/* ===== SIDEBAR STYLES ===== */
.sidebar{
    width:240px;
    height:100vh;
    background:#2563eb; 
    font-family:Segoe UI, sans-serif;
    margin-top:165px;
    color:white;
    padding-top:25px;
    position:fixed;
    left:0;
    top:0;
}

.sidebar h2{
    text-align:center;
    margin-bottom:30px;
    font-size:22px;
}

.sidebar a{
    display:block;
    color:white;
    padding:14px 25px;
    text-decoration:none;
    opacity:0.95;
    transition:0.2s;
    font-size:16px;
}

.sidebar a:hover{
    background:rgba(255,255,255,0.15);
    border-radius:8px;
}
</style>

<!-- SIDEBAR -->
<div class="sidebar">
    <h2>AARAL ACADEMY</h2>
    <a href="student_dashboard.php">🏠 Dashboard</a>
    <a href="index.php">👤 Logout</a>
</div>