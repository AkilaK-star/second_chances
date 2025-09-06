<?php
include '../db.php';
include '../helpers.php';
include '../middleware.php';

requireLogin();
requireRole('user');

$user_id = $_SESSION['user_id'];
$course_id = (int)($_GET['course_id'] ?? 0);

// Check enrollment
$stmt = $conn->prepare("SELECT 1 FROM enrollments WHERE user_id=? AND course_id=?");
$stmt->bind_param("ii", $user_id, $course_id);
$stmt->execute();
$stmt->store_result();
if ($stmt->num_rows === 0) redirect('my_courses.php'); // Not enrolled

// Update lesson progress if requested
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['lesson_id'])) {
    $lesson_id = (int)$_POST['lesson_id'];
    $stmt = $conn->prepare("UPDATE course_progress SET status='completed', completed_at=NOW() WHERE id=? AND user_id=?");
    $stmt->bind_param("ii", $lesson_id, $user_id);
    $stmt->execute();
}

// Fetch course info
$stmt = $conn->prepare("SELECT title, description FROM courses WHERE id=?");
$stmt->bind_param("i", $course_id);
$stmt->execute();
$course = $stmt->get_result()->fetch_assoc();

// Fetch lessons & progress
$stmt = $conn->prepare("SELECT id, lesson_name, status, completed_at FROM course_progress WHERE user_id=? AND course_id=? ORDER BY id");
$stmt->bind_param("ii", $user_id, $course_id);
$stmt->execute();
$progress = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title><?php echo htmlspecialchars($course['title']); ?> - Progress</title>
</head>
<body style="background-color: rgb(236, 202, 202); font-family: Arial, sans-serif; margin: 0; padding: 20px;">

<?php include '../partials/navbar.php'; ?>

<div style="
    max-width: 900px;
    margin: 40px auto;
    padding: 30px;
    background: #fff;
    border-radius: 12px;
    box-shadow: 0 8px 20px rgba(0,0,0,0.1);
    color: rgb(59, 47, 47);
">

<h2 style="margin-bottom: 15px;"><?php echo htmlspecialchars($course['title']); ?> - Progress</h2>
<p style="margin-bottom: 30px;"><?php echo htmlspecialchars($course['description']); ?></p>

<?php if($progress->num_rows > 0): ?>
    <table border="1" cellpadding="8" style="width:100%; border-collapse: collapse; box-shadow: 0 2px 6px rgba(0,0,0,0.1);">
        <thead>
            <tr style="background-color: rgb(236, 202, 202); color: rgb(59, 47, 47); font-weight: 700;">
                <th style="padding: 12px 15px;">Lesson</th>
                <th style="padding: 12px 15px;">Status</th>
                <th style="padding: 12px 15px;">Completed At</th>
                <th style="padding: 12px 15px;">Action</th>
            </tr>
        </thead>
        <tbody>
            <?php while($row = $progress->fetch_assoc()): ?>
            <tr style="background-color: #fff;">
                <td style="padding: 12px 15px; border: 1px solid rgb(229, 231, 235);"><?php echo htmlspecialchars($row['lesson_name']); ?></td>
                <td style="padding: 12px 15px; border: 1px solid rgb(229, 231, 235); text-transform: capitalize;"><?php echo $row['status']; ?></td>
                <td style="padding: 12px 15px; border: 1px solid rgb(229, 231, 235);"><?php echo $row['completed_at'] ?? '-'; ?></td>
                <td style="padding: 12px 15px; border: 1px solid rgb(229, 231, 235); text-align: center;">
                    <?php if($row['status'] === 'pending'): ?>
                        <form method="post" style="margin:0;">
                            <input type="hidden" name="lesson_id" value="<?php echo $row['id']; ?>">
                            <button type="submit" style="
                                background-color: rgb(236, 202, 202);
                                border: none;
                                padding: 8px 16px;
                                border-radius: 6px;
                                cursor: pointer;
                                font-weight: 600;
                                color: rgb(59, 47, 47);
                                transition: background-color 0.3s ease;
                            " onmouseover="this.style.backgroundColor='#dca8a8';" onmouseout="this.style.backgroundColor='rgb(236, 202, 202)';">
                                Mark Completed
                            </button>
                        </form>
                    <?php else: ?>
                        ✅
                    <?php endif; ?>
                </td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
<?php else: ?>
    <p style="text-align: center; font-style: italic;">No lessons added yet for this course.</p>
<?php endif; ?>

<p style="margin-top: 30px;">
    <a href="my_courses.php" style="
        color: rgb(59, 47, 47);
        text-decoration: underline;
        font-weight: 600;
    ">← Back to My Courses</a>
</p>
</div>

</body>
</html>
