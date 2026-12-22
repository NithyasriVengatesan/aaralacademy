<?php
session_start();
require "db.php";   // only if you have database
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>AARAL ACADEMY - Best TNPSC Coaching center in Virudhunagar</title>
    <link rel="icon" href="/images/logo.jpeg" type="image/jpeg"> 
    <link rel="shortcut icon" href="/images/logo.jpeg">
    <link rel="icon" type="image/jpeg" href="/images/logo.jpeg">
    <link rel="shortcut icon" href="/images/logo.jpeg">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="css/styles.css" rel="stylesheet" type="text/css">

  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
/* ===== FULL PAGE IFRAME (PDF VIEW) ===== */
iframe{
    width:100%;
    height:100vh;
    border:none;
}

.banner-carousel {
  position: relative;
  overflow: hidden;
  height:60vh;        /* reduced from 75 */
  min-height:650px;   /* reduced from 420 */
  margin-top:150px;    /* pushes banner slightly down */
}
.carousel-container {
  position: relative;
  width:100%;
  height:100%;
}

/* Slides */
.carousel-slide {
    position: absolute;
    inset: 0;
    opacity: 0;
    transition: opacity 1s ease-in-out;

    background-size: cover;          /* fill screen, may cut bottom */
    background-position: top center; /* top always visible */
    background-repeat: no-repeat;

    display: flex;
    align-items: flex-start;         /* optional, aligns text at top */
    justify-content: center;
}

.carousel-slide.active {
  opacity:1;
}

.slide-content {
  position:absolute;
  top:50%;
  left:50%;
  transform: translate(-50%, -50%);
  text-align:center;
  color:white;
  z-index:2;
}

.slide1 { background-image: url("/images/banner1.jpg"); }
.slide2 { background-image: url("/images/banner2.jpg"); }
.slide3 { background-image: url("/images/banner3.jpg"); }

/* Arrows */
.carousel-btn {
  position:absolute;
  top:50%;
  transform:translateY(-50%);
  background:rgba(0,0,0,0.4);
  color:white;
  border:none;
  padding:14px 20px;
  cursor:pointer;
  font-size:26px;
  border-radius:8px;
  z-index:3;
  transition:0.3s;
}

.prev{left:25px;}
.next{right:25px;}

/* Dots */
.carousel-dots {
  position:absolute;
  bottom:25px;
  left:50%;
  transform:translateX(-50%);
  z-index:3;
}

.dot {
  display:inline-block;
  width:12px;
  height:12px;
  margin:6px;
  background:rgba(255,255,255,0.5);
  border-radius:50%;
  cursor:pointer;
  transition:0.3s;
}

.dot.active {
  background:white;
  transform:scale(1.2);
}
.slide-content h2 {
    font-size: 48px;
    font-weight: 700;
    margin-bottom: 15px;
    text-transform: uppercase;
    letter-spacing: 1px;
    text-shadow: 0 4px 15px rgba(0,0,0,0.6);
}

.slide-content p {
    font-size: 20px;
    font-weight: 400;
    letter-spacing: 2px;
    text-transform: uppercase;
    background: rgba(0, 0, 0, 0.6);
    display: inline-block;
    padding: 8px 20px;
    border-radius: 30px;
}

/* ================= WHY SECTION ================= */
.why-choose{
    padding:70px 0;
    background:#f5f7fb;
    text-align:center;
}

.section-title{
    font-size:32px;
    margin-bottom:50px;
    color:#2f5edb;
}

/* FEATURES GRID */
.features-grid{
    display:grid;
    grid-template-columns:repeat(4,1fr);
    gap:25px;
}

.feature-item{
    background:#fff;
    padding:30px 20px;
    border-radius:10px;
    box-shadow:0 5px 15px rgba(0,0,0,0.08);
    transition:0.3s;
}

.feature-item:hover{
    transform:translateY(-5px);
}

.feature-item i{
    font-size:30px;
    color:#2f5edb;
    margin-bottom:15px;
}

.feature-item h3{
    font-size:16px;
    font-weight:600;
}
/* ================= RESPONSIVE ================= */
@media(max-width:992px){
    .features-grid{
        grid-template-columns:repeat(2,1fr);
    }
    .footer-content{
        grid-template-columns:repeat(2,1fr);
    }
}

@media(max-width:768px){
    .features-grid{
        grid-template-columns:1fr;
    }
    .footer-content{
        grid-template-columns:1fr;
    }
}

</style>
</head>
<body>
<?php include "header.php"; ?>
<!-- ================= BANNER ================= -->
<section class="banner-carousel">
    <div class="carousel-container">
      <!-- Slide 1 -->
      <div class="carousel-slide active slide1">
        <div class="slide-content">
        </div>
      </div>
  
      <!-- Slide 2 -->
      <div class="carousel-slide slide2">
        <div class="slide-content">
          <h2>Expert Faculty & Quality Education</h2>
          <p>Learn from the Best</p>
        </div>
      </div>
  
      <!-- Slide 3 -->
      <div class="carousel-slide slide3">
        <div class="slide-content">
        </div>
      </div>
  
      <!-- Arrows -->
      <button class="carousel-btn prev" id="prevBtn">&#10094;</button>
      <button class="carousel-btn next" id="nextBtn">&#10095;</button>
  
      <!-- Dots -->
      <div class="carousel-dots">
        <span class="dot active"></span>
        <span class="dot"></span>
        <span class="dot"></span>
      </div>
    </div>
  </section>  
<!-- ================= WHY CHOOSE US ================= -->
<section class="why-choose">
    <div class="container">
        <h2 class="section-title">Why should you choose AARAL?</h2>

        <div class="features-grid">
    <div class="feature-item"><i class="fas fa-trophy"></i><h3>Consistently producing achievers</h3></div>
    <div class="feature-item"><i class="fas fa-graduation-cap"></i><h3>Quality education to all</h3></div>
    <div class="feature-item"><i class="fas fa-users"></i><h3>Empowering rural students</h3></div>
    <div class="feature-item"><i class="fas fa-star"></i><h3>Affordable & accessible</h3></div>
    <div class="feature-item"><i class="fas fa-lightbulb"></i><h3>Career guidance</h3></div>
    <div class="feature-item"><i class="fas fa-heart"></i><h3>Helping society</h3></div>
    <div class="feature-item"><i class="fas fa-book-open"></i><h3>Comprehensive syllabus</h3></div>
    <div class="feature-item"><i class="fas fa-chalkboard-teacher"></i><h3>Expert faculty support</h3></div>
</div>
    </div>
</section>
<?php include 'footer.php'; ?>
<script>
    let slides = document.querySelectorAll(".carousel-slide");
    let dots = document.querySelectorAll(".dot");
    let current = 0;
    
    function showSlide(index){
        slides.forEach(s => s.classList.remove("active"));
        dots.forEach(d => d.classList.remove("active"));
    
        slides[index].classList.add("active");
        dots[index].classList.add("active");
        current = index;
    }
    
    document.getElementById("nextBtn").onclick = () => {
        let next = (current + 1) % slides.length;
        showSlide(next);
    };
    
    document.getElementById("prevBtn").onclick = () => {
        let prev = (current - 1 + slides.length) % slides.length;
        showSlide(prev);
    };
    
    dots.forEach((dot,i)=>{
        dot.onclick = () => showSlide(i);
    });
    
    /* AUTO PLAY 4 seconds */
    setInterval(()=>{
        let next = (current + 1) % slides.length;
        showSlide(next);
    },4000);
    </script>
    <!-- Bootstrap JS Bundle (includes Popper) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>