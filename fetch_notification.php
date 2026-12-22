<?php
session_start();
require 'db.php'; // optional if you want DB tracking

header('Content-Type: application/json');

// TNPSC notifications URL
$notification_url = 'https://apply.tnpscexams.in/notification?app_id=UElZMDAwMDAwMQ==';

// Fetch notifications
$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $notification_url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
$response = curl_exec($ch);
curl_close($ch);

// Extract latest notification (adjust regex if TNPSC HTML changes)
preg_match('/<li.*?>(.*?)<\/li>/', $response, $matches);
$latest_notification = strip_tags($matches[1] ?? '');

if(!$latest_notification){
    echo json_encode(['new_notification' => false]);
    exit;
}

// Compare with last seen (session or DB)
$last_seen = $_SESSION['last_notification'] ?? '';

if($latest_notification !== $last_seen){
    $_SESSION['last_notification'] = $latest_notification;
    echo json_encode([
        'new_notification' => true,
        'message' => $latest_notification
    ]);
} else {
    echo json_encode(['new_notification' => false]);
}
?>