<?php
include '../db.php';
include '../helpers.php';
include '../middleware.php';

requireLogin();
requireRole('ngo'); // Only NGOs

$ngo_id = $_SESSION['user_id'];
$user_id = (int)($_GET['user_id'] ?? 0);

// Ensure this NGO is linked to the user
$chk = $conn->prepare("SELECT 1 FROM ngo_links WHERE ngo_id=? AND user_id=?");
$chk->bind_param("ii", $ngo_id, $user_id);
$chk->execute();
$chk->store_result();
if ($chk->num_rows === 0) redirect('users.php');

// Handle sending message
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $body = trim($_POST['body'] ?? '');
    if ($body !== '') {
        $stmt = $conn->prepare("INSERT INTO messages (ngo_id, user_id, sender, body) VALUES (?, ?, 'ngo', ?)");
        $stmt->bind_param("iis", $ngo_id, $user_id, $body);
        $stmt->execute();
        header("Location: messages.php?user_id=" . $user_id);
        exit;
    }
}

// Fetch conversation thread
$msg = $conn->prepare("
    SELECT sender, body, created_at
    FROM messages
    WHERE ngo_id=? AND user_id=?
    ORDER BY created_at ASC
");
$msg->bind_param("ii", $ngo_id, $user_id);
$msg->execute();
$thread = $msg->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Messages - Second Chances</title>
</head>
<body style="margin:0; padding:30px; background-color: rgb(236, 202, 202); font-family: 'Segoe UI', sans-serif; color: #3b3b3b;">

<?php include '../ngo/navbar_ngo.php'; ?>

<div style="
    max-width: 900px;
    margin: 30px auto;
    background: #fff;
    border-radius: 16px;
    box-shadow: 0 10px 20px rgba(0,0,0,0.08);
    padding: 30px;
">
    <h2 style="text-align:center; margin-bottom: 25px;">Conversation with User #<?= $user_id ?></h2>

    <?php while($m = $thread->fetch_assoc()): ?>
        <?php $isNgo = $m['sender'] === 'ngo'; ?>
        <div style="
            display: flex;
            justify-content: <?= $isNgo ? 'flex-end' : 'flex-start' ?>;
            margin-bottom: 10px;
        ">
            <div style="
                padding: 12px 18px;
                border-radius: 16px;
                background-color: <?= $isNgo ? 'rgb(244, 242, 255)' : 'rgb(255, 251, 240)' ?>;
                max-width: 70%;
                box-shadow: 0 3px 6px rgba(0,0,0,0.05);
            ">
                <div style="white-space: pre-wrap;"><?= htmlspecialchars($m['body']) ?></div>
                <div style="
                    font-size: 12px;
                    color: #666;
                    margin-top: 6px;
                    text-align: right;
                ">
                    <?= htmlspecialchars($m['sender']) ?> • <?= htmlspecialchars($m['created_at']) ?>
                </div>
            </div>
        </div>
    <?php endwhile; ?>

    <form method="post" style="
        margin-top: 30px;
        display: flex;
        flex-direction: column;
        gap: 12px;
    ">
        <textarea name="body" rows="3" placeholder="Type your message..." required style="
            width: 100%;
            padding: 12px;
            border-radius: 12px;
            border: 1px solid #ccc;
            resize: none;
            font-size: 15px;
            background: #fff;
            color: #333;
        "></textarea>

        <button type="submit" style="
            background-color: rgb(236, 202, 202);
            color: rgb(95, 27, 27);
            font-weight: bold;
            font-size: 16px;
            border: none;
            border-radius: 10px;
            padding: 12px 20px;
            cursor: pointer;
            transition: background 0.3s ease;
        "
        onmouseover="this.style.backgroundColor='rgb(221, 182, 182)'"
        onmouseout="this.style.backgroundColor='rgb(236, 202, 202)'">
            Send
        </button>
    </form>
</div>
</body>
</html>
