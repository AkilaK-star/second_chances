<?php
include '../db.php';
include '../helpers.php';
include '../middleware.php';

requireLogin();
requireRole('admin');

$errors = [];
$success = '';

// Handle Add Course
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'add') {
    $title = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');

    if (!$title || !$description) {
        $errors[] = "Both title and description are required.";
    } else {
        $stmt = $conn->prepare("INSERT INTO courses (title, description) VALUES (?, ?)");
        $stmt->bind_param("ss", $title, $description);
        if ($stmt->execute()) {
            $success = "Course added successfully!";
        } else {
            $errors[] = "Database error: " . $stmt->error;
        }
    }
}

// Handle Delete Course
if (isset($_GET['delete_id'])) {
    $delete_id = (int)$_GET['delete_id'];
    $conn->query("DELETE FROM courses WHERE id=$delete_id");
    header("Location: catalog_admin.php");
    exit;
}

// Fetch all courses
$courses = $conn->query("SELECT * FROM courses ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Admin - Course Management</title>

<style>
body {
    font-family: Arial, sans-serif;
    background: rgb(236, 202, 202);
    margin: 0; padding: 0;
    color: #5a2a2a;
}
.container {
    max-width: 900px; margin: 40px auto; padding: 20px;
    background: #fff; 
    border-radius: 12px; 
    box-shadow: 0 8px 20px rgba(236, 202, 202, 0.6);
    border: 2px solid rgb(236, 202, 202);
}
h2 { 
    text-align: center; 
    margin-bottom: 20px; 
    color: #7f3e3e;
}
table { 
    width: 100%; 
    border-collapse: collapse; 
    margin-top: 20px; 
}
th, td { 
    padding: 12px; 
    border-bottom: 1px solid rgb(236, 202, 202); 
    text-align: left; 
}
th { 
    background: rgb(236, 202, 202); 
    color: #5a2a2a; 
    border-bottom: 3px solid #a05656;
}
a.button { 
    text-decoration: none; 
    padding: 6px 12px; 
    border-radius: 6px; 
    background: rgb(236, 202, 202); 
    color: #5a2a2a; 
    border: 1.5px solid #a05656;
    font-weight: 600;
    transition: background 0.3s, color 0.3s;
}
a.button:hover {
    background: #a05656;
    color: #fff;
}
a.button.delete { 
    background: #d66a6a; 
    border-color: #bf4a4a;
    color: #fff;
}
a.button.delete:hover {
    background: #a03f3f;
}
form { 
    margin-top: 20px; 
    display: flex; 
    flex-direction: column; 
    gap: 10px; 
}
input, textarea { 
    padding: 8px; 
    border-radius: 6px; 
    border: 1px solid rgb(236, 202, 202); 
    width: 100%; 
    font-size: 16px;
    transition: border-color 0.3s;
}
input:focus, textarea:focus {
    border-color: #a05656;
    outline: none;
}
button { 
    padding: 10px; 
    border: none; 
    border-radius: 6px; 
    background: rgb(236, 202, 202); 
    color: #5a2a2a; 
    cursor: pointer; 
    font-weight: 600;
    font-size: 16px;
    transition: background 0.3s, color 0.3s;
}
button:hover { 
    background: #a05656; 
    color: #fff;
}
.alert { 
    padding: 10px; 
    border-radius: 6px; 
    margin-bottom: 15px; 
    font-weight: 600;
}
.alert.success { 
    background: #a3d9a5; 
    color: #1f4d1f; 
}
.alert.error { 
    background: #f5a5a5; 
    color: #750000; 
}
</style>
</head>
<body>
<?php include '../admin/adminnavbar.php'; ?>

<div class="container">
<h2>Admin - Course Management</h2>

<?php if($success): ?>
<div class="alert success"><?= htmlspecialchars($success) ?></div>
<?php endif; ?>

<?php foreach($errors as $e): ?>
<div class="alert error"><?= htmlspecialchars($e) ?></div>
<?php endforeach; ?>

<h3>Add New Course</h3>
<form method="post">
    <input type="hidden" name="action" value="add">
    <input type="text" name="title" placeholder="Course Title" required>
    <textarea name="description" placeholder="Course Description" rows="3" required></textarea>
    <button type="submit">Add Course</button>
</form>

<h3>All Courses</h3>
<table>
    <tr>
        <th>ID</th>
        <th>Title</th>
        <th>Description</th>
        <th>Actions</th>
    </tr>
    <?php while($course = $courses->fetch_assoc()): ?>
    <tr>
        <td><?= $course['id'] ?></td>
        <td><?= htmlspecialchars($course['title']) ?></td>
        <td><?= htmlspecialchars($course['description']) ?></td>
        <td>
            <a class="button" href="edit_course.php?id=<?= $course['id'] ?>">Edit</a>
            <a class="button delete" href="catalog_admin.php?delete_id=<?= $course['id'] ?>" onclick="return confirm('Are you sure?')">Delete</a>
        </td>
    </tr>
    <?php endwhile; ?>
</table>
</div>
</body>
</html>
