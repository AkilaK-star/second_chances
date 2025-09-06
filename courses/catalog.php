<?php
include '../db.php';
include '../helpers.php';
include '../middleware.php';

requireLogin();
requireRole('user');

$user_id = $_SESSION['user_id'];

// Fetch all courses
$result = $conn->query("SELECT id, title, description FROM courses");

// Fetch enrolled courses
$enrolled_result = $conn->query("SELECT course_id FROM enrollments WHERE user_id=$user_id");
$enrolled_courses = [];
while($row = $enrolled_result->fetch_assoc()) {
    $enrolled_courses[] = $row['course_id'];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Course Catalog - Second Chances</title>
</head>
<body style="background-color: rgb(236, 202, 202); font-family: Arial, sans-serif; padding: 20px; color: #3b2f2f;">

<?php include '../partials/navbar.php'; ?>

<h2 style="text-align: center; color: #3b2f2f; margin-bottom: 30px;">Course Catalog</h2>

<table border="1" cellpadding="10" cellspacing="0" style="width: 100%; background-color: #fff; border-collapse: collapse; border: 2px solid rgb(236, 202, 202);">
    <tr style="background-color: rgb(236, 202, 202); color: #3b2f2f;">
        <th>Title</th>
        <th>Description</th>
        <th>Action</th>
    </tr>
    <?php while($course = $result->fetch_assoc()): ?>
    <tr style="border-bottom: 1px solid rgb(236, 202, 202);">
        <td><?php echo htmlspecialchars($course['title']); ?></td>
        <td><?php echo htmlspecialchars($course['description']); ?></td>
        <td>
            <?php if(in_array($course['id'], $enrolled_courses)): ?>
                <span style="color: #888; font-weight: bold;">Enrolled</span>
            <?php else: ?>
                <a href="enroll.php?course_id=<?php echo $course['id']; ?>"
                   style="background-color: rgb(236, 202, 202); color: #3b2f2f; padding: 6px 12px; border-radius: 6px; text-decoration: none; font-weight: bold; display: inline-block;">
                   Enroll
                </a>
            <?php endif; ?>
        </td>
    </tr>
    <?php endwhile; ?>
</table>

</body>
</html>
