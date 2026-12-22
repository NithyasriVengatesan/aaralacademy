```php
<?php
// header.php
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>AARAL ACADEMY</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>
@import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap');

*{
margin:0;
padding:0;
box-sizing:border-box;
font-family:'Poppins', Arial, sans-serif;
}

body{
padding-top:140px;
}

/* TOP BAR */

.top-bar{
position:fixed;
top:0;
left:0;
width:100%;
background:#2563eb;
color:#fff;
font-size:14px;
display:flex;
justify-content:center;
align-items:center;
height:35px;
z-index:1002;
}

.top-bar a{
color:#fff;
text-decoration:none;
margin-left:15px;
}

/* HEADER */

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
z-index:1001;
border-bottom:1px solid #e5e7eb;
}

.logo{
display:flex;
align-items:center;
gap:20px;
}

.logo img{
height:55px;
}

.logo-text h1{
color:#1e40af;
font-size:22px;
font-weight:700;
}

.logo-text p{
font-size:13px;
color:#555;
}

.header-actions{
display:flex;
align-items:center;
gap:18px;
}

.btn-login{
text-decoration:none;
padding:10px 18px;
background:#2563eb;
color:#fff;
font-weight:600;
border-radius:8px;
transition:.25s;
}

.btn-login:hover{
background:#1e40af;
}

.mobile-menu-toggle{
display:none;
font-size:26px;
cursor:pointer;
background:none;
border:none;
color:#1e40af;
}

/* NAVBAR */

.navbar{
position:fixed;
top:120px;
left:0;
width:100%;
background:#2563eb;
height:50px;
z-index:1000;
}

.navbar .container{
display:flex;
justify-content:center;
align-items:center;
height:100%;
}

.nav-menu{
list-style:none;
display:flex;
gap:20px;
align-items:center;
height:100%;
}

.nav-menu li{
position:relative;
display:flex;
align-items:center;
}

.nav-menu li a{
color:#fff;
text-decoration:none;
font-weight:500;
padding:8px 12px;
display:flex;
align-items:center;
}

.nav-menu li a:hover{
background:#1e40af;
border-radius:5px;
}

/* DROPDOWN */

.dropdown-menu{
display:none;
position:absolute;
top:45px;
left:0;
background:#1e40af;
flex-direction:column;
min-width:150px;
border-radius:5px;
overflow:hidden;
}

.dropdown-menu a{
padding:10px;
display:block;
color:#fff;
}

.dropdown-menu a:hover{
background:#1b3a8a;
}

.dropdown-menu.show{
display:block;
}

/* MOBILE */

@media(max-width:768px){

.mobile-menu-toggle{
display:block;
}

.navbar{
height:auto;
}

.nav-menu{
flex-direction:column;
position:fixed;
top:120px;
left:-100%;
width:100%;
height:100vh;
background:#2563eb;
align-items:center;
padding-top:40px;
gap:25px;
transition:.3s;
}

.nav-menu.active{
left:0;
}

.nav-menu li{
width:100%;
justify-content:center;
}

.nav-menu li a{
font-size:18px;
}

.dropdown-menu{
position:static;
background:#1e40af;
width:100%;
text-align:center;
}

}

/* LOGO LINK */

.logo-link,
.logo-link:visited,
.logo-link:hover,
.logo-link:active{
text-decoration:none;
color:inherit;
}

</style>
</head>

<body>

<div class="top-bar">
<a href="mailto:aaralsportsacademy23@gmail.com"><i class="fas fa-envelope"></i> aaralsportsacademy23@gmail.com</a>
<a href="tel:+918300467355"><i class="fas fa-phone"></i> +91 8300467355</a>
</div>

<header class="header">

<a href="index.php" class="logo-link">
<div class="logo">
<img src="/images/logo.jpeg">
<div class="logo-text">
<h1>AARAL ACADEMY, Virudhunagar</h1>
<p>Excellence in Competitive Exams</p>
</div>
</div>
</a>

<div class="header-actions">

<a href="login_selection.php" class="btn-login">LOGIN</a>

<button class="mobile-menu-toggle" id="mobileMenuToggle">
<i class="fas fa-bars"></i>
</button>

</div>
</header>

<nav class="navbar">
<div class="container">

<ul class="nav-menu" id="navMenu">

<li><a href="index.php">Home</a></li>
<li><a href="about.php">About us</a></li>
<li><a href="syllabus.php">Syllabus</a></li>
<li><a href="contact.php">Contact us</a></li>

<li class="dropdown">
<a href="#" id="courseToggle">Courses <i class="fas fa-chevron-down"></i></a>

<ul class="dropdown-menu" id="courseMenu">
<li><a href="group4.php">Group 4</a></li>
</ul>

</li>

</ul>

</div>
</nav>

<script>

/* MOBILE MENU */

const toggleBtn = document.getElementById("mobileMenuToggle");
const navMenu = document.getElementById("navMenu");

toggleBtn.onclick = function(){
navMenu.classList.toggle("active");
};


/* DROPDOWN CLICK */

const courseToggle = document.getElementById("courseToggle");
const courseMenu = document.getElementById("courseMenu");

courseToggle.onclick = function(e){
e.preventDefault();
courseMenu.classList.toggle("show");
};

</script>
```
