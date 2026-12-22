<?php
session_start();
require "db.php";

$message = "";
$message_type = "";

/* =========================
   UPLOAD PROCESS
   ========================= */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['pdf_file'])) {

    $course = $_POST['course'] ?? '';
    $title  = trim($_POST['title'] ?? '');

    if (empty($course)) {
        $message = "Please select a course.";
        $message_type = "error";
    }
    elseif (empty($title)) {
        $message = "Please enter material title.";
        $message_type = "error";
    }
    elseif ($_FILES['pdf_file']['error'] !== 0) {
        $message = "File upload error!";
        $message_type = "error";
    }
    else {

        /* =========================
           UPLOAD DIRECTORY
           htdocs/aaral/assets/pdf/
           ========================= */
           $upload_dir = __DIR__ . "/assets/pdf/";
        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0777, true);
        }

        /* =========================
           VALIDATE PDF
           ========================= */
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mime = finfo_file($finfo, $_FILES['pdf_file']['tmp_name']);
        finfo_close($finfo);

        if ($mime !== 'application/pdf') {
            $message = "Only PDF files allowed!";
            $message_type = "error";
        }
        else {

            /* =========================
               UNIQUE FILE NAME
               ========================= */
            $hash = md5(uniqid('', true));
            $file_name = $course . "_" . $hash . ".pdf";
            $target_file = $upload_dir . $file_name;
        
            if (move_uploaded_file($_FILES['pdf_file']['tmp_name'], $target_file)) {

                /* =========================
                   STORE IN DATABASE
                   ========================= */
                $stmt = $conn->prepare("INSERT INTO pdf_files (title, file_path, course) VALUES (?, ?, ?)");
                $stmt->bind_param("sss", $title, $file_name, $course);

                if ($stmt->execute()) {

                    $message = "Upload Successful! Redirecting...";
                    $message_type = "success";

                    echo "<script>
                        setTimeout(()=>{
                            window.location='admin_dashboard.php';
                        },2000);
                    </script>";

                } else {
                    $message = "Database error: " . $stmt->error;
                    $message_type = "error";
                }

                $stmt->close();

            } else {
                $message = "Failed to move uploaded file!";
                $message_type = "error";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Upload Materials</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link rel="stylesheet" href="css/admin_style.css">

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
    margin-left: 300px; /* or use margin-left: 20px; to shift right */
    margin-right: 0;
    margin-top: 200px;   /* moves the form down */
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

select,input{
    width:100%;
    padding:12px;
    margin:10px 0;
    border:1px solid #ccc;
    border-radius:6px;
}

button{
    width:100%;
    padding:12px;
    border:none;
    background:#4a7cff;
    color:white;
    border-radius:6px;
    cursor:pointer;
    font-size:15px;
}

button:hover{
    background:#345fe0;
}

.msg{
    margin-bottom:10px;
    font-weight:bold;
}

.error{ color:#e53935; }
.success{ color:#43a047; }
</style>
</head>

<body>

<?php include "sidebar.php"; ?>
<?php include "header.php"; ?>

<main class="page-content">

<div class="card">

<h2>Upload Study Materials</h2>

<?php if(!empty($message)){ ?>
<div class="msg <?php echo $message_type; ?>">
    <?php echo $message; ?>
</div>
<?php } ?>

<form method="POST" enctype="multipart/form-data">

    <!-- COURSE -->
    <select name="course" required>
        <option value="">-- Select Course --</option>
        <option value="Group4">Group 4</option>
    </select>

    <!-- TITLE -->
    <input type="text" name="title" placeholder="Material Title" required>

    <!-- PDF -->
    <input type="file" name="pdf_file" accept="application/pdf" required>

    <button type="submit">Upload</button>

</form>

</div>
</main>
<?php include "footer.php"; ?>


</body>
</html>