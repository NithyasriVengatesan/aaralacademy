<?php
session_start();
include "db.php";

$error = "";

// Only run login logic when form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';

    $result = mysqli_query($conn, "SELECT * FROM admins WHERE username='$username'");

    if ($result && mysqli_num_rows($result) == 1) {

        $row = mysqli_fetch_assoc($result);

        // If you are NOT using password_hash yet
        if ($password == $row['password']) {

            $_SESSION['admin_logged_in'] = true;
            $_SESSION['admin'] = $username;

            header("Location: remove_student.php");
            exit();
        } else {
            $error = "Invalid Password";
        }

    } else {
        $error = "Invalid Username";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Login</title>

<style>

/* RESET */
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family: Arial, Helvetica, sans-serif;
}

/* ===== SINGLE BACKGROUND COLOR ===== */
body{
    background:#eef1f6;     /* ONE uniform color */
}

/* ===== HEADER ===== */
.header{
    width:100%;
    background:#ffffff;
    padding:12px 30px;
    display:flex;
    align-items:center;
    justify-content:space-between;
    box-shadow:0 2px 6px rgba(0,0,0,0.1);
}

.logo{
    font-size:22px;
    font-weight:bold;
    color:#1e4db7;
}
/* ===== MAIN SECTION (REDUCED GAP) ===== */
.main{
    min-height: calc(100vh - 70px);
    display:flex;
    align-items:center;     /* vertical center */
    justify-content:center;
    padding:20px;           /* small spacing only */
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

.input{
    width:100%;
    padding:10px;
    margin:10px 0;
    border-radius:8px;
    border:1px solid #ccc;
}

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

.forgot{
    margin-top:12px;
    font-size:13px;
    color:#2f5bd3;
}

</style>
</head>

<body>
<?php include "header.php"; ?>
<!-- LOGIN AREA -->
<div class="main">
    <div class="card">
        <h2>Admin Login</h2>

        <form method="POST">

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

            <button class="login-btn" type="submit">
                Login
            </button>

        </form>

        <?php if(isset($error)) echo "<p style='color:red;margin-top:10px;'>$error</p>"; ?>

    </div>
</div>
<?php include "footer.php"; ?>
<script src="clean-url.js"></script>
</body>
</html>