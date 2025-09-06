<?php
include '../db.php';
include '../helpers.php';
include '../middleware.php';

requireLogin();
requireRole('employer');

$employer_id = $_SESSION['user_id'];

$result = $conn->prepare("SELECT id, title, location, salary FROM jobs WHERE employer_id=?");
$result->bind_param("i", $employer_id);
$result->execute();
$res = $result->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Jobs - Second Chances</title>
</head>
<body style="font-family: Arial, sans-serif; background: rgb(236, 202, 202); padding: 30px; margin: 0;">

<?php include '../employers/navbar_employer.php'; ?>

<div style="max-width: 900px; margin: 0 auto; background: #fff; padding: 25px; border-radius: 12px; box-shadow: 0 4px 12px rgba(0,0,0,0.1);">
    <h2 style="text-align: center; color: #6b2a2a; margin-bottom: 30px;">My Job Listings</h2>

    <table style="width: 100%; border-collapse: collapse;">
        <thead>
            <tr style="background: rgb(236, 202, 202); color: #6b2a2a; text-transform: uppercase;">
                <th style="padding: 12px 15px; border: 1px solid #ccc; text-align: left;">Title</th>
                <th style="padding: 12px 15px; border: 1px solid #ccc; text-align: left;">Location</th>
                <th style="padding: 12px 15px; border: 1px solid #ccc; text-align: left;">Salary</th>
                <th style="padding: 12px 15px; border: 1px solid #ccc; text-align: left;">Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php while($job = $res->fetch_assoc()): ?>
            <tr style="border-bottom: 1px solid #ddd;">
                <td style="padding: 10px 15px; border: 1px solid #ccc;"><?php echo htmlspecialchars($job['title']); ?></td>
                <td style="padding: 10px 15px; border: 1px solid #ccc;"><?php echo htmlspecialchars($job['location']); ?></td>
                <td style="padding: 10px 15px; border: 1px solid #ccc;"><?php echo htmlspecialchars($job['salary']); ?></td>
                <td style="padding: 10px 15px; border: 1px solid #ccc;">
                    <a href="applications.php?job_id=<?php echo $job['id']; ?>" 
                       style="color: #6b2a2a; background: rgb(236, 202, 202); padding: 6px 12px; border-radius: 6px; text-decoration: none; font-weight: 600; transition: background 0.3s;">
                        View Applications
                    </a>
                </td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>

</body>
</html>
