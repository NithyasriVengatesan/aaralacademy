<?php
// footer.php
?>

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

.page-wrapper{
    flex:1;
}

.main-content{
    flex:1;
}

/* ================= FOOTER ================= */

html, body{
    margin:0;
    padding:0;
    overflow-x:hidden;
}

/* FOOTER MAIN */
.footer{
    background:#2563eb;
    color:#ffffff;
    width:100%;
    padding:35px 0 12px 20px;   /* reduced vertical size */
}

/* Container */
.footer-container{
    max-width:1100px;           /* slightly narrower */
    margin:0 auto;
    padding:0 50px;             /* smaller side spacing */
}

/* Grid */
.footer-grid{
    margin-left:70px;
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(200px,1fr));
    gap:10px;                   /* smaller column spacing */
    margin-bottom:18px;
}

/* headings */
.footer h3{
    color:#ffffff;
    margin-bottom:10px;         /* reduced spacing */
    font-size:18px;             /* smaller heading */
    font-weight:600;
}

/* text */
.footer p{
    color:#e0e7ff;
    font-size:13px;             /* smaller text */
    line-height:1.5;
    margin-bottom:6px;
}

/* links */
.footer ul{
    list-style:none;
}

.footer ul li{
    margin-bottom:6px;          /* reduced vertical gap */
}

.footer a{
    color:#e0e7ff;
    text-decoration:none;
    font-size:13px;
    transition:.25s;
}

.footer a:hover{
    color:#ffffff;
    padding-left:4px;
}

/* bottom */
.footer-bottom{
    border-top:1px solid rgba(255,255,255,0.25);
    text-align:center;
    padding-top:10px;
    padding-right:30px;
    margin-top:10px;
    font-size:13px;
}

/* MOBILE */
@media(max-width:600px){

    .footer{
        padding:30px 0 10px;
    }

    .footer h3{
        font-size:16px;
    }

}

</style>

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
<li><a href="index.php">Home</a></li>
<li><a href="about.php">About us</a></li>
<li><a href="syllabus.php">Syllabus</a></li>
<li><a href="contact.php">Contact us</a></li>
</ul>
</div>
<div>
<h3>Courses</h3>
<ul>
<li><a href="group4.php">Group4</a></li>
</ul>
</div>

<div>
<h3>Contact</h3>
<p>+91 8300467355</p>
<p>aaralsportsacademy23@gmail.com</p>
</div>

</div>

<div class="footer-bottom">
© 2026 AARAL ACADEMY |
<a href="https://www.ritrjpm.ac.in/departments/computer-science-engg-aiml/aiml-about-the-department.php" target="_blank">
Designed by CSE(AI & ML) Team of RAMCO INSTITUTE OF TECHNOLOGY
</a>, RAJAPALAYAM
</div>

</div>
</footer>