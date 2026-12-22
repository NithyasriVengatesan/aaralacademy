<?php 
include 'header.php'; 
?>

<style>

/* ===== LOGIN SELECTION PAGE ===== */

/* Center container */
.login-selection-container{
    min-height:100vh;          /* Full screen height */
    display:flex;
    justify-content:center;    /* Horizontal center */
    align-items:center;        /* Vertical center */
}

/* Card Design */
.login-card{
    background:#ffffff;
    padding:50px 45px;
    border-radius:18px;
    box-shadow:0 15px 40px rgba(0,0,0,0.08);
    text-align:center;
    width:100%;
    max-width:480px;
    transition:0.3s ease;
}

.login-card:hover{
    transform:translateY(-4px);
}

/* Heading */
.login-card h2{
    color:#1e40af;
    font-size:24px;
    font-weight:600;
    margin-bottom:8px;
}

.login-card p{
    color:#6b7280;
    font-size:14px;
    margin-bottom:35px;
}

/* Buttons container */
.login-options{
    display:flex;
    flex-direction:column;
    gap:20px;
}

/* Common Button Style */
.option-btn{
    padding:14px 18px;
    border-radius:12px;
    font-weight:600;
    font-size:16px;
    text-decoration:none;
    display:flex;
    align-items:center;
    justify-content:center;
    gap:10px;
    transition:0.3s ease;
}

/* Student Button */
.student-btn{
    background:#2563eb;
    color:#fff;
}

.student-btn:hover{
    background:#1e40af;
    box-shadow:0 6px 18px rgba(37,99,235,0.3);
}
.admin-btn{
    background:linear-gradient(135deg,#2563eb,#1e3a8a);
    color:#fff;
}

.admin-btn:hover{
    background:linear-gradient(135deg,#1d4ed8,#172554);
    box-shadow:0 6px 18px rgba(37,99,235,0.35);
}
/* ===== BACKGROUND IMAGE ===== */
body{
    margin:0;
    font-family: Arial, Helvetica, sans-serif;
    background-image: url('/images/login.jpeg');  /* your background image */
    background-size: cover;                /* cover entire page */
    background-position: center;           /* center the image */
    background-repeat: no-repeat;          /* no repeat */
    background-attachment: fixed;          /* fixed on scroll */
    position: relative;
}

/* Optional overlay for readability */
body::before {
    content: "";
    position: fixed;
    top:0;
    left:0;
    width:100%;
    height:100%;
    z-index:0;
}

/* Ensure login card is above overlay */
.login-selection-container, .login-card{
    position: relative;
    z-index:1;
}
/* Responsive */
@media(max-width:600px){
    .login-card{
        margin:20px;
        padding:40px 25px;
    }
}

</style>

<!-- ===== CENTERED LOGIN CARD ===== -->

<div class="login-selection-container">
    <div class="login-card">
        <h2>Select Login Type</h2>
        <p>Please choose your login access</p>

        <div class="login-options">
            <a href="student_login.php" class="option-btn student-btn">
                <i class="fas fa-user-graduate"></i>
                Login as Student
            </a>

            <a href="admin_login.php" class="option-btn student-btn">
                <i class="fas fa-user-shield"></i>
                Login as Admin
            </a>
        </div>
    </div>
</div>


<script>
document.getElementById("mobileMenuToggle").addEventListener("click", function(){
    document.getElementById("navMenu").classList.toggle("active");
});
</script>
<?php include "footer.php"; ?>
</body>
</html>