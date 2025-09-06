<?php
include '../db.php';
include '../helpers.php';
include '../middleware.php';

requireLogin();
requireRole('user');

$user_id = $_SESSION['user_id'];
$ngo_id = (int)($_POST['ngo_id'] ?? 0);
$body = trim($_POST['body'] ?? '');

if($body && $ngo_id) {
    $stmt = $conn->prepare("INSERT INTO messages (user_id, ngo_id, sender, body) VALUES (?, ?, 'user', ?)");
    $stmt->bind_param("iis", $user_id, $ngo_id, $body);
    $stmt->execute();
}

header("Location: user_messages.php");
exit;
