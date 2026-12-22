<?php
// footer.php
?>

<style>
/* ================= FULL WIDTH FOOTER FIX ================= */

/* page layout support */
html,body{
height:100%;
}

body{
display:flex;
flex-direction:column;
min-height:100vh;
}

.main-content{
flex:1;
}

/* REAL FULL WIDTH BACKGROUND */
.footer{
width:100%;
margin-top:auto;
}

.footer-bg{
background:#2563eb;     /* keep your color */
color:#ffffff;
padding:55px 0 20px;

/* THE MAGIC — removes side gaps */
width:100vw;
margin-left:calc(-50vw + 50%);
}

/* grid spacing */
.footer-content{
row-gap:40px;
}

/* titles */
.footer-section h3{
color:#facc15;
margin-bottom:18px;
font-weight:600;
font-size:22px;
}

/* text */
.footer-section p{
margin-bottom:10px;
font-size:15px;
line-height:1.7;
color:#e0e7ff;
}

.footer-section ul{
list-style:none;
padding:0;
}

.footer-section ul li{
margin-bottom:10px;
}

/* links */
.footer-section a{
color:#e0e7ff;
text-decoration:none;
transition:0.25s ease;
font-size:15px;
}

.footer-section a:hover{
color:#ffffff;
padding-left:6px;
}

.footer-section i{
margin-right:8px;
}

/* bottom */
.footer-bottom{
text-align:center;
border-top:1px solid rgba(255,255,255,0.25);
padding-top:18px;
font-size:15px;
margin-top:25px;
color:#e0e7ff;
}
</style>
<?php
// footer.php
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<style>

/* ================= GLOBAL RESET ================= */
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
}
/* ============ STICKY FOOTER STRUCTURE ============ */
body{
    display:flex;
    flex-direction:column;
    min-height:100vh;
}
.page-wrapper {
    flex: 1;
}
.main-content{
    flex:1;
}

/* ================= FOOTER ================= */
/* GLOBAL FIX */
html, body {
    margin: 0;
    padding: 0;
    overflow-x: hidden; /* prevents right overflow */
}

/* FOOTER */
.footer {
    background: #2563eb;
    color: #ffffff;
    width: 100%;
    padding: 55px 0 20px 25px;
}

/* Container */
.footer-container {
    max-width: 1200px;
    margin: 0 auto;
    padding: 0 80px;
    box-sizing: border-box;
}

/* Grid */
.footer-grid {
    margin-left: 100px;
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(230px, 1fr));
    gap: 5px;
    margin-bottom: 35px;
}

/* Bottom */
.footer-bottom {
    border-top: 1px solid rgba(255,255,255,0.25);
    text-align: center;
    padding-top: 18px;
    padding-right:50px;
    margin-top: 25px;
    font-size: 15px;
}
/* headings */
.footer h3{
    color:#ffffff;
    margin-bottom:18px;
    font-size:22px;
    font-weight:600;
}

/* text */
.footer p{
    color:#e0e7ff;
    font-size:15px;
    line-height:1.7;
    margin-bottom:10px;
}

/* links */
.footer ul{
    list-style:none;
}

.footer ul li{
    margin-bottom:10px;
}

.footer a{
    color:#e0e7ff;
    text-decoration:none;
    transition:.25s;
}

.footer a:hover{
    color:#ffffff;
    padding-left:6px;
}

/* MOBILE */
@media(max-width:600px){
    .footer{
        padding:45px 0 15px;
    }
    .footer h3{
        font-size:20px;
    }
}

</style>

</head>

<body>

<footer class="footer">


<div class="footer-container">

    <div class="footer-grid">

        <div>
            <h3>About Us</h3>
            <p>AARAL ACADEMY nurtures uniform and civil service aspirants with discipline.</p>
        </div>

        <div>
            <h3>Quick Links</h3>
            <ul>
            <li><a href="index.php" target="_blank" rel="noopener noreferrer">Home</a></li>
            <li><a href="about.php" target="_blank" rel="noopener noreferrer">About us</a></li>
            <li><a href="syllabus.php" target="_blank" rel="noopener noreferrer">Syllabus</a></li>
            <li><a href="contact.php" target="_blank" rel="noopener noreferrer">Contact us</a></li>
            </ul>
        </div>

        <div>
            <h3>Courses</h3>
            <li><a href="group4.php" target="_blank" rel="noopener noreferrer">Group4</a></li>
        </div>

        <div>
            <h3>Contact</h3>
            <p>+91 8300467355</p>
            <p>aaralsportsacademy23@gmail.com</p>
        </div>

    </div>

    <div class="footer-bottom">
    © 2026 AARAL ACADEMY | 
    <a href="https://www.ritrjpm.ac.in/departments/computer-science-engg-aiml/aiml-about-the-department.php" 
       target="_blank">
       Designed by CSE(AI & ML) Team of RAMCO INSTITUTE OF TECHNOLOGY
    </a>, RAJAPALAYAM
</div>

</div>
</footer>

</body>
</html>
