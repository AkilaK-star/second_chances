<?php
include '../db.php';
include '../helpers.php';
include '../middleware.php';

requireLogin();
requireRole('user');

$errors = [];
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = sanitize($_POST['title']);
    $content = sanitize($_POST['content']);
    $user_id = $_SESSION['user_id'];

    $stmt = $conn->prepare("INSERT INTO stories (user_id, title, content, created_at) VALUES (?, ?, ?, NOW())");
    $stmt->bind_param("iss", $user_id, $title, $content);

    if ($stmt->execute()) {
        $success = "Story submitted successfully!";
    } else {
        $errors[] = "Error submitting story: " . $stmt->error;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Submit Story - Second Chances</title>
</head>
<body style="background-color: rgb(236, 202, 202); font-family: Arial, sans-serif; padding: 30px; color: #3b2f2f;">

<?php include '../partials/navbar.php'; ?>

<h2 style="text-align: center; margin-bottom: 20px;">Submit Your Story</h2>

<?php
if (!empty($errors)) {
    foreach ($errors as $err) {
        echo "<p style='color: red; text-align: center;'>$err</p>";
    }
}
if ($success) {
    echo "<p style='color: green; text-align: center;'>$success</p>";
}
?>

<form method="POST" style="max-width: 600px; margin: 0 auto; background: #fff; padding: 25px; border-radius: 10px; box-shadow: 0 4px 12px rgba(0,0,0,0.1);">
    <label for="title" style="font-weight: bold;">Story Title</label><br>
    <input type="text" name="title" id="title" required
           style="width: 100%; padding: 10px; margin-top: 5px; margin-bottom: 20px; border: 1px solid #ccc; border-radius: 6px;"><br>

    <label for="content" style="font-weight: bold;">Your Story</label><br>
    <textarea name="content" id="content" rows="8" required
              style="width: 100%; padding: 10px; margin-top: 5px; margin-bottom: 20px; border: 1px solid #ccc; border-radius: 6px; resize: vertical;"></textarea><br>

    <button type="submit"
            style="background-color: rgb(236, 202, 202); color: #3b2f2f; font-weight: bold; padding: 10px 20px; border: none; border-radius: 6px; cursor: pointer; transition: background-color 0.3s;">
        Submit Story
    </button>
</form>

</body>
</html>
