<?php
require "db.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (!empty($_POST['course'])) {

        $_SESSION['selected_course'] = $_POST['course'];

        header("Location: upload_materials.php");
        exit();
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Select Course</title>

    <style>
    /* FULL PAGE LAYOUT */
    html,body{
        height:100%;
        margin:0;
        font-family:Segoe UI, sans-serif;
    }

    body{
        display:flex;
        flex-direction:column;
    }

    /* CENTER AREA */
    .page-content{
        flex:1;
        display:flex;
        justify-content:center;
        align-items:center;
        background:#eef5ff;
        padding:40px 20px;
    }

    /* CARD */
    .card{
        background:#fff;
        padding:40px;
        border-radius:12px;
        box-shadow:0 10px 25px rgba(0,0,0,0.1);
        width:350px;
        text-align:center;
    }

    .card select,
    .card button{
        width:100%;
        padding:10px;
        margin-top:15px;
    }

    .card button{
        background:#4a7cff;
        color:white;
        border:none;
        border-radius:6px;
        cursor:pointer;
    }

    .card button:hover{
        background:#3b6ae0;
    }
    </style>
</head>

<body>

<?php include "header.php"; ?>

<main class="page-content">

    <div class="card">
        <h2>Select Course</h2>

        <form method="POST">
            <select name="course" required>
                <option value="">-- Select Course --</option>
                <option value="group4">Group 4</option>
            </select>

            <button type="submit">Continue</button>
        </form>
    </div>

</main>
<script src="clean-url.js"></script>
<?php include "footer.php"; ?>
</body>
</html>
