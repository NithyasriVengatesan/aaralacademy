<?php
// body.php
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title><?php echo $page_title ?? "AARAL ACADEMY"; ?></title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>

/* ================= GLOBAL RESET ================= */
*{
margin:0;
padding:0;
box-sizing:border-box;
font-family:'Poppins',sans-serif;
}

html,body{
height:100%;
}

/* sticky layout */
body{
display:flex;
flex-direction:column;
min-height:100vh;
padding-top:140px;
}

.main-content{
flex:1;
padding:30px 25px;
}

/* ================= TOP BAR ================= */
.top-bar{
position:fixed;
top:0;
left:0;
width:100%;
height:35px;
background:#2563eb;
color:#fff;
display:flex;
justify-content:center;
align-items:center;
font-size:14px;
z-index:1002;
}

/* ================= HEADER ================= */
.header{
position:fixed;
top:35px;
left:0;
width:100%;
height:85px;
background:#fff;
display:flex;
justify-content:space-between;
align-items:center;
padding:0 25px;
border-bottom:1px solid #e5e7eb;
z-index:1001;
}

.logo{
display:flex;
align-items:center;
gap:15px;
text-decoration:none;
color:inherit;
}

.logo img{
height:55px;
}

.logo-text h1{
color:#1e40af;
font-size:22px;
}

.logo-text p{
font-size:13px;
color:#555;
}

.btn-login{
background:#2563eb;
color:#fff;
padding:10px 18px;
border-radius:8px;
text-decoration:none;
font-weight:600;
}

/* ================= NAVBAR ================= */
.navbar{
position:fixed;
top:120px;
left:0;
width:100%;
height:50px;
background:#2563eb;
display:flex;
justify-content:center;
align-items:center;
z-index:1000;
}

.nav-menu{
list-style:none;
display:flex;
gap:20px;
}

.nav-menu li a{
color:#fff;
text-decoration:none;
padding:8px 12px;
transition:.25s;
}

.nav-menu li a:hover{
background:#1e40af;
border-radius:5px;
}

/* ================= FOOTER ================= */
.footer{
background:#2563eb;
color:#fff;
padding:55px 0 20px;
margin-top:auto;
width:100%;
}

.footer-container{
max-width:1200px;
margin:auto;
padding:0 25px;
}

.footer-grid{
display:grid;
grid-template-columns:repeat(auto-fit,minmax(230px,1fr));
gap:40px;
}

.footer h3{
color:#facc15;
margin-bottom:18px;
}

.footer p,
.footer a{
color:#e0e7ff;
font-size:15px;
text-decoration:none;
line-height:1.7;
}

.footer a:hover{
color:#fff;
padding-left:6px;
}

.footer-bottom{
border-top:1px solid rgba(255,255,255,.25);
text-align:center;
margin-top:25px;
padding-top:18px;
}

/* ================= MOBILE ================= */
@media(max-width:768px){

body{
padding-top:170px;
}

.nav-menu{
flex-wrap:wrap;
justify-content:center;
}

.logo-text h1{
font-size:18px;
}

}
.top-bar{
box-shadow:0 1px 3px rgba(0,0,0,0.15);
}

.navbar{
box-shadow:0 2px 4px rgba(0,0,0,0.15);
}

.footer{
box-shadow:0 -2px 4px rgba(0,0,0,0.15);
}
</style>
</head>

<body>

<div class="top-bar">
📢 TNPSC GROUP II CLASSES | Admission Going On
</div>

<header class="header">
<a href="index.php" class="logo">
<img src="logo.jpeg">
<div class="logo-text">
<h1>AARAL ACADEMY</h1>
<p>Excellence in Competitive Exams</p>
</div>
</a>

<a href="login_selection.php" class="btn-login">LOGIN</a>
</header>

<nav class="navbar">
<ul class="nav-menu">
<li><a href="index.php">Home</a></li>
<li><a href="about.php">About</a></li>
<li><a href="syllabus.php">Syllabus</a></li>
<li><a href="contact.php">Contact</a></li>
<li><a href="group4.php">Courses</a></li>
</ul>
</nav>

<div class="main-content">
<?php echo $content ?? ""; ?>
</div>

<footer class="footer">
<div class="footer-container">

<div class="footer-grid">

<div>
<h3>About Us</h3>
<p>AARAL ACADEMY nurtures uniform and civil service aspirants with discipline.</p>
</div>

<div>
<h3>Quick Links</h3>
<p><a href="index.php">Home</a></p>
<p><a href="about.php">About</a></p>
<p><a href="syllabus.php">Syllabus</a></p>
<p><a href="contact.php">Contact</a></p>
</div>

<div>
<h3>Courses</h3>
<p>TNPSC Group 4</p>
</div>

<div>
<h3>Contact</h3>
<p>+91 8300467355</p>
<p>aaralsportsacademy23@gmail.com</p>
</div>

</div>

<div class="footer-bottom">
© 2026 AARAL ACADEMY | Designed by CSE(AI & ML)team of RAMCO INSTITUTE OF TECHNOLOGY
</div>

</div>
</footer>

</body>
</html>