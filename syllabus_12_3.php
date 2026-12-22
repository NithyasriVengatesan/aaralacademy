<?php
session_start();
require "db.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Syllabus - Academy</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

<style>

/* ===== GLOBAL ===== */
body{
    margin:0;
    font-family:'Poppins',sans-serif;
    background:#eef1f7;
}

/* ===== WRAPPER ===== */
.wrapper{
    display:flex;
}

/* ===== SIDEBAR ===== */
.sidebar{
    width:270px;
    background:linear-gradient(180deg,#2563EB,#1D4ED8);
    position:fixed;
    top:170px;                 /* header height */
    left:0;
    height:calc(100vh - 170px);
    color:white;
    box-shadow:4px 0 12px rgba(0,0,0,.1);
    overflow-y:auto;
}

/* SIDEBAR HEADER */
.sidebar-header{
    display:flex;
    align-items:center;
    gap:12px;
    padding:20px;
    border-bottom:1px solid rgba(255,255,255,.15);
}

/* AVATAR */
.avatar{
    width:45px;
    height:45px;
    border-radius:50%;
    background:#fff;
    color:#2563EB;
    display:flex;
    align-items:center;
    justify-content:center;
    font-weight:700;
    font-size:20px;
}

/* TITLE */
.sidebar-title{
    font-size:18px;
    font-weight:600;
}

/* MENU ITEMS */
.sidebar-item{
    font-weight:normal;
    font-size:15px;
    padding:12px 25px;
    color:#dbeafe;
    margin:0;
}

/* ===== CONTENT AREA ===== */
.content{
    margin-left:270px;                 /* space for sidebar */
    margin-top:170px;                  /* space for header */
    padding:40px 50px;
    width:calc(100% - 270px);
    min-height:calc(100vh - 170px);
    box-sizing:border-box;
}

/* ===== ACCORDION CARD ===== */
.card-professional{
    background:#ffffff;
    border-radius:16px;
    box-shadow:0 8px 20px rgba(0,0,0,0.08);
    margin-bottom:25px;
    overflow:hidden;
    transition:.3s;
}

.card-professional:hover{
    transform:translateY(-3px);
    box-shadow:0 12px 25px rgba(0,0,0,0.12);
}

/* CARD HEADER */
.card-header{
    display:flex;
    justify-content:space-between;
    align-items:center;
    background:#3B82F6;
    padding:20px 25px;
    color:#fff;
    cursor:pointer;
}

.card-header h2{
    margin:0;
    font-size:20px;
    font-weight:600;
}

/* ARROW */
.arrow{
    font-size:18px;
    transition:.3s;
}

.card-header.active .arrow{
    transform:rotate(90deg);
}

/* BODY */
.card-body{
    max-height:0;
    overflow:hidden;
    transition:max-height .3s ease, padding .3s ease;
}

.card-body.open{
    padding:20px 25px;
    max-height:1000px;
}

/* TOPIC ITEMS */
.topic, .topics-list li{
    background:#f1f5f9;
    padding:12px 15px;
    border-radius:10px;
    margin-bottom:10px;
    font-size:15px;
    color:#1e293b;
    list-style:none;
    transition:.2s;
}

.topic:hover,
.topics-list li:hover{
    background:#e2e8f0;
    transform:scale(1.02);
}

.topics-list{
    padding:0;
    margin:0;
}
.syllabus-heading {
    text-align: center;
    font-size: 2em;
    margin-bottom: 20px;
    color: #333;
}

</style>
</head>

<body>

<?php include "header.php"; ?>

<div class="wrapper">

    <!-- ===== SIDEBAR ===== -->
    <div class="sidebar">

        <div class="sidebar-header">
            <div class="avatar">📘</div>
            <div class="sidebar-title">Syllabus</div>
        </div>

        <h3 class="sidebar-item">• Language Test</h3>
        <h3 class="sidebar-item">• General Studies</h3>
        <h3 class="sidebar-item">• Aptitude & Mental Ability</h3>
        <h3 class="sidebar-item">• Exam Pattern</h3>

    </div>

    <!-- ===== CONTENT ===== -->
    <div class="content">
    <h1 class="syllabus-heading">Syllabus</h1>
        <!-- SECTION 1 -->
        <div class="card-professional">
            <div class="card-header" onclick="toggleCard(this)">
                <h2>Tamil / General English</h2>
                <span class="arrow">▶</span>
            </div>
            <div class="card-body">
                <ul class="topics-list">
                    <li>Grammar & Vocabulary</li>
                    <li>Sentence Jumbles & Writing Skills</li>
                    <li>Reading Comprehension</li>
                    <li>Translation (Tamil ↔ English)</li>
                    <li>Literature & Culture</li>
                </ul>
            </div>
        </div>

        <!-- SECTION 2 -->
        <div class="card-professional">
            <div class="card-header" onclick="toggleCard(this)">
                <h2>General Studies</h2>
                <span class="arrow">▶</span>
            </div>
            <div class="card-body">
                <div class="topic">General Science</div>
                <div class="topic">Current Affairs</div>
                <div class="topic">Geography</div>
                <div class="topic">History & Culture</div>
                <div class="topic">Indian Polity</div>
                <div class="topic">Economy</div>
            </div>
        </div>

        <!-- SECTION 3 -->
        <div class="card-professional">
            <div class="card-header" onclick="toggleCard(this)">
                <h2>Aptitude & Mental Ability</h2>
                <span class="arrow">▶</span>
            </div>
            <div class="card-body">
                <div class="topic">Numerical Ability</div>
                <div class="topic">Problem Solving</div>
                <div class="topic">Reasoning</div>
                <div class="topic">Data Interpretation</div>
            </div>
        </div>

        <!-- SECTION 4 -->
        <div class="card-professional">
            <div class="card-header" onclick="toggleCard(this)">
                <h2>Exam Pattern</h2>
                <span class="arrow">▶</span>
            </div>
            <div class="card-body">
                <div class="topic">Total Marks: 300</div>
                <div class="topic">Language: 150</div>
                <div class="topic">General Studies: 150</div>
                <div class="topic">Aptitude: 25</div>
                <div class="topic">Duration: 3 Hours</div>
                <div class="topic">No Negative Marking</div>
            </div>
        </div>

    </div>

</div>

<!-- ===== SCRIPT ===== -->
<script>
function toggleCard(header){
    const body = header.nextElementSibling;
    const isOpen = body.classList.contains('open');

    document.querySelectorAll('.card-body').forEach(b=>{
        b.classList.remove('open');
        b.previousElementSibling.classList.remove('active');
    });

    if(!isOpen){
        body.classList.add('open');
        header.classList.add('active');
    }
}
</script>

<?php include "footer.php"; ?>

</body>
</html>