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

// Get NGO programs
$prog = $conn->prepare("SELECT id, title FROM programs WHERE ngo_id=? ORDER BY title");
$prog->bind_param("i", $ngo_id);
$prog->execute();
$programs = $prog->get_result();

if ($_SERVER['REQUEST_METHOD']==='POST') {
  $program_id = (int)($_POST['program_id'] ?? 0);
  if (!$program_id) $errors[] = "Please choose a program.";

  if (!$errors) {
    // assign (ignore duplicate)
    $stmt = $conn->prepare("INSERT INTO user_programs (user_id, program_id, status) VALUES (?,?, 'assigned')
                            ON DUPLICATE KEY UPDATE status=VALUES(status), updated_at=CURRENT_TIMESTAMP");
    $stmt->bind_param("ii", $user_id, $program_id);
    if ($stmt->execute()) $success = "Program assigned.";
    else $errors[] = "DB error: ".$stmt->error;
  }
}

// list current assignments
$as = $conn->prepare("
  SELECT up.id, p.title, up.status, up.assigned_at, up.updated_at
  FROM user_programs up
  JOIN programs p ON p.id = up.program_id
  WHERE up.user_id=?
  ORDER BY up.assigned_at DESC
");
$as->bind_param("i", $user_id);
$as->execute();
$assigned = $as->get_result();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Assign Program - Second Chances</title>
  <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<?php include '../ngo/navbar_ngo.php'; ?>

<div class="container">
  <h2>Assign Program to User #<?= $user_id ?></h2>

  <?php if ($success): ?><div class="alert alert-success"><?= $success ?></div><?php endif; ?>
  <?php foreach($errors as $e): ?><div class="alert alert-error"><?= htmlspecialchars($e) ?></div><?php endforeach; ?>

  <form class="general-form" method="post">
    <select name="program_id" required>
      <option value="">Select a program</option>
      <?php while($p = $programs->fetch_assoc()): ?>
        <option value="<?= $p['id'] ?>"><?= htmlspecialchars($p['title']) ?></option>
      <?php endwhile; ?>
    </select>
    <button type="submit">Assign</button>
  </form>

  <h3>Current Assignments</h3>
  <div class="table-container">
    <table>
      <thead><tr><th>Program</th><th>Status</th><th>Since</th><th>Updated</th></tr></thead>
      <tbody>
        <?php while($row = $assigned->fetch_assoc()): ?>
          <tr>
            <td><?= htmlspecialchars($row['title']) ?></td>
            <td><?= htmlspecialchars($row['status']) ?></td>
            <td><?= htmlspecialchars($row['assigned_at']) ?></td>
            <td><?= htmlspecialchars($row['updated_at'] ?? '-') ?></td>
          </tr>
        <?php endwhile; ?>
      </tbody>
    </table>
  </div>

  <p><a class="btn" href="programs.php">Manage Programs</a></p>
</div>
</body>
</html>
