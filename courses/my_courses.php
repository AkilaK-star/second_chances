<?php
include '../db.php';
include '../helpers.php';
include '../middleware.php';

requireLogin();
requireRole('user');

$user_id = $_SESSION['user_id'];

// Fetch courses the user is enrolled in
$query = "
    SELECT c.id, c.title, c.description, e.enrolled_at 
    FROM courses c
    INNER JOIN enrollments e ON c.id = e.course_id
    WHERE e.user_id = ?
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
    <title>My Courses - Second Chances</title>
</head>
<body style="background-color: rgb(236, 202, 202); font-family: Arial, sans-serif; margin: 0; padding: 0;">

<?php include '../partials/navbar.php'; ?>

<div style="
    max-width: 1000px;
    margin: 40px auto;
    padding: 30px;
    background: #fff;
    border-radius: 12px;
    box-shadow: 0 8px 20px rgba(0,0,0,0.1);
">

    <h2 style="text-align: center; margin-bottom: 30px; color: rgb(59, 47, 47); font-weight: 700;">
        My Courses
    </h2>

    <?php if($result->num_rows > 0): ?>
        <table style="width: 100%; border-collapse: collapse; margin-bottom: 20px;">
            <thead>
                <tr style="background-color: rgb(236, 202, 202);">
                    <th style="padding: 12px 15px; border: 1px solid rgb(229, 231, 235); text-align: left; color: rgb(59, 47, 47);">Course Title</th>
                    <th style="padding: 12px 15px; border: 1px solid rgb(229, 231, 235); text-align: left; color: rgb(59, 47, 47);">Description</th>
                    <th style="padding: 12px 15px; border: 1px solid rgb(229, 231, 235); text-align: left; color: rgb(59, 47, 47);">Enrolled At</th>
                    <th style="padding: 12px 15px; border: 1px solid rgb(229, 231, 235); text-align: left; color: rgb(59, 47, 47);">Action</th>
                </tr>
            </thead>
            <tbody>
                <?php while($course = $result->fetch_assoc()): ?>
                <tr style="background-color: #fff;">
                    <td style="padding: 12px 15px; border: 1px solid rgb(229, 231, 235); color: rgb(59, 47, 47);"><?php echo htmlspecialchars($course['title']); ?></td>
                    <td style="padding: 12px 15px; border: 1px solid rgb(229, 231, 235); color: rgb(59, 47, 47);"><?php echo htmlspecialchars($course['description']); ?></td>
                    <td style="padding: 12px 15px; border: 1px solid rgb(229, 231, 235); color: rgb(59, 47, 47);"><?php echo date('d M Y', strtotime($course['enrolled_at'])); ?></td>
                    <td style="padding: 12px 15px; border: 1px solid rgb(229, 231, 235);">
                        <a href="progress.php?course_id=<?php echo $course['id']; ?>" style="
                            display: inline-block;
                            background-color: rgb(236, 202, 202);
                            color: rgb(59, 47, 47);
                            padding: 8px 12px;
                            border-radius: 6px;
                            text-decoration: none;
                            font-weight: 600;
                            transition: background-color 0.3s ease;
                        " onmouseover="this.style.backgroundColor='#dca8a8';" onmouseout="this.style.backgroundColor='rgb(236, 202, 202)';">
                            View Progress
                        </a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    <?php else: ?>
        <p style="text-align: center; color: rgb(75, 85, 99); margin-top: 20px; font-size: 16px;">
            You are not enrolled in any courses yet. <a href="catalog.php" style="color: rgb(59, 47, 47); text-decoration: underline;">Browse Catalog</a>
        </p>
    <?php endif; ?>

</div>

</body>
</html>
