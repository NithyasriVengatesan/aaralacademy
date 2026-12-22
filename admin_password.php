<?php
session_start();
require "db.php";

ini_set('display_errors',1);
error_reporting(E_ALL);

$message = "";
$message_type = "";

/* =========================
   PASSWORD CHANGE PROCESS
   ========================= */
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $newPassword = $_POST['new_password'];
    $confirmPassword = $_POST['confirm_password'];

    if ($newPassword != $confirmPassword) {
        $message = "Passwords do not match.";
        $message_type = "error";
    } else {
        $sql = "UPDATE admin SET password='$newPassword' WHERE id=1";

        if ($conn->query($sql) === TRUE) {
            $message = "Password updated successfully!";
            $message_type = "success";
        } else {
            $message = "Error updating password: " . $conn->error;
            $message_type = "error";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Admin Password Change | Aaral Academy</title>
<meta name="viewport" content="width=device-width, initial-scale=1">

<link rel="stylesheet" href="admin_style.css">

<style>
body{
    font-family:Segoe UI, Arial;
    margin:0;
    background:#eef5ff;
    display:flex;
    flex-direction:column;
}

.page-content{
    flex:1;
    display:flex;
    justify-content:center;
    align-items:center;
    padding:40px 20px;
    margin-left: 300px; /* match sidebar space */
    margin-right: 0;
    margin-top: 200px;
    margin-bottom: 50px;
}

.card{
    background:#fff;
    padding:40px;
    width:380px;
    border-radius:12px;
    box-shadow:0 10px 30px rgba(0,0,0,0.1);
    text-align:center;
}

.card h2{
    color:#1b3c73;
    margin-bottom:25px;
}

input{
    width:100%;
    padding:12px;
    margin:10px 0;
    border:1px solid #ccc;
    border-radius:6px;
}

input:focus{
    border-color:#1b3c73;
}

button{
    width:100%;
    padding:12px;
    border:none;
    background:#1b3c73;
    color:white;
    border-radius:6px;
    cursor:pointer;
    font-size:16px;
    font-weight:600;
}

button:hover{
    background:#164471;
}

.msg{
    margin-bottom:10px;
    font-weight:bold;
}

.error{ color:#e53935; }
.success{ color:#43a047; }

@media(max-width:500px){
    .card{
        padding:30px 20px;
    }
}
</style>
</head>

<body>

<?php include "sidebar.php"; ?>
<?php include "header.php"; ?>

<main class="page-content">

<div class="card">

<h2>Admin Password Change</h2>

<?php if(!empty($message)){ ?>
<div class="msg <?php echo $message_type; ?>">
    <?php echo $message; ?>
</div>
<?php } ?>

<form method="POST">

<input type="password" name="new_password" placeholder="New Password" required>
<input type="password" name="confirm_password" placeholder="Confirm Password" required>

<button type="submit">Change Password</button>

</form>

</div>

</main>

<?php include "footer.php"; ?>
</body>
</html>