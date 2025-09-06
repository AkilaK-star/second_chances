<?php
include '../db.php';
include '../helpers.php';
include '../middleware.php';

requireLogin();

// Fetch all stories
$result = $conn->query("
    SELECT s.id, s.title, s.content, u.name AS author, s.created_at
    FROM stories s
    JOIN users u ON s.user_id = u.id
    ORDER BY s.created_at DESC
");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Stories - Second Chances</title>
</head>
<body style="font-family: Arial, sans-serif; background: rgb(236, 202, 202); color: #4b1a1a; margin: 20px;">

<h2 style="text-align: center; margin-bottom: 30px; color: #6b2a2a;">Stories from Ex-Prisoners</h2>

<?php while($story = $result->fetch_assoc()): ?>
    <div style="
        background: #fff;
        border: 2px solid rgb(236, 202, 202);
        border-radius: 12px;
        padding: 20px;
        margin-bottom: 20px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        max-width: 800px;
        margin-left: auto;
        margin-right: auto;
    ">
        <h3 style="color: #a33a3a; margin-top: 0;"><?php echo htmlspecialchars($story['title']); ?></h3>
        <p style="line-height: 1.6;"><?php echo nl2br(htmlspecialchars($story['content'])); ?></p>
        <small style="color: #7b4b4b;">By: <?php echo htmlspecialchars($story['author']); ?> | <?php echo htmlspecialchars($story['created_at']); ?></small>
    </div>
<?php endwhile; ?>

</body>
</html>
