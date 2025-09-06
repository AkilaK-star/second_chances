<?php
include '../db.php';
include '../helpers.php';
include '../middleware.php';

requireLogin();
requireRole('ngo');

$ngo_id = $_SESSION['user_id'];

// Fetch linked users
$stmt = $conn->prepare("
  SELECT u.id, u.name, u.email
  FROM ngo_links nl
  JOIN users u ON u.id = nl.user_id
  WHERE nl.ngo_id = ?
  ORDER BY u.name
");
$stmt->bind_param("i", $ngo_id);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>My Linked Users - Second Chances</title>
</head>
<body style="
  margin: 0;
  font-family: 'Poppins', sans-serif;
  background-color: rgb(236, 202, 202);
  padding: 20px;
">

<?php include '../ngo/navbar_ngo.php'; ?>

<div style="
  max-width: 1000px;
  margin: 40px auto;
  background: white;
  padding: 30px;
  border-radius: 16px;
  box-shadow: 0 12px 24px rgba(0,0,0,0.1);
  color: rgb(95, 27, 27);
">

  <h2 style="
    font-size: 28px;
    text-align: center;
    margin-bottom: 30px;
    color: rgb(95, 27, 27);
  ">My Linked Users</h2>

  <div style="overflow-x:auto;">
    <table style="
      width: 100%;
      border-collapse: collapse;
      background: rgb(255, 255, 255);
    ">
      <thead>
        <tr style="background-color: rgb(236, 202, 202); color: rgb(95, 27, 27);">
          <th style="padding: 14px; text-align: left; border-bottom: 2px solid #ccc;">User</th>
          <th style="padding: 14px; text-align: left; border-bottom: 2px solid #ccc;">Email</th>
          <th style="padding: 14px; text-align: left; border-bottom: 2px solid #ccc;">Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php while($row = $result->fetch_assoc()): ?>
          <tr style="border-bottom: 1px solid #eee;">
            <td style="padding: 12px;"><?php echo htmlspecialchars($row['name']); ?></td>
            <td style="padding: 12px;"><?php echo htmlspecialchars($row['email']); ?></td>
            <td style="padding: 12px;">
              <a href="user_profile.php?user_id=<?= $row['id'] ?>" style="
                background: rgb(236, 202, 202);
                color: rgb(95, 27, 27);
                padding: 8px 14px;
                margin-right: 5px;
                border-radius: 8px;
                text-decoration: none;
                font-size: 14px;
                font-weight: 500;
                transition: background 0.3s ease;
              " onmouseover="this.style.background='rgb(219, 182, 182)'" onmouseout="this.style.background='rgb(236, 202, 202)'">Profile</a>

              <a href="assign_program.php?user_id=<?= $row['id'] ?>" style="
                background: rgb(236, 202, 202);
                color: rgb(95, 27, 27);
                padding: 8px 14px;
                margin-right: 5px;
                border-radius: 8px;
                text-decoration: none;
                font-size: 14px;
                font-weight: 500;
                transition: background 0.3s ease;
              " onmouseover="this.style.background='rgb(219, 182, 182)'" onmouseout="this.style.background='rgb(236, 202, 202)'">Assign Program</a>

              <a href="progress.php?user_id=<?= $row['id'] ?>" style="
                background: rgb(236, 202, 202);
                color: rgb(95, 27, 27);
                padding: 8px 14px;
                margin-right: 5px;
                border-radius: 8px;
                text-decoration: none;
                font-size: 14px;
                font-weight: 500;
                transition: background 0.3s ease;
              " onmouseover="this.style.background='rgb(219, 182, 182)'" onmouseout="this.style.background='rgb(236, 202, 202)'">Progress</a>

              <a href="messages.php?user_id=<?= $row['id'] ?>" style="
                background: rgb(236, 202, 202);
                color: rgb(95, 27, 27);
                padding: 8px 14px;
                border-radius: 8px;
                text-decoration: none;
                font-size: 14px;
                font-weight: 500;
                transition: background 0.3s ease;
              " onmouseover="this.style.background='rgb(219, 182, 182)'" onmouseout="this.style.background='rgb(236, 202, 202)'">Message</a>
            </td>
          </tr>
        <?php endwhile; ?>
      </tbody>
    </table>
  </div>
</div>

</body>
</html>
