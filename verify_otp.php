<?php
session_start();
require 'db.php';

// -------------------------
// Check required session variables
// -------------------------
if (!isset($_SESSION['reset_email'], $_SESSION['reset_username'])) {
    $error = "Session expired. Please start the password reset process again.";
} else {
    $email = $_SESSION['reset_email'];
    $username = $_SESSION['reset_username'];
}

// -------------------------
// Handle OTP submission
// -------------------------
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($username)) {

    $enteredOtp = trim($_POST['otp']);

    $stmt = $conn->prepare("SELECT reset_otp, otp_expiry FROM students WHERE username=?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 0) {
        $error = "User not found.";
    } else {
        $row = $result->fetch_assoc();

        if (new DateTime() > new DateTime($row['otp_expiry'])) {
            session_unset();
            session_destroy();
            $error = "OTP expired. Please request a new one.";
        } elseif ($enteredOtp !== $row['reset_otp']) {
            $error = "Invalid OTP. Please try again.";
        } else {
            $_SESSION['otp_verified'] = true;
            header("Location: reset_password.php");
            exit;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Verify OTP</title>

<style>
/* =========================
   GLOBAL
========================= */
body {
    margin: 0;
    font-family: "Segoe UI", Arial, sans-serif;
    background: linear-gradient(135deg,#e8f1ff,#ffffff);
}

/* =========================
   PAGE LAYOUT
========================= */
.page-wrapper {
    padding-top: 140px; /* space for header */
    display: flex;
    justify-content: center;
    align-items: center;
    min-height: 80vh;
}

/* =========================
   OTP CARD
========================= */
.otp-card {
    background: #fff;
    padding: 40px 30px;
    border-radius: 15px;
    box-shadow: 0 8px 30px rgba(0,0,0,0.1);
    text-align: center;
    width: 100%;
    max-width: 420px;
    animation: fadeIn 0.5s ease-in-out;
}

/* Heading */
.otp-card h2 {
    color: #1b3c73;
    margin-bottom: 15px;
}

/* Text */
.otp-card p {
    font-size: 15px;
    margin-bottom: 25px;
    color: #444;
}

/* Input */
.otp-card input[type="text"] {
    width: 100%;
    padding: 13px;
    font-size: 16px;
    border-radius: 8px;
    border: 1px solid #ccc;
    margin-bottom: 20px;
    outline: none;
    transition: 0.3s;
}

.otp-card input[type="text"]:focus {
    border-color: #1e3a8a;
    box-shadow: 0 0 6px rgba(30,58,138,0.2);
}

/* Button */
.otp-card button {
    width: 100%;
    padding: 13px;
    font-size: 16px;
    background: linear-gradient(135deg,#2b5fd9,#1e3a8a);
    color: #fff;
    border: none;
    border-radius: 10px;
    font-weight: 600;
    cursor: pointer;
    transition: 0.3s;
}

.otp-card button:hover {
    background: linear-gradient(135deg,#1e3a8a,#2b5fd9);
    transform: translateY(-2px);
}

/* Error Message */
.error-msg {
    background: #ffe5e5;
    color: #b30000;
    padding: 10px;
    border-radius: 8px;
    margin-bottom: 15px;
    font-size: 14px;
}

/* Animation */
@keyframes fadeIn {
    from {opacity:0; transform: translateY(10px);}
    to {opacity:1; transform: translateY(0);}
}

/* Responsive */
@media(max-width:500px){
    .otp-card {
        padding: 30px 20px;
    }
}
</style>

</head>
<body>

<?php include "header.php"; ?>

<div class="page-wrapper">
    <div class="otp-card">
        <h2>Verify OTP</h2>

        <?php if(isset($error)): ?>
            <div class="error-msg"><?= $error ?></div>
        <?php endif; ?>

        <?php if(isset($email)): ?>
            <p>An OTP has been sent to your email:<br>
            <strong><?= htmlspecialchars($email) ?></strong></p>
        <?php endif; ?>

        <form method="POST">
            <input type="text" name="otp"
                   placeholder="Enter 6-digit OTP"
                   required
                   pattern="\d{6}"
                   maxlength="6"
                   title="Enter 6 digit OTP">

            <button type="submit">Verify OTP</button>
        </form>
    </div>
</div>
<script src="clean-url.js"></script>
<?php include "footer.php"; ?>
</body>
</html>
this has to take the email from the username field not from the email fireld of the student table