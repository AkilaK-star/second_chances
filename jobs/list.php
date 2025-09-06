<?php
include '../db.php';
include '../helpers.php';
include '../middleware.php';

requireLogin();
requireRole('user'); // Only ex-prisoners

$result = $conn->query("SELECT j.id, j.title, j.location, j.salary, u.name AS employer_name 
                        FROM jobs j 
                        JOIN users u ON j.employer_id = u.id");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Available Jobs - Second Chances</title>
</head>
<body style="background-color: rgb(236, 202, 202); font-family: Arial, sans-serif; color: #3b2f2f; padding: 20px;">

<?php include '../partials/navbar.php'; ?>

<h2 style="text-align:center; color: #3b2f2f; margin-bottom: 30px;">Available Jobs</h2>

<table border="1" cellpadding="10" cellspacing="0" style="width: 100%; background-color: #fff; border-collapse: collapse; border: 2px solid rgb(236, 202, 202);">
    <tr style="background-color: rgb(236, 202, 202); color: #3b2f2f;">
        <th>Title</th>
        <th>Location</th>
        <th>Salary</th>
        <th>Employer</th>
        <th>Action</th>
    </tr>
    <?php while($job = $result->fetch_assoc()): ?>
    <tr style="border-bottom: 1px solid rgb(236, 202, 202);">
        <td><?php echo htmlspecialchars($job['title']); ?></td>
        <td><?php echo htmlspecialchars($job['location']); ?></td>
        <td><?php echo htmlspecialchars($job['salary']); ?></td>
        <td><?php echo htmlspecialchars($job['employer_name']); ?></td>
        <td>
            <a href="apply.php?job_id=<?php echo $job['id']; ?>" 
               style="background-color: rgb(236, 202, 202); color: #3b2f2f; padding: 6px 12px; border-radius: 6px; text-decoration: none; font-weight: bold; display: inline-block; transition: background-color 0.3s;">
               Apply
            </a>
        </td>
    </tr>
    <?php endwhile; ?>
</table>

</body>
</html>
