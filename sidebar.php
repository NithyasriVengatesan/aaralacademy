<?php
$current = basename($_SERVER['PHP_SELF']);
?>

<!-- FONT AWESOME -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>

/* ===== SIDEBAR ===== */
.sidebar{
    position: fixed;
    top: 150px;
    left: 0;
    width: 200px;                /* reduced width */
    height: calc(100vh - 90px);
    padding: 20px 12px;          /* reduced padding */
    background:#2563eb;
    color: #fff;
    font-family: 'Poppins', sans-serif;
    overflow-y: auto;
}

/* TITLE */
.sidebar h2{
    text-align: center;
    font-size: 18px;             /* smaller title */
    font-weight: 600;
    margin-bottom: 25px;
    letter-spacing: .5px;
    color: #fff
}

/* LINKS */
.sidebar a{
    display: flex;
    align-items: center;
    gap: 8px;                    /* reduced spacing */
    padding: 10px 10px;          /* smaller padding */
    margin: 6px 0;
    text-decoration: none;
    color: #e5e9ff;
    border-radius: 8px;
    font-size: 14px;             /* smaller text */
    transition: all .25s ease;
}

/* ICONS */
.sidebar a i{
    font-size: 14px;             /* smaller icon */
    width: 18px;
    text-align: center;
}

/* HOVER */
.sidebar a:hover{
    background: rgba(255,255,255,0.15);
    transform: translateX(4px);
}

/* ACTIVE MENU */
.sidebar a.active{
    background: rgba(255,255,255,0.25);
    color: #fff;
    font-weight: 500;
}

/* ===== PAGE CONTENT SHIFT ===== */
.page-wrapper{
    margin-left: 210px;          /* adjusted to new sidebar width */
    margin-top: 90px;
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
    <a href="admin_password.php" class="<?= ($current=='admin_password.php')?'active':''; ?>">
        <i class="fa-solid fa-key"></i> Reset PASSWORD
    </a>
    <a href="index.php" class="<?= ($current=='logout.php')?'active':''; ?>">
        <i class="fa-solid fa-right-from-bracket"></i> Logout
    </a>
</div>