<?php
include '../db.php';
include '../helpers.php';
include '../middleware.php';

requireLogin();
requireRole('admin');

// Fetch all jobs
$result = $conn->query("
    SELECT j.id, j.title, j.location, j.salary, u.name AS employer_name
    FROM jobs j
    JOIN users u ON j.employer_id = u.id
");

if (isset($_GET['delete'])) {
    $job_id = intval($_GET['delete']);
    $conn->query("DELETE FROM jobs WHERE id=$job_id");
    header("Location: jobs_moderation.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Moderate Jobs - Second Chances</title>
</head>
<body style="font-family: Arial, sans-serif; background: rgb(236, 202, 202); margin: 20px; color: #4b1a1a;">

<?php include '../admin/adminnavbar.php'; ?>

<h2 style="text-align: center; margin-bottom: 25px; color: #6b2a2a;">Jobs Moderation</h2>

<table border="1" cellpadding="10" cellspacing="0" style="width: 90%; max-width: 900px; margin: 0 auto; border-collapse: collapse; background: rgba(255,255,255,0.85); border-radius: 8px; box-shadow: 0 4px 12px rgba(0,0,0,0.1);">
    <thead>
        <tr style="background: rgb(236, 202, 202); color: #4b1a1a;">
            <th style="padding: 12px; border: 1px solid #d4a1a1;">Title</th>
            <th style="padding: 12px; border: 1px solid #d4a1a1;">Location</th>
            <th style="padding: 12px; border: 1px solid #d4a1a1;">Salary</th>
            <th style="padding: 12px; border: 1px solid #d4a1a1;">Employer</th>
            <th style="padding: 12px; border: 1px solid #d4a1a1;">Actions</th>
        </tr>
    </thead>
    <tbody>
    <?php while($job = $result->fetch_assoc()): ?>
        <tr style="border-bottom: 1px solid #d4a1a1;">
            <td style="padding: 12px; border: 1px solid #d4a1a1;"><?php echo htmlspecialchars($job['title']); ?></td>
            <td style="padding: 12px; border: 1px solid #d4a1a1;"><?php echo htmlspecialchars($job['location']); ?></td>
            <td style="padding: 12px; border: 1px solid #d4a1a1;"><?php echo htmlspecialchars($job['salary']); ?></td>
            <td style="padding: 12px; border: 1px solid #d4a1a1;"><?php echo htmlspecialchars($job['employer_name']); ?></td>
            <td style="padding: 12px; border: 1px solid #d4a1a1; text-align: center;">
                <a href="?delete=<?php echo $job['id']; ?>" 
                   onclick="return confirm('Delete this job?')" 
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
