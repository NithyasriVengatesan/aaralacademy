<?php
session_start();
require "db.php";
$success = "";

/* ========= DELETE MATERIAL ========= */
if (isset($_GET['delete_id'])) {

    $id = intval($_GET['delete_id']);

    // Fetch file path from DB
    $stmt = $conn->prepare("SELECT file_path FROM pdf_files WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $file = $result->fetch_assoc();
        $file_path = __DIR__ . "/secure_pdfs/" . $file['file_path'];

        // Delete file from server
        if (file_exists($file_path)) {
            unlink($file_path);
        }

        // Delete DB record
        $del_stmt = $conn->prepare("DELETE FROM pdf_files WHERE id = ?");
        $del_stmt->bind_param("i", $id);
        $del_stmt->execute();
        $del_stmt->close();

        $success = "Material removed successfully!";
    } else {
        $success = "Material not found!";
    }

    $stmt->close();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Remove Materials - AARAL ACADEMY</title>

<!-- GLOBAL ADMIN CSS -->
<link rel="stylesheet" href="css/admin_style.css">

<style>
/* ===== PAGE-SPECIFIC STYLES ===== */
body {
    font-family: 'Poppins', sans-serif;
    background-color: #f3f4f6;
    margin: 0;
}

/* Wrapper shifted to make space for sidebar */
.page-wrapper {
    margin-left: 250px;  /* sidebar width */
    padding: 40px 0;     /* vertical padding */
}

/* Page Heading */
h2 {
    font-size: 26px;
    margin-bottom: 25px;
    color: #333;
    padding-left: 20px; /* align with cards */
}

/* Success Message */
.success {
    background-color: #d1fae5;
    color: #065f46;
    padding: 12px 15px;
    border-radius: 6px;
    margin-bottom: 20px;
    font-weight: 500;
    margin-left: 20px;
    margin-right: 20px;
}

/* Course Heading */
.course-title {
    display: block;
    color: #111;
    font-size: 20px;
    font-weight: 600;
    margin: 30px 20px 15px 20px;
    letter-spacing: 0.5px;
    padding-bottom: 6px;
}

/* Material Card - FULL WIDTH */
.material-card {
    background: #ffffff;
    padding: 18px 22px;
    margin: 0 50px 15px 50px; /* full width with side margins */
    border-radius: 10px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    box-shadow: 0 3px 8px rgba(0,0,0,0.08);
    transition: 0.3s ease;
}

.material-card:hover {
    transform: translateY(-2px);
}

.material-info strong {
    font-size: 17px;
    color: #222;
}

.material-info small {
    color: #666;
}

/* Remove Button */
.remove-btn {
    background-color: #ef4444;
    color: white;
    padding: 8px 18px;
    border-radius: 6px;
    text-decoration: none;
    font-size: 14px;
    font-weight: 500;
    transition: 0.3s ease;
}

.remove-btn:hover {
    background-color: #dc2626;
}

/* Back Button */
.back-btn {
    display: inline-block;
    margin: 25px 20px 0 20px;
    padding: 9px 18px;
    background-color: #3b82f6;
    color: white;
    text-decoration: none;
    border-radius: 6px;
    font-weight: 500;
    transition: 0.3s ease;
}

.back-btn:hover {
    background-color: #2563eb;
}

/* Responsive adjustments */
@media screen and (max-width: 768px) {
    .page-wrapper {
        margin-left: 0;
        padding: 20px 0;
    }

    .material-card {
        flex-direction: column;
        align-items: flex-start;
    }

    .remove-btn {
        margin-top: 10px;
    }
}
</style>
</head>
<body>

<!-- HEADER -->
<?php include "header.php"; ?>

<!-- SIDEBAR -->
<?php include "sidebar.php"; ?>

<!-- MAIN CONTENT -->
<div class="page-wrapper">

    <h2>Remove Study Materials</h2>

    <?php if (!empty($success)) { ?>
        <div class="success"><?php echo $success; ?></div>
    <?php } ?>

    <?php
    // Fetch all materials grouped by course
    $result = $conn->query("SELECT * FROM pdf_files ORDER BY course, id DESC");
    $currentCourse = "";

    while ($row = $result->fetch_assoc()) {
        // Print course heading if new course
        if ($row['course'] !== $currentCourse) {
            $currentCourse = $row['course'];
            echo '<h3 class="course-title">' . htmlspecialchars($currentCourse) . '</h3>';
        }
        ?>
        <div class="material-card">
            <div class="material-info">
                <strong><?php echo htmlspecialchars($row['title']); ?></strong><br>
                <small>Uploaded: <?php echo htmlspecialchars($row['upload_date']); ?></small>
            </div>

            <a class="remove-btn"
               href="remove_materials.php?delete_id=<?php echo $row['id']; ?>"
               onclick="return confirm('Are you sure you want to remove this material?');">
               Remove
            </a>
        </div>
    <?php } ?>

    <a class="back-btn" href="admin_dashboard.php">← Back to Dashboard</a>

</div>
<script src="clean-url.js"></script>
<?php include "footer.php"; ?>
</body>
</html>
