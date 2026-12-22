<?php
$current = basename($_SERVER['PHP_SELF']);
?>

<!-- FONT AWESOME -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>

/* ===== SIDEBAR ===== */
.sidebar{
    position: fixed;
    top: 150px;              /* match your header height exactly */
    left: 0;                /* IMPORTANT FIX */
    width: 300px;
    height: calc(100vh - 90px);
    padding: 30px 20px;
    background:#2563eb;
    color: #fff;
    font-family: 'Poppins', sans-serif;
    overflow-y: auto;
}

/* TITLE */
.sidebar h2{
    text-align: center;
    font-size: 24px;
    font-weight: 600;
    margin-bottom: 35px;
    letter-spacing: .5px;
}

/* LINKS */
.sidebar a{
    display: flex;
    align-items: center;
    gap: 14px;
    padding: 14px 16px;
    margin: 10px 0;
    text-decoration: none;
    color: #e5e9ff;
    border-radius: 12px;
    font-size: 16px;
    transition: all .25s ease;
}

/* ICONS */
.sidebar a i{
    font-size: 18px;
    width: 22px;
    text-align: center;
}

/* HOVER */
.sidebar a:hover{
    background: rgba(255,255,255,0.15);
    transform: translateX(5px);
}

/* ACTIVE MENU */
.sidebar a.active{
    background: rgba(255,255,255,0.25);
    color: #fff;
    font-weight: 500;
}

/* ===== PAGE CONTENT SHIFT ===== */
.page-wrapper{
    margin-left: 260px;   /* SAME AS SIDEBAR WIDTH */
    margin-top: 90px;     /* SAME AS HEADER HEIGHT */
    padding: 30px;
}

/* ===== MOBILE ===== */
@media(max-width:768px){

    .sidebar{
        position: relative;
        top: 0;
        width: 100%;
        height: auto;
    }

    .page-wrapper{
        margin-left: 0;
        margin-top: 20px;
    }
}

</style>


<div class="sidebar">

    <h2>Admin Menu</h2>

    <a href="admin_dashboard.php" class="<?= ($current=='admin_dashboard.php')?'active':''; ?>">
        <i class="fa-solid fa-chart-line"></i> Dashboard
    </a>

    <a href="registration_index.php" class="<?= ($current=='registration_index.php')?'active':''; ?>">
        <i class="fa-solid fa-user-plus"></i> Student Registration
    </a>

    <a href="upload_materials.php" class="<?= ($current=='upload_materials.php')?'active':''; ?>">
        <i class="fa-solid fa-upload"></i> Upload Materials
    </a>

    <a href="remove_materials.php" class="<?= ($current=='remove_materials.php')?'active':''; ?>">
        <i class="fa-solid fa-trash"></i> Remove Materials
    </a>

    <a href="update_student.php" class="<?= ($current=='update_student.php')?'active':''; ?>">
        <i class="fa-solid fa-pen"></i> Update Student
    </a>

    <a href="remove_student.php" class="<?= ($current=='remove_student.php')?'active':''; ?>">
        <i class="fa-solid fa-user-minus"></i> Remove Student
    </a>

</div>