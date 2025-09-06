<?php
include '../db.php';
include '../helpers.php';
include '../middleware.php';

requireLogin();

if (!isset($_GET['id'])) die("Thread not specified");

$thread_id = intval($_GET['id']);
$errors = [];
$success = '';

// Fetch thread info
$stmt = $conn->prepare("
    SELECT t.title, u.name AS author, t.created_at
    FROM forum_threads t
    JOIN users u ON t.user_id = u.id
    WHERE t.id=?
");
$stmt->bind_param("i", $thread_id);
$stmt->execute();
$stmt->bind_result($title, $author, $created_at);
$stmt->fetch();
$stmt->close();

// Post a reply
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $message = sanitize($_POST['message']);
    $user_id = $_SESSION['user_id'];

    $stmt = $conn->prepare("INSERT INTO forum_posts (thread_id, user_id, message, created_at) VALUES (?, ?, ?, NOW())");
    $stmt->bind_param("iis", $thread_id, $user_id, $message);
    if ($stmt->execute()) {
        $success = "Reply posted successfully!";
    } else {
        $errors[] = "Error posting reply: " . $stmt->error;
    }
}

// Fetch all posts in this thread
$posts_result = $conn->prepare("
    SELECT u.name AS author, p.message, p.created_at
    FROM forum_posts p
    JOIN users u ON p.user_id = u.id
    WHERE p.thread_id=?
    ORDER BY p.created_at ASC
");
$posts_result->bind_param("i", $thread_id);
$posts_result->execute();
$posts = $posts_result->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?= htmlspecialchars($title); ?> - Forum</title>
</head>
<body style="margin: 0; padding: 40px; font-family: Arial, sans-serif; background-color: rgb(236, 202, 202); color: #333;">

<div style="
    max-width: 900px;
    margin: auto;
    background: #fff;
    padding: 30px;
    border-radius: 16px;
    box-shadow: 0 8px 20px rgba(0,0,0,0.1);
">

    <h2 style="margin-bottom: 5px;"><?= htmlspecialchars($title); ?></h2>
    <p style="margin: 0 0 20px; color: #555;">Started by: <?= htmlspecialchars($author); ?> | <?= htmlspecialchars($created_at); ?></p>

    <?php
    if (!empty($errors)) {
        foreach ($errors as $err) {
            echo "<p style='color:red; background:#ffe5e5; padding:10px; border-radius:8px;'>$err</p>";
        }
    }
    if ($success) {
        echo "<p style='color:green; background:#e0ffe0; padding:10px; border-radius:8px;'>$success</p>";
    }
    ?>

    <h3 style="margin-top: 30px;">Replies</h3>
    <?php while($post = $posts->fetch_assoc()): ?>
        <div style="
            padding: 15px;
            background-color: #fefefe;
            border: 1px solid #eee;
            border-radius: 10px;
            margin-bottom: 15px;
        ">
            <strong style="color:#222;"><?= htmlspecialchars($post['author']); ?>:</strong>
            <p style="margin: 5px 0;"><?= nl2br(htmlspecialchars($post['message'])); ?></p>
            <small style="color: #777;">(<?= htmlspecialchars($post['created_at']); ?>)</small>
        </div>
    <?php endwhile; ?>

    <h3 style="margin-top: 40px;">Post a Reply</h3>
    <form method="POST" style="margin-top: 15px;">
        <textarea name="message" placeholder="Your reply..." required style="
            width: 100%;
            padding: 12px;
            border-radius: 10px;
            border: 1px solid #ccc;
            resize: vertical;
            font-size: 14px;
            margin-bottom: 12px;
        "></textarea>
        <button type="submit" style="
            background-color: rgb(236, 202, 202);
            color: #5c1c1c;
            border: none;
            padding: 10px 20px;
            font-size: 15px;
            font-weight: bold;
            border-radius: 10px;
            cursor: pointer;
            transition: background 0.3s ease;
        "
        onmouseover="this.style.backgroundColor='rgb(221, 180, 180)'"
        onmouseout="this.style.backgroundColor='rgb(236, 202, 202)'">
            Post Reply
        </button>
    </form>

</div>
</body>
</html>
