<?php
session_start();
require "db.php";   // only if you have database
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>AARAL ACADEMY - Contact</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<link rel="stylesheet" href="css/styles.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<style>
/* ================= CONTACT SECTION ================= */

.contact-section {
    margin-top:150px;
    padding: 80px 0;
}

.section-title {
    text-align: center;
    font-size: 36px;
    color: #2f63d9;
    margin-bottom: 50px;
}

/* Top Boxes */
.contact-top-boxes{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(250px,1fr));
    gap:30px;
    margin-bottom:60px;
}

.contact-box{
    background:#fff;
    padding:35px;
    border-radius:10px;
    text-align:center;
    box-shadow:0 5px 18px rgba(0,0,0,0.08);
    transition:0.3s;
}

.contact-box:hover{
    transform:translateY(-6px);
}

.contact-box i{
    font-size:28px;
    color:#16a34a;
    margin-bottom:15px;
}

.contact-box h3{
    margin-bottom:12px;
    color:#1e3a8a;
}

.contact-box p{
    font-size:14px;
}

/* Map + Form */
.contact-main{
    display:grid;
    grid-template-columns:1fr 1fr;
    gap:50px;
}

/* MAP */
.contact-map iframe{
    width:100%;
    height:450px;
    border-radius:12px;
    border:0;
}

/* Form */
.contact-form-wrapper{
    background:#fff;
    padding:35px;
    border-radius:12px;
    box-shadow:0 5px 18px rgba(0,0,0,0.08);
}

.contact-form-wrapper h2{
    margin-bottom:25px;
    color:#1e3a8a;
}

.row{
    display:grid;
    grid-template-columns:repeat(2,1fr);
    gap:18px;
    margin-bottom:18px;
}

.row.full{
    grid-template-columns:1fr;
}

.contact-form-wrapper input,
.contact-form-wrapper textarea{
    width:100%;
    padding:12px;
    border:1px solid #ccc;
    border-radius:6px;
    font-size:14px;
}

.contact-form-wrapper textarea{
    resize:none;
}

.contact-form-wrapper button{
    width:100%;
    padding:14px;
    background:#f59e0b;
    border:none;
    border-radius:6px;
    color:#fff;
    font-weight:600;
    cursor:pointer;
    transition:0.3s;
}

.contact-form-wrapper button:hover{
    background:#d97706;
}

/* Responsive */
@media(max-width:768px){
    .contact-main{
        grid-template-columns:1fr;
    }
    .row{
        grid-template-columns:1fr;
    }
}
</style>
</head>

<body>

<?php include "header.php"; ?>

<!-- CONTACT SECTION -->
<section class="contact-section">
<div class="container">

<h1 class="section-title">Contact Us</h1>

<div class="contact-top-boxes">

<div class="contact-box">
<i class="fas fa-phone"></i>
<h3>Call Us</h3>
<p>+91 95669 74903</p>
</div>

<div class="contact-box">
<i class="fas fa-map-marker-alt"></i>
<h3>Address</h3>
<p>AARAL Academy</p>
<p>Maadhava Mahal, 102/2, Railway Feeder Road,  
K R Garden, Virudhunagar, Tamil Nadu 626001</p>
</div>

<div class="contact-box">
<i class="fas fa-envelope"></i>
<h3>Email</h3>
<p>aaralsportsacademy23@gmail.com</p>
</div>

</div>

<div class="contact-main">

<!-- ✅ WORKING GOOGLE MAP -->
<div class="contact-map">
<iframe 
src="https://www.google.com/maps?q=9.5972778,77.9563056&hl=en&z=17&output=embed"
allowfullscreen=""
loading="lazy">
</iframe>
</div>

<div class="contact-form-wrapper">
<h2>Enquiry Form</h2>

<form action="contact_process.php" method="POST">

<div class="row">
<input type="text" name="name" placeholder="Enter Name" required>
<input type="email" name="email" placeholder="Enter Email" required>
</div>

<div class="row full">
<input type="text" name="phone" placeholder="Enter Phone" required>
</div>

<div class="row full">
<textarea name="message" rows="5" placeholder="Enter Message" required></textarea>
</div>

<div class="row full">
<button type="submit">Send Message</button>
</div>

</form>
</div>

</div>
</div>
</section>

<?php include 'footer.php'; ?>
<script src="clean-url.js"></script>

</body>
</html>