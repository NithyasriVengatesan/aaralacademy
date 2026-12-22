<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Student Login</title>

<link rel="stylesheet" href="header.css">

<style>

/* ===== RESET (Same as Admin) ===== */
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family: Arial, Helvetica, sans-serif;
}

/* ===== SAME BACKGROUND ===== */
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

/* Optional: overlay for readability */
body::before {
    content: "";
    position: fixed;
    top:0;
    left:0;
    width:100%;
    height:100%;
    z-index:0;
}

/* Ensure card is above overlay */
.main, .card{
    position: relative;
    z-index:1;
}

/* Remove header gap */
header{
    margin-bottom:0 !important;
}

/* ===== MAIN AREA ===== */
.main{
    min-height: calc(100vh - 80px);
    display:flex;
    align-items:center;
    justify-content:center;
    padding:20px;
}

/* ===== LOGIN CARD ===== */
.card{
    width:340px;
    background:#fff;
    padding:28px;
    border-radius:14px;
    box-shadow:0 8px 25px rgba(0,0,0,0.12);
    text-align:center;
}

.card h2{
    margin-bottom:20px;
    color:#1e4db7;
}

/* INPUT */
.input{
    width:100%;
    padding:10px;
    margin:10px 0;
    border-radius:8px;
    border:1px solid #ccc;
}

/* BUTTON */
.login-btn{
    width:100%;
    padding:11px;
    margin-top:10px;
    background:#2f5bd3;
    color:white;
    border:none;
    border-radius:8px;
    font-size:15px;
    cursor:pointer;
}

.login-btn:hover{
    background:#2448b5;
}

/* LINK */
.forgot{
    margin-top:12px;
    font-size:13px;
}

.forgot a{
    color:#2f5bd3;
    text-decoration:none;
}

/* ERROR */
.error{
    color:red;
    margin-top:12px;
}

</style>
</head>

<body>

<?php include "header.php"; ?>

<div class="main">

    <div class="card">
        <h2>Student Login</h2>

        <form method="POST" autocomplete="off">

            <input class="input"
                   type="text"
                   name="username"
                   placeholder="Username"
                   required>

            <input class="input"
                   type="password"
                   name="password"
                   placeholder="Password"
                   required>

            <button class="login-btn"
                    type="submit"
                    formaction="student_auth.php">
                Login
            </button>

            <div class="forgot">
                <a href="forgot_password.php">
                    Forgot Password?
                </a>
            </div>

        </form>

        <?php
        if(isset($_SESSION['error'])){
            echo "<p class='error'>".$_SESSION['error']."</p>";
            unset($_SESSION['error']);
        }
        ?>

    </div>

</div>
<script src="clean-url.js"></script>
<?php include "footer.php"; ?>
</body>
</html>