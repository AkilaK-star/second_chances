<?php
include '../db.php';
include '../helpers.php';
include '../middleware.php';

requireLogin();
requireRole('user');

if (!isset($_GET['course_id'])) die("Course not specified");

$course_id = intval($_GET['course_id']);
$user_id = $_SESSION['user_id'];

// Check if already enrolled
$check = $conn->prepare("SELECT * FROM enrollments WHERE user_id=? AND course_id=?");
$check->bind_param("ii", $user_id, $course_id);
$check->execute();
$check->store_result();

if ($check->num_rows > 0) {
    header("Location: catalog.php");
    exit();
}

// Enroll the user
$stmt = $conn->prepare("INSERT INTO enrollments (user_id, course_id, progress) VALUES (?, ?, 0)");
$stmt->bind_param("ii", $user_id, $course_id);
$stmt->execute();

header("Location: catalog.php");
exit();
