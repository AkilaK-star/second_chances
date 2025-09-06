<?php
include '../db.php';
include '../helpers.php';
include '../middleware.php';

requireLogin();
requireRole('admin');

// Fetch all threads
$result = $conn->query("
    SELECT t.id, t.title, u.name AS author, t.created_at
    FROM forum_threads t
    JOIN users u ON t.user_id = u.id
");

if (isset($_GET['delete'])) {
    $thread_id = intval($_GET['delete']);
    $conn->query("DELETE FROM forum_threads WHERE id=$thread_id");
    header("Location: forum_moderation.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Moderate Forum - Second Chances</title>
</head>
<body style="font-family: Arial, sans-serif; background: rgb(236, 202, 202); margin: 20px; color: #4b1a1a;">

<?php include '../admin/adminnavbar.php'; ?>

<h2 style="text-align: center; margin-bottom: 25px; color: #6b2a2a;">Forum Moderation</h2>

<table border="1" cellpadding="10" cellspacing="0" style="width: 90%; max-width: 900px; margin: 0 auto; border-collapse: collapse; background: rgba(255,255,255,0.85); border-radius: 8px; box-shadow: 0 4px 12px rgba(0,0,0,0.1);">
    <thead>
        <tr style="background: rgb(236, 202, 202); color: #4b1a1a;">
            <th style="padding: 12px; border: 1px solid #d4a1a1;">Title</th>
            <th style="padding: 12px; border: 1px solid #d4a1a1;">Author</th>
            <th style="padding: 12px; border: 1px solid #d4a1a1;">Created At</th>
            <th style="padding: 12px; border: 1px solid #d4a1a1;">Actions</th>
        </tr>
    </thead>
    <tbody>
    <?php while($thread = $result->fetch_assoc()): ?>
        <tr style="border-bottom: 1px solid #d4a1a1;">
            <td style="padding: 12px; border: 1px solid #d4a1a1;"><?php echo htmlspecialchars($thread['title']); ?></td>
            <td style="padding: 12px; border: 1px solid #d4a1a1;"><?php echo htmlspecialchars($thread['author']); ?></td>
            <td style="padding: 12px; border: 1px solid #d4a1a1;"><?php echo htmlspecialchars($thread['created_at']); ?></td>
            <td style="padding: 12px; border: 1px solid #d4a1a1; text-align: center;">
                <a href="?delete=<?php echo $thread['id']; ?>" 
                   onclick="return confirm('Delete this thread?')" 
                   style="
                    color: #7f1d1d; 
                    text-decoration: none; 
                    font-weight: 600; 
                    background: #f7cfcf; 
                    padding: 6px 12px; 
                    border-radius: 5px;
                    transition: background-color 0.3s ease;
                   "
                   onmouseover="this.style.background='#e5a1a1'; this.style.color='#4b1a1a';"
                   onmouseout="this.style.background='#f7cfcf'; this.style.color='#7f1d1d';"
                >
                   Delete
                </a>
            </td>
        </tr>
    <?php endwhile; ?>
    </tbody>
</table>

</body>
</html>
