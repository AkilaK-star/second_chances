<?php
include '../db.php';
include '../helpers.php';
include '../middleware.php';

requireLogin();
requireRole('ngo');

$ngo_id = $_SESSION['user_id'];
$user_id = (int)($_GET['user_id'] ?? 0);

// Check link exists
$chk = $conn->prepare("SELECT 1 FROM ngo_links WHERE ngo_id=? AND user_id=?");
$chk->bind_param("ii", $ngo_id, $user_id);
$chk->execute();
$chk->store_result();
if ($chk->num_rows === 0) redirect('users.php');

// Load user
$u = $conn->prepare("SELECT id, name, email FROM users WHERE id=?");
$u->bind_param("i", $user_id);
$u->execute();
$user = $u->get_result()->fetch_assoc();

// Load or create profile row
$p = $conn->prepare("SELECT phone, address, date_of_birth, background, needs, resume_path FROM user_profiles WHERE user_id=?");
$p->bind_param("i", $user_id);
$p->execute();
$profile = $p->get_result()->fetch_assoc();

$errors = []; $success = '';
if ($_SERVER['REQUEST_METHOD']==='POST') {
  $phone = sanitize($_POST['phone'] ?? '');
  $address = sanitize($_POST['address'] ?? '');
  $dob = ($_POST['date_of_birth'] ?? '') ?: null;
  $background = sanitize($_POST['background'] ?? '');
  $needs = sanitize($_POST['needs'] ?? '');

  if ($profile) {
    $stmt = $conn->prepare("UPDATE user_profiles SET phone=?, address=?, date_of_birth=?, background=?, needs=? WHERE user_id=?");
    $stmt->bind_param("sssssi", $phone, $address, $dob, $background, $needs, $user_id);
  } else {
    $stmt = $conn->prepare("INSERT INTO user_profiles (user_id, phone, address, date_of_birth, background, needs) VALUES (?,?,?,?,?,?)");
    $stmt->bind_param("isssss", $user_id, $phone, $address, $dob, $background, $needs);
  }
  if ($stmt->execute()) { $success = "Profile saved."; }
  else { $errors[] = "DB error: ".$stmt->error; }
  // reload
  header("Location: user_profile.php?user_id=".$user_id);
  exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>User Profile - Second Chances</title>
</head>
<body style="margin: 0; font-family: 'Poppins', sans-serif; background-color: rgb(236, 202, 202); padding: 30px; color: rgb(95, 27, 27);">

<?php include '../ngo/navbar_ngo.php'; ?>

<div style="max-width: 800px; margin: 0 auto; background: #fff; padding: 30px; border-radius: 16px; box-shadow: 0 12px 24px rgba(0,0,0,0.1);">

  <h2 style="text-align: center; font-size: 28px; margin-bottom: 25px;">Profile: <?= htmlspecialchars($user['name']) ?></h2>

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

  <div style="background-color: rgb(236, 202, 202); padding: 20px; border-radius: 12px; margin-bottom: 25px;">
    <h3 style="margin-bottom: 10px;">Account</h3>
    <p><strong>Email:</strong> <?= htmlspecialchars($user['email']) ?></p>
  </div>

  <form method="post" style="display: flex; flex-direction: column; gap: 16px;">
    <h3 style="margin-bottom: 10px;">Background & Needs</h3>

    <input type="text" name="phone" placeholder="Phone" value="<?= htmlspecialchars($profile['phone'] ?? '') ?>" style="
      padding: 12px;
      border-radius: 8px;
      border: 1px solid #ccc;
      background: rgb(255, 255, 255);
      font-size: 14px;
      color: rgb(95, 27, 27);
    ">

    <input type="text" name="address" placeholder="Address" value="<?= htmlspecialchars($profile['address'] ?? '') ?>" style="
      padding: 12px;
      border-radius: 8px;
      border: 1px solid #ccc;
      background: rgb(255, 255, 255);
      font-size: 14px;
      color: rgb(95, 27, 27);
    ">

    <input type="date" name="date_of_birth" value="<?= htmlspecialchars($profile['date_of_birth'] ?? '') ?>" style="
      padding: 12px;
      border-radius: 8px;
      border: 1px solid #ccc;
      background: rgb(255, 255, 255);
      font-size: 14px;
      color: rgb(95, 27, 27);
    ">

    <textarea name="background" rows="4" placeholder="Background" style="
      padding: 12px;
      border-radius: 8px;
      border: 1px solid #ccc;
      background: rgb(255, 255, 255);
      font-size: 14px;
      color: rgb(95, 27, 27);
      resize: vertical;
    "><?= htmlspecialchars($profile['background'] ?? '') ?></textarea>

    <textarea name="needs" rows="4" placeholder="Needs" style="
      padding: 12px;
      border-radius: 8px;
      border: 1px solid #ccc;
      background: rgb(255, 255, 255);
      font-size: 14px;
      color: rgb(95, 27, 27);
      resize: vertical;
    "><?= htmlspecialchars($profile['needs'] ?? '') ?></textarea>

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
    " onmouseover="this.style.background='rgb(221, 182, 182)'" onmouseout="this.style.background='rgb(236, 202, 202)'">
      Save Profile
    </button>
  </form>
</div>

</body>
</html>
