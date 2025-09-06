<?php
include '../db.php';
include '../helpers.php';
include '../middleware.php';

requireLogin();
requireRole('user');

$user_id = $_SESSION['user_id'];

// Fetch all programs assigned to this user
$query = "
    SELECT p.id, p.title, p.category, p.description, p.start_date, p.end_date, n.name AS ngo_name, up.status, up.assigned_at
    FROM user_programs up
    JOIN programs p ON p.id = up.program_id
    JOIN users n ON n.id = p.ngo_id
    WHERE up.user_id = ?
    ORDER BY up.assigned_at DESC
";

$stmt = $conn->prepare($query);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Assigned Programs - Second Chances</title>
</head>
<body style="background-color: rgb(236, 202, 202); font-family: Arial, sans-serif; color: #3b2f2f; padding: 20px;">

<?php include '../partials/navbar.php'; ?>

<div style="max-width: 1000px; margin: 0 auto;">
    <h2 style="text-align: center; color: #3b2f2f; margin-bottom: 30px;">Programs Assigned to You</h2>

    <?php if($result->num_rows > 0): ?>
        <div style="overflow-x: auto;">
            <table style="width: 100%; border-collapse: collapse; background-color: #fff; border: 2px solid rgb(236, 202, 202);">
                <thead>
                    <tr style="background-color: rgb(236, 202, 202); color: #3b2f2f;">
                        <th style="padding: 12px; border: 1px solid rgb(236, 202, 202);">Program</th>
                        <th style="padding: 12px; border: 1px solid rgb(236, 202, 202);">Category</th>
                        <th style="padding: 12px; border: 1px solid rgb(236, 202, 202);">NGO</th>
                        <th style="padding: 12px; border: 1px solid rgb(236, 202, 202);">Status</th>
                        <th style="padding: 12px; border: 1px solid rgb(236, 202, 202);">Assigned On</th>
                        <th style="padding: 12px; border: 1px solid rgb(236, 202, 202);">Dates</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($p = $result->fetch_assoc()): ?>
                    <tr style="border-bottom: 1px solid rgb(236, 202, 202);">
                        <td style="padding: 10px; border: 1px solid rgb(236, 202, 202);"><?= htmlspecialchars($p['title']) ?></td>
                        <td style="padding: 10px; border: 1px solid rgb(236, 202, 202);"><?= htmlspecialchars(ucfirst($p['category'])) ?></td>
                        <td style="padding: 10px; border: 1px solid rgb(236, 202, 202);"><?= htmlspecialchars($p['ngo_name']) ?></td>
                        <td style="padding: 10px; border: 1px solid rgb(236, 202, 202);"><?= htmlspecialchars(ucfirst($p['status'])) ?></td>
                        <td style="padding: 10px; border: 1px solid rgb(236, 202, 202);"><?= htmlspecialchars($p['assigned_at']) ?></td>
                        <td style="padding: 10px; border: 1px solid rgb(236, 202, 202);">
                            <?= htmlspecialchars($p['start_date'] ?? '-') ?> → <?= htmlspecialchars($p['end_date'] ?? '-') ?>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    <?php else: ?>
        <p style="text-align: center; font-size: 16px; color: #5a4343;">No programs assigned yet. Please check back later or contact your NGO mentor.</p>
    <?php endif; ?>
</div>

</body>
</html>
