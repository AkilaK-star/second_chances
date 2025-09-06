<?php
include '../db.php';
include '../helpers.php';
include '../middleware.php';

requireLogin(); requireRole('ngo');

$ngo_id = $_SESSION['user_id'];
$user_id = (int)($_GET['user_id'] ?? 0);

// Ensure link exists
$chk = $conn->prepare("SELECT 1 FROM ngo_links WHERE ngo_id=? AND user_id=?");
$chk->bind_param("ii", $ngo_id, $user_id);
$chk->execute(); $chk->store_result();
if ($chk->num_rows === 0) redirect('users.php');

$errors=[]; $success='';

if ($_SERVER['REQUEST_METHOD']==='POST') {
  $note_type = sanitize($_POST['note_type'] ?? 'general');
  $visibility = sanitize($_POST['visibility'] ?? 'ngo');
  $content = trim($_POST['content'] ?? '');

  if (!$content) $errors[] = "Note cannot be empty.";

  if (!$errors) {
    $stmt = $conn->prepare("INSERT INTO progress_notes (ngo_id, user_id, note_type, content, visibility) VALUES (?,?,?,?,?)");
    $stmt->bind_param("iisss", $ngo_id, $user_id, $note_type, $content, $visibility);
    if ($stmt->execute()) $success = "Note added.";
    else $errors[] = "DB error: ".$stmt->error;
  }
}

$notes = $conn->prepare("
  SELECT note_type, content, visibility, created_at
  FROM progress_notes
  WHERE ngo_id=? AND user_id=?
  ORDER BY created_at DESC
");
$notes->bind_param("ii", $ngo_id, $user_id);
$notes->execute();
$list = $notes->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Progress - Second Chances</title>
</head>
<body style="margin:0; font-family:'Poppins', sans-serif; background-color: rgb(236, 202, 202); padding: 30px; color: rgb(95, 27, 27);">

<?php include '../ngo/navbar_ngo.php'; ?>

<div style="max-width: 1000px; margin: auto; background: white; padding: 30px; border-radius: 16px; box-shadow: 0 10px 20px rgba(0,0,0,0.1);">
  <h2 style="text-align:center; font-size: 28px; margin-bottom: 25px;">User Progress (User #<?= $user_id ?>)</h2>

  <?php if ($success): ?>
    <div style="padding: 12px; background: rgba(34,197,94,0.2); color: rgb(34, 97, 34); border-radius: 8px; margin-bottom: 15px; text-align: center;">
      <?= $success ?>
    </div>
  <?php endif; ?>
  <?php foreach($errors as $e): ?>
    <div style="padding: 12px; background: rgba(239,68,68,0.2); color: rgb(120, 30, 30); border-radius: 8px; margin-bottom: 15px; text-align: center;">
      <?= htmlspecialchars($e) ?>
    </div>
  <?php endforeach; ?>

  <form method="post" style="display:flex; flex-direction: column; gap: 15px; margin-bottom: 30px;">
    <select name="note_type" style="
      padding: 12px;
      border-radius: 8px;
      border: 1px solid #ccc;
      background-color: rgb(236, 202, 202);
      color: rgb(95, 27, 27);
      font-size: 14px;
    ">
      <option value="general">General</option>
      <option value="meeting">Meeting</option>
      <option value="milestone">Milestone</option>
      <option value="risk">Risk</option>
    </select>

    <select name="visibility" style="
      padding: 12px;
      border-radius: 8px;
      border: 1px solid #ccc;
      background-color: rgb(236, 202, 202);
      color: rgb(95, 27, 27);
      font-size: 14px;
    ">
      <option value="ngo">Visible to NGO only</option>
      <option value="user_and_ngo">Visible to user & NGO</option>
    </select>

    <textarea name="content" rows="4" placeholder="Write note..." style="
      padding: 12px;
      border-radius: 8px;
      border: 1px solid #ccc;
      background: #fff;
      color: rgb(95, 27, 27);
      font-size: 14px;
      resize: vertical;
    "></textarea>

    <button type="submit" style="
      padding: 14px;
      background: rgb(236, 202, 202);
      color: rgb(95, 27, 27);
      font-weight: bold;
      font-size: 16px;
      border: none;
      border-radius: 10px;
      cursor: pointer;
      transition: background 0.3s ease;
    "
    onmouseover="this.style.background='rgb(221, 182, 182)'"
    onmouseout="this.style.background='rgb(236, 202, 202)'">
      Add Note
    </button>
  </form>

  <div style="overflow-x: auto;">
    <table style="
      width: 100%;
      border-collapse: collapse;
      background-color: rgb(236, 202, 202);
      color: rgb(95, 27, 27);
    ">
      <thead>
        <tr style="background-color: rgba(95, 27, 27, 0.1);">
          <th style="padding: 12px; border-bottom: 2px solid #ccc;">Type</th>
          <th style="padding: 12px; border-bottom: 2px solid #ccc;">Visibility</th>
          <th style="padding: 12px; border-bottom: 2px solid #ccc;">Created</th>
          <th style="padding: 12px; border-bottom: 2px solid #ccc;">Note</th>
        </tr>
      </thead>
      <tbody>
        <?php while($n = $list->fetch_assoc()): ?>
          <tr>
            <td style="padding: 10px; border-bottom: 1px solid #ddd;"><?= htmlspecialchars(ucfirst($n['note_type'])) ?></td>
            <td style="padding: 10px; border-bottom: 1px solid #ddd;"><?= htmlspecialchars($n['visibility']) ?></td>
            <td style="padding: 10px; border-bottom: 1px solid #ddd;"><?= htmlspecialchars($n['created_at']) ?></td>
            <td style="padding: 10px; border-bottom: 1px solid #ddd;"><?= nl2br(htmlspecialchars($n['content'])) ?></td>
          </tr>
        <?php endwhile; ?>
      </tbody>
    </table>
  </div>
</div>
</body>
</html>
