<?php
include '../db.php';
include '../helpers.php';
include '../middleware.php';

requireLogin();
requireRole('admin');

// Fetch all users
$result = $conn->query("SELECT id, name, email, role FROM users");

if (isset($_GET['delete'])) {
    $delete_id = intval($_GET['delete']);
    $conn->query("DELETE FROM users WHERE id=$delete_id");
    header("Location: users.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Users - Second Chances</title>
</head>
<body style="font-family: Arial, sans-serif; background: rgb(236, 202, 202); margin: 0; padding: 20px; color: #4b1a1a;">

<?php include '../admin/adminnavbar.php'; ?>

<h2 style="text-align: center; margin-bottom: 25px; color: #6b2a2a;">All Users</h2>

<table border="1" cellpadding="10" cellspacing="0" style="width: 100%; max-width: 900px; margin: 0 auto; border-collapse: collapse; background: rgba(255, 255, 255, 0.85); border-radius: 8px; box-shadow: 0 4px 12px rgba(0,0,0,0.1);">
    <thead>
        <tr style="background: rgb(236, 202, 202); color: #4b1a1a;">
            <th style="padding: 12px; border: 1px solid #d4a1a1;">Name</th>
            <th style="padding: 12px; border: 1px solid #d4a1a1;">Email</th>
            <th style="padding: 12px; border: 1px solid #d4a1a1;">Role</th>
            <th style="padding: 12px; border: 1px solid #d4a1a1;">Actions</th>
        </tr>
    </thead>
    <tbody>
    <?php while($user = $result->fetch_assoc()): ?>
        <tr style="border-bottom: 1px solid #d4a1a1;">
            <td style="padding: 12px; border: 1px solid #d4a1a1;"><?php echo htmlspecialchars($user['name']); ?></td>
            <td style="padding: 12px; border: 1px solid #d4a1a1;"><?php echo htmlspecialchars($user['email']); ?></td>
            <td style="padding: 12px; border: 1px solid #d4a1a1;"><?php echo htmlspecialchars($user['role']); ?></td>
            <td style="padding: 12px; border: 1px solid #d4a1a1; text-align: center;">
                <a href="?delete=<?php echo $user['id']; ?>" 
                   onclick="return confirm('Are you sure?')" 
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
