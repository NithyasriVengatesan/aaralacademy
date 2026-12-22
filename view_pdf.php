<?php
session_start();
require "db.php";

/* -------- SECURITY -------- */
if (!isset($_SESSION['student_id']) && !isset($_SESSION['admin_logged_in'])) {
    die("You must be logged in to view this file.");
}

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die("Invalid file request.");
}

$file_id = intval($_GET['id']);

$stmt = $conn->prepare("SELECT title, file_path FROM pdf_files WHERE id=?");
$stmt->bind_param("i", $file_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) die("File not found.");

$file = $result->fetch_assoc();
$title = $file['title'];
$file_path = $file['file_path'];

/* Protected URL */
$base = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\');
$pdf_url = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS']==='on' ? "https" : "http")
          . "://".$_SERVER['HTTP_HOST'].$base."/view_pdf_file.php?file=".urlencode($file_path);
?>
<!DOCTYPE html>
<html>
<head>
<title><?php echo htmlspecialchars($title); ?></title>

<script src="https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.7.107/pdf.min.js"></script>

<style>
html,body{
    margin:0;
    background:#eef1f7;
    font-family:Segoe UI;
}

/* CENTER AREA */
.viewer-wrapper{
    margin-left:250px;
    padding-top:50px;
    min-height:calc(100vh - 160px);
    display:flex;
    flex-direction:column;
    align-items:center;
}
/* PDF CARD */
.pdf-card{
    background:white;
    padding:18px;
    border-radius:14px;
    box-shadow:0 10px 35px rgba(0,0,0,.18);
    text-align:center;

    width:900px;
    max-width:95%;
}

/* SCROLLABLE PAGE AREA */
.page-container{
    height:650px;          /* 👈 controls viewer height */
    overflow-y:auto;
    overflow-x:hidden;
    border-radius:10px;
    background:#ddd;
    display:flex;
    justify-content:center;
    align-items:flex-start;
    padding:10px;
}

/* CANVAS SIZE */
canvas{
    width:100%;
    height:auto;
    background:white;
    border-radius:8px;
}

/* CONTROLS */
.controls{
    margin:18px 0;
    display:flex;
    gap:25px;
    align-items:center;
    justify-content:center;
}

.controls button{
    background:#2b7cff;
    color:white;
    border:none;
    padding:10px 22px;
    border-radius:8px;
    cursor:pointer;
    font-weight:600;
}

.controls button:disabled{
    background:#aaa;
    cursor:not-allowed;
}

#page-info{
    font-weight:700;
    font-size:18px;
}
</style>
</head>

<body>

<?php include "header.php"; ?>
<?php include "sidebar1.php"; ?>

<div class="viewer-wrapper">

<h2><?php echo htmlspecialchars($title); ?></h2>

<div class="pdf-card">

<div class="controls">
    <button id="prev">⟨ Prev</button>
    <span id="page-info">Loading...</span>
    <button id="next">Next ⟩</button>
</div>

<canvas id="pdf-render"></canvas>

</div>
</div>
<script>
const url = '<?php echo $pdf_url; ?>';
pdfjsLib.GlobalWorkerOptions.workerSrc =
'https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.7.107/pdf.worker.min.js';

let pdfDoc = null;
let pageNum = 1;
let pageIsRendering = false;
let pageNumPending = null;
const scale = 1.5;

const canvas = document.getElementById('pdf-render');
const ctx = canvas.getContext('2d');

/* RENDER PAGE */
const renderPage = num => {
    pageIsRendering = true;

    pdfDoc.getPage(num).then(page => {
        const viewport = page.getViewport({ scale });

        canvas.height = viewport.height;
        canvas.width = viewport.width;

        page.render({ canvasContext: ctx, viewport }).promise.then(() => {
            pageIsRendering = false;

            if (pageNumPending !== null) {
                renderPage(pageNumPending);
                pageNumPending = null;
            }
        });

        document.getElementById('page-info').textContent =
            "Page " + num + " / " + pdfDoc.numPages;

        document.getElementById('prev').disabled = (num <= 1);
        document.getElementById('next').disabled = (num >= pdfDoc.numPages);
    });
};

/* QUEUE */
const queueRenderPage = num => {
    if (pageIsRendering) {
        pageNumPending = num;
    } else {
        renderPage(num);
    }
};

/* BUTTONS */
document.getElementById('prev').addEventListener('click', () => {
    if (pageNum <= 1) return;
    pageNum--;
    queueRenderPage(pageNum);
});

document.getElementById('next').addEventListener('click', () => {
    if (pageNum >= pdfDoc.numPages) return;
    pageNum++;
    queueRenderPage(pageNum);
});

/* LOAD PDF */
pdfjsLib.getDocument(url).promise.then(pdf => {
    pdfDoc = pdf;
    renderPage(pageNum);
});
</script>

</body>
</html>