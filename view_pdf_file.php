<?php
session_start();

/* =========================
   ALLOW ONLY LOGGED USERS
   ========================= */
if (!isset($_SESSION['student_id']) && !isset($_SESSION['admin_logged_in'])) {
    http_response_code(403);
    exit("Unauthorized access");
}

/* =========================
   GET FILE
   ========================= */
if (!isset($_GET['file'])) {
    http_response_code(404);
    exit("File missing");
}

$file = basename($_GET['file']); // prevents ../ attack
$path = __DIR__ . "/assets/pdf/" . $file;

/* =========================
   CHECK EXISTS
   ========================= */
if (!file_exists($path)) {
    http_response_code(404);
    exit("File not found");
}

/* =========================
   PDF STREAM (for PDF.js)
   ========================= */
header("Content-Type: application/pdf");
header("Content-Length: " . filesize($path));
header("Content-Disposition: inline; filename=\"$file\"");
header("Accept-Ranges: bytes");
header("Cache-Control: private, max-age=0, must-revalidate");

readfile($path);
exit;