<?php
session_start();
require "db.php";

$success = "";
$error = "";

/* ---------------- DELETE STUDENT ---------------- */
if (isset($_GET['delete_email'])) {

    $email = $_GET['delete_email'];

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Invalid email!";
    } else {

        // delete from students table
        $stmt1 = $conn->prepare("DELETE FROM students WHERE email=?");
        $stmt1->bind_param("s", $email);
        $stmt1->execute();

        // delete from registration table
        $stmt2 = $conn->prepare("DELETE FROM registration WHERE email=?");
        $stmt2->bind_param("s", $email);
        $stmt2->execute();

        if ($stmt1->affected_rows > 0 || $stmt2->affected_rows > 0) {
            $success = "Student removed successfully!";
        } else {
            $error = "Student not found!";
        }

        $stmt1->close();
        $stmt2->close();
    }
}

/* ---------------- FETCH STUDENTS ---------------- */
$result = $conn->query("SELECT name, email, course FROM registration ORDER BY email DESC");

if (!$result) {
    die("SQL ERROR: " . $conn->error);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Remove Students - AARAL ACADEMY</title>
<link rel="stylesheet" href="css/admin_style.css">

<style>
body { font-family: Arial; background:#f3f4f6; margin:0; }
.page-wrapper { margin-left:250px; padding:40px 0; }
.container { width:90%; max-width:1100px; margin:auto; }

h2 { margin-bottom:25px; }
.main-content{
    margin-left:0 px;
    margin-top:120px;
}

.success { background:#28a745; color:#fff; padding:10px; border-radius:6px; margin-bottom:20px; }
.error { background:#dc3545; color:#fff; padding:10px; border-radius:6px; margin-bottom:20px; }

.students-table { width:100%; border-collapse:collapse; background:#fff; }
.students-table th, .students-table td { padding:12px; border:1px solid #ddd; text-align:left; }
.students-table th { background:#2a5298; color:white; }

.remove-btn {
    padding:6px 14px;
    background:#dc3545;
    color:#fff;
    text-decoration:none;
    border-radius:5px;
}
.remove-btn:hover { background:#a71d2a; }

@media(max-width:768px){
    .page-wrapper{margin-left:0;}
}
</style>
</head>

<body>

<?php include "header.php"; ?>
<?php include "sidebar.php"; ?>
<div class="main-content">
<div class="page-wrapper">
<div class="container">

<h2>Remove Students</h2>

<?php if($success) echo "<div class='success'>$success</div>"; ?>
<?php if($error) echo "<div class='error'>$error</div>"; ?>

<?php if($result->num_rows > 0): ?>
<table class="students-table">
<thead>
<tr>
<th>S.No</th>
<th>Name</th>
<th>Email</th>
<th>Course</th>
<th>Action</th>
</tr>
</thead>

<tbody>
<?php 
$sn = 1;
while($row = $result->fetch_assoc()): 
?>
<tr>
<td><?= $sn++ ?></td>
<td><?= htmlspecialchars($row['name']) ?></td>
<td><?= htmlspecialchars($row['email']) ?></td>
<td><?= htmlspecialchars($row['course']) ?></td>
<td>
<a class="remove-btn"
href="remove_student.php?delete_email=<?= urlencode($row['email']) ?>"
onclick="return confirm('Remove this student permanently?');">
Remove
</a>
</td>
</tr>
<?php endwhile; ?>
</tbody>
</table>

<?php else: ?>
<p>No registered students found.</p>
<?php endif; ?>

</div>
</div>
</div>
<?php include "footer.php"; ?>
</body>
</html>