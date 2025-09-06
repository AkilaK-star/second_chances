<?php
include '../db.php';
include '../helpers.php';
include '../middleware.php';

requireLogin(); requireRole('ngo');

$ngo_id = $_SESSION['user_id'];
$errors=[]; $success='';

if ($_SERVER['REQUEST_METHOD']==='POST') {
  $title = sanitize($_POST['title'] ?? '');
  $category = sanitize($_POST['category'] ?? 'other');
  $description = sanitize($_POST['description'] ?? '');
  $start_date = $_POST['start_date'] ?: null;
  $end_date = $_POST['end_date'] ?: null;

  if (!$title) $errors[] = "Title is required.";

  if (!$errors) {
    $stmt = $conn->prepare("INSERT INTO programs (ngo_id, title, category, description, start_date, end_date) VALUES (?,?,?,?,?,?)");
    $stmt->bind_param("isssss", $ngo_id, $title, $category, $description, $start_date, $end_date);
    if ($stmt->execute()) $success="Program created.";
    else $errors[] = "DB error: ".$stmt->error;
  }
}

$prog = $conn->prepare("SELECT id, title, category, start_date, end_date FROM programs WHERE ngo_id=? ORDER BY created_at DESC");
$prog->bind_param("i", $ngo_id);
$prog->execute();
$list = $prog->get_result();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Programs - Second Chances</title>
  <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<?php include '../ngo/navbar_ngo.php'; ?>

<div class="container">
  <h2>My Programs</h2>

  <?php if ($success): ?><div class="alert alert-success"><?= $success ?></div><?php endif; ?>
  <?php foreach($errors as $e): ?><div class="alert alert-error"><?= htmlspecialchars($e) ?></div><?php endforeach; ?>

  <form class="general-form" method="post">
    <input name="title" placeholder="Program title" required>
    <select name="category">
      <option value="counseling">Counseling</option>
      <option value="training">Training</option>
      <option value="employment">Employment</option>
      <option value="education">Education</option>
      <option value="housing">Housing</option>
      <option value="other" selected>Other</option>
    </select>
    <textarea name="description" rows="3" placeholder="Short description"></textarea>
    <label>Start date</label>
    <input type="date" name="start_date">
    <label>End date</label>
    <input type="date" name="end_date">
    <button type="submit">Create Program</button>
  </form>

  <div class="table-container">
    <table>
      <thead><tr><th>Title</th><th>Category</th><th>Dates</th></tr></thead>
      <tbody>
      <?php while($p=$list->fetch_assoc()): ?>
        <tr>
          <td><?= htmlspecialchars($p['title']) ?></td>
          <td><?= htmlspecialchars(ucfirst($p['category'])) ?></td>
          <td>
            <?= htmlspecialchars($p['start_date'] ?? '-') ?> → <?= htmlspecialchars($p['end_date'] ?? '-') ?>
          </td>
        </tr>
      <?php endwhile; ?>
      </tbody>
    </table>
  </div>
</div>
</body>
</html>
