<?php
include '../db.php';
include '../helpers.php';
include '../middleware.php';

requireLogin();

$errors = [];
$success = '';

// Create a new thread
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = sanitize($_POST['title']);
    $user_id = $_SESSION['user_id'];

    $stmt = $conn->prepare("INSERT INTO forum_threads (title, user_id, created_at) VALUES (?, ?, NOW())");
    $stmt->bind_param("si", $title, $user_id);

    if ($stmt->execute()) {
        $success = "Thread created successfully!";
    } else {
        $errors[] = "Error creating thread: " . $stmt->error;
    }
}

// Fetch all threads
$result = $conn->query("
    SELECT t.id, t.title, u.name AS author, t.created_at
    FROM forum_threads t
    JOIN users u ON t.user_id = u.id
    ORDER BY t.created_at DESC
");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Forum Threads - Second Chances</title>
</head>
<body style="font-family: Arial, sans-serif; background: rgb(236, 202, 202); margin: 0; padding: 30px;">

    <h2 style="text-align: center; font-size: 28px; margin-bottom: 30px; color: #3c1e1e;">Forum Threads</h2>

    <?php
    foreach ($errors as $err) {
        echo "<p style='text-align:center; background:#fee2e2; color:#b91c1c; border:1px solid #fca5a5; padding:12px; border-radius:8px; margin-bottom: 20px;'>$err</p>";
    }
    if ($success) {
        echo "<p style='text-align:center; background:#d1fae5; color:#065f46; border:1px solid #6ee7b7; padding:12px; border-radius:8px; margin-bottom: 20px;'>$success</p>";
    }
    ?>

    <form method="POST" style="display: flex; justify-content: center; gap: 10px; margin-bottom: 30px;">
        <input type="text" name="title" placeholder="New Thread Title" required style="
            flex: 1;
            padding: 12px 16px;
            font-size: 16px;
            border: 1px solid #ccc;
            border-radius: 10px;
            outline: none;
        ">
        <button type="submit" style="
            padding: 12px 20px;
            background-color: #5c2b2b;
            color: white;
            font-size: 16px;
            font-weight: bold;
            border: none;
            border-radius: 10px;
            cursor: pointer;
        "
        onmouseover="this.style.backgroundColor='#472020'"
        onmouseout="this.style.backgroundColor='#5c2b2b'">
            Create Thread
        </button>
    </form>

    <table style="
        width: 100%;
        border-collapse: collapse;
        background: #fff;
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    ">
        <tr style="background-color: rgb(236, 202, 202); color: #5c1c1c; text-transform: uppercase; font-size: 14px;">
            <th style="padding: 14px; text-align: left;">Title</th>
            <th style="padding: 14px; text-align: left;">Author</th>
            <th style="padding: 14px; text-align: left;">Created At</th>
            <th style="padding: 14px; text-align: left;">View</th>
        </tr>
        <?php while($thread = $result->fetch_assoc()): ?>
        <tr style="border-bottom: 1px solid #eee;">
            <td style="padding: 14px;"><?php echo htmlspecialchars($thread['title']); ?></td>
            <td style="padding: 14px;"><?php echo htmlspecialchars($thread['author']); ?></td>
            <td style="padding: 14px;"><?php echo $thread['created_at']; ?></td>
            <td style="padding: 14px;">
                <a href="thread.php?id=<?php echo $thread['id']; ?>" style="
                    padding: 8px 14px;
                    background-color: #3b82f6;
                    color: white;
                    text-decoration: none;
                    border-radius: 6px;
                    font-size: 14px;
                    display: inline-block;
                " onmouseover="this.style.backgroundColor='#2563eb'" onmouseout="this.style.backgroundColor='#3b82f6'">
                    View
                </a>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>

</body>
</html>
