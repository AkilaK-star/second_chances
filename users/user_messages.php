<?php
include '../db.php';
include '../helpers.php';
include '../middleware.php';

requireLogin(); // Only logged-in users can access
requireRole('user'); // Only ex-prisoners

$user_id = $_SESSION['user_id'];

// Get NGO linked to this user
$ngo_result = $conn->query("
    SELECT u.id, u.name 
    FROM users u
    JOIN ngo_links nl ON nl.ngo_id = u.id
    WHERE nl.user_id = $user_id
    LIMIT 1
");

$ngo = $ngo_result->fetch_assoc();
if (!$ngo) {
    die("No NGO linked yet.");
}

// Handle message send
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $body = trim($_POST['body'] ?? '');
    if ($body !== '') {
        $stmt = $conn->prepare("INSERT INTO messages (ngo_id, user_id, sender, body) VALUES (?,?, 'user', ?)");
        $stmt->bind_param("iis", $ngo['id'], $user_id, $body);
        $stmt->execute();
        header("Location: user_messages.php");
        exit;
    }
}

// Fetch conversation
$stmt = $conn->prepare("SELECT sender, body, created_at FROM messages WHERE ngo_id=? AND user_id=? ORDER BY created_at ASC");
$stmt->bind_param("ii", $ngo['id'], $user_id);
$stmt->execute();
$conversation = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Chat with NGO - Second Chances</title>
</head>
<body style="font-family: Arial, sans-serif; background: rgb(236, 202, 202); margin: 0; padding: 0;">

<div style="
    max-width: 800px; 
    margin: 50px auto; 
    background: #fff; 
    padding: 20px; 
    border-radius: 10px; 
    box-shadow: 0 6px 18px rgba(0,0,0,0.1);
    display: flex;
    flex-direction: column;
    height: 90vh;
">

    <h2 style="text-align: center; margin-bottom: 20px; color: rgb(59, 47, 47);">
        Chat with NGO: <?= htmlspecialchars($ngo['name']) ?>
    </h2>

    <div style="
        flex-grow: 1; 
        overflow-y: auto; 
        margin-bottom: 20px; 
        display: flex; 
        flex-direction: column;
        gap: 8px;
        padding-right: 10px;
    ">
        <?php while($m = $conversation->fetch_assoc()): ?>
            <?php $isUser = $m['sender'] === 'user'; ?>
            <div style="
                display: flex; 
                justify-content: <?= $isUser ? 'flex-end' : 'flex-start' ?>;
            ">
                <div style="
                    background: <?= $isUser ? 'rgb(236, 202, 202)' : '#e9f7ff' ?>;
                    color: rgb(59, 47, 47);
                    padding: 10px 14px; 
                    border-radius: 12px; 
                    max-width: 70%;
                    box-shadow: 0 1px 3px rgba(0,0,0,0.1);
                    white-space: pre-wrap;
                    word-wrap: break-word;
                ">
                    <?= nl2br(htmlspecialchars($m['body'])) ?>
                    <div style="font-size: 12px; color: #555; margin-top: 4px; text-align: right;">
                        <?= htmlspecialchars($m['sender']) ?> • <?= $m['created_at'] ?>
                    </div>
                </div>
            </div>
        <?php endwhile; ?>
    </div>

    <form method="post" style="display: flex; flex-direction: column;">
        <textarea name="body" rows="3" placeholder="Type your message..." required style="
            width: 100%; 
            padding: 10px; 
            border-radius: 8px; 
            border: 1px solid #ccc; 
            resize: none;
            font-size: 14px;
            font-family: Arial, sans-serif;
            margin-bottom: 10px;
        "></textarea>
        <button type="submit" style="
            padding: 10px 20px; 
            border: none; 
            background: rgb(236, 202, 202); 
            color: rgb(59, 47, 47); 
            border-radius: 8px; 
            cursor: pointer; 
            font-weight: 600;
            transition: background-color 0.3s ease;
        " onmouseover="this.style.backgroundColor='#dca8a8';" onmouseout="this.style.backgroundColor='rgb(236, 202, 202)';">
            Send
        </button>
    </form>
</div>

</body>
</html>
