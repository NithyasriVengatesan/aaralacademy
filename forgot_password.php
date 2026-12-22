<?php
$pageTitle = "Forgot Password | Student Portal";
include "header.php";
?>

<style>
.auth-wrapper{
    min-height:80vh;
    margin-top:200px;
    display:flex;
    justify-content:center;
    align-items:center;
    padding:40px 20px;
    background:linear-gradient(135deg,#e8f1ff,#ffffff);
}

.card{
    background:#fff;
    padding:40px;
    width:360px;
    border-radius:12px;
    box-shadow:0 10px 30px rgba(0,0,0,0.1);
    text-align:center;
}

.card h2{
    margin-bottom:25px;
}

.card input{
    width:100%;
    padding:12px;
    margin-bottom:15px;
    border:1px solid #ccc;
    border-radius:6px;
    font-size:14px;
}

.card button{
    width:100%;
    padding:12px;
    border:none;
    background:#4a7cff;
    color:#fff;
    border-radius:6px;
    cursor:pointer;
    transition:0.3s;
}

.card button:hover{
    background:#345fe0;
}

.card a{
    display:block;
    margin-top:15px;
    font-size:13px;
    text-decoration:none;
    color:#4a7cff;
}
</style>

<section class="auth-wrapper">
    <div class="card">

        <h2>Forgot Password</h2>

        <form method="post" action="send_otp.php" autocomplete="off">
            <input type="text" name="username" placeholder="Username" required>
            <input type="email" name="email" placeholder="Registered Email" required>
            <button type="submit">Send OTP</button>
        </form>

        <a href="student_login.php">← Back to Login</a>

    </div>
</section>
<?php include "footer.php"; ?>
<script src="clean-url.js"></script>