<?php
session_start();
require "db.php"; // your DB connection

if (!isset($_SESSION['student_username'])) {
    header("Location: student_login.php");
    exit;
}

// Get the course from URL
$course = isset($_GET['subject']) ? $_GET['subject'] : '';

// Fetch PDFs for this course
$stmt = $conn->prepare("SELECT id, title FROM pdf_files WHERE course = ?");
$stmt->bind_param("s", $course);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html>
<head>
    <title><?php echo ucfirst($course); ?> Materials</title>
    <style>
        body { font-family: Arial; padding: 40px; background: #f4f6f9; }
        h2 { color: #1e3c72; }
        a.pdf-link {
            display: block;
            margin: 12px 0;
            text-decoration: none;
            color: #2a5298;
            font-size: 18px;
        }
        a.pdf-link:hover { text-decoration: underline; }
    </style>
</head>
<body>

<h2><?php echo ucfirst($course); ?> PDFs</h2>

<?php if ($result->num_rows > 0): ?>
    <?php while($row = $result->fetch_assoc()): ?>
        <a class="pdf-link" href="view_pdf.php?id=<?php echo $row['id']; ?>" target="_blank">
            <?php echo htmlspecialchars($row['title']); ?>
        </a>
    <?php endwhile; ?>
<?php else: ?>
    <p>No PDFs available for this course.</p>
<?php endif; ?>
<script src="clean-url.js"></script>
<?php include "footer.php"; ?>
</body>
</html>
