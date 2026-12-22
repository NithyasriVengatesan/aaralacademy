<?php
session_start();
require "db.php";

// -------------------------
// Check session
// -------------------------
if (!isset($_SESSION['reset_username'], $_SESSION['otp_verified']) || $_SESSION['otp_verified'] !== true) {
    die("Unauthorized access or session expired");
}

$username = $_SESSION['reset_username'];
$error = "";

// -------------------------
// Handle password reset
// -------------------------
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $password        = trim($_POST['password']);
    $confirmPassword = trim($_POST['confirm_password']);

    if (strlen($password) < 4) {
        $error = "Password must be at least 4 characters.";
    } elseif ($password !== $confirmPassword) {
        $error = "Passwords do not match.";
    } else {

        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        $stmt = $conn->prepare("UPDATE students 
                                SET password=?, 
                                    reset_otp=NULL, 
                                    otp_expiry=NULL, 
                                    password_changed=1 
                                WHERE username=?");

        $stmt->bind_param("ss", $hashedPassword, $username);

        if ($stmt->execute()) {

            unset($_SESSION['reset_username'], 
                  $_SESSION['otp_verified'], 
                  $_SESSION['reset_email']);

            header("Location: student_login.php?reset=success");
            exit;

        } else {
            $error = "Failed to update password.";
        }
    }
}
?>

<?php include "header.php"; ?>

<style>
.reset-wrapper{
    min-height:80vh;
    display:flex;
    justify-content:center;
    align-items:center;
    padding:120px 20px 40px;
    background:#f4f7fb;
}

.reset-card{
    background:#fff;
    padding:40px 30px;
    border-radius:12px;
    box-shadow:0 6px 20px rgba(0,0,0,0.1);
    width:100%;
    max-width:400px;
    text-align:center;
}

.reset-card h2{
    color:#1b3c73;
    margin-bottom:25px;
}

.reset-card input{
    width:100%;
    padding:12px;
    margin-bottom:20px;
    font-size:16px;
    border-radius:6px;
    border:1px solid #ccc;
    outline:none;
    transition:0.3s;
}

.reset-card input:focus{
    border-color:#1b3c73;
}

.reset-card button{
    width:100%;
    padding:12px;
    font-size:16px;
    background:linear-gradient(135deg,#2b5fd9,#1e3a8a);
    color:#fff;
    border:none;
    border-radius:8px;
    font-weight:600;
    cursor:pointer;
    transition:0.3s;
}

.reset-card button:hover{
    background:linear-gradient(135deg,#1e3a8a,#2b5fd9);
}

.error-msg{
    background:#ffe5e5;
    color:#b30000;
    padding:10px;
    border-radius:6px;
    margin-bottom:15px;
    font-size:14px;
}

@media(max-width:500px){
    .reset-card{
        padding:30px 20px;
    }
}
</style>

<section class="reset-wrapper">
    <div class="reset-card">
        <form method="POST">
            <h2>Reset Password</h2>

            <?php if($error): ?>
                <div class="error-msg"><?= $error ?></div>
            <?php endif; ?>

            <input type="password" name="password" placeholder="Enter New Password" required>
            <input type="password" name="confirm_password" placeholder="Confirm New Password" required>
            <button type="submit">Update Password</button>
        </form>
    </div>
</section>
<script src="clean-url.js"></script>
<?php include "footer.php"; ?>