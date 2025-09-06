<?php
include '../db.php';
include '../helpers.php';
include '../middleware.php';

requireLogin();
requireRole('employer'); // Only employers

$employer_id = $_SESSION['user_id'];

// Fetch all job applications for jobs posted by this employer
$stmt = $conn->prepare("
    SELECT ja.id, ja.status, ja.applied_at, u.name AS user_name, u.email AS user_email, j.title AS job_title
    FROM job_applications ja
    JOIN users u ON ja.user_id = u.id
    JOIN jobs j ON ja.job_id = j.id
    WHERE j.employer_id = ?
    ORDER BY ja.applied_at DESC
");
$stmt->bind_param("i", $employer_id);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Job Applications - Second Chances</title>
</head>
<body style="font-family: Arial, sans-serif; background: rgb(236, 202, 202); margin: 0; padding: 30px;">

<?php include '../employers/navbar_employer.php'; ?>

<div style="max-width: 1100px; margin: 0 auto; background: #fff; padding: 20px; border-radius: 12px; box-shadow: 0 4px 12px rgba(0,0,0,0.1);">
    <h2 style="text-align: center; color: #5c1c1c; margin-bottom: 25px;">Job Applications</h2>

    <table style="width: 100%; border-collapse: collapse;">
        <thead>
            <tr style="background-color: rgb(236, 202, 202); color: #5c1c1c; text-transform: uppercase;">
                <th style="padding: 12px 15px; border: 1px solid #ccc; text-align: left;">ID</th>
                <th style="padding: 12px 15px; border: 1px solid #ccc; text-align: left;">Job Title</th>
                <th style="padding: 12px 15px; border: 1px solid #ccc; text-align: left;">User Name</th>
                <th style="padding: 12px 15px; border: 1px solid #ccc; text-align: left;">User Email</th>
                <th style="padding: 12px 15px; border: 1px solid #ccc; text-align: left;">Status</th>
                <th style="padding: 12px 15px; border: 1px solid #ccc; text-align: left;">Applied At</th>
            </tr>
        </thead>
        <tbody>
            <?php while($row = $result->fetch_assoc()): ?>
                <tr style="border-bottom: 1px solid #ddd;">
                    <td style="padding: 10px 15px; border: 1px solid #ccc;"><?= $row['id'] ?></td>
                    <td style="padding: 10px 15px; border: 1px solid #ccc;"><?= htmlspecialchars($row['job_title']) ?></td>
                    <td style="padding: 10px 15px; border: 1px solid #ccc;"><?= htmlspecialchars($row['user_name']) ?></td>
                    <td style="padding: 10px 15px; border: 1px solid #ccc;"><?= htmlspecialchars($row['user_email']) ?></td>
                    <td style="padding: 10px 15px; border: 1px solid #ccc;"><?= htmlspecialchars($row['status']) ?></td>
                    <td style="padding: 10px 15px; border: 1px solid #ccc;"><?= $row['applied_at'] ?></td>
                </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>

</body>
</html>
