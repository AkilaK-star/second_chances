<?php
include '../db.php';
include '../helpers.php';
include '../middleware.php';

requireLogin();
requireRole('employer'); // Only employers

$errors = [];
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = sanitize($_POST['title']);
    $description = sanitize($_POST['description']);
    $location = sanitize($_POST['location']);
    $salary = sanitize($_POST['salary']);
    $employer_id = $_SESSION['user_id'];

    $stmt = $conn->prepare("INSERT INTO jobs (title, description, location, salary, employer_id) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("ssssi", $title, $description, $location, $salary, $employer_id);

    if ($stmt->execute()) {
        $success = "Job posted successfully!";
    } else {
        $errors[] = "Error posting job: " . $stmt->error;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Post Job - Second Chances</title>
</head>
<body style="font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background: rgb(236, 202, 202); margin: 0; padding: 0;">

<?php include '../employers/navbar_employer.php'; ?>

<div style="
    max-width: 600px;
    margin: 60px auto;
    background: #fff;
    padding: 25px 30px;
    border-radius: 12px;
    box-shadow: 0px 6px 20px rgba(0,0,0,0.1);
">

    <h2 style="text-align: center; margin-bottom: 25px; color: #6b2a2a;">Post a New Job</h2>

    <?php
    if (!empty($errors)) { 
        foreach($errors as $err) {
            echo "<p style='color: red; text-align: center; font-size: 14px;'>$err</p>";
        }
    }
    if ($success) {
        echo "<p style='color: green; text-align: center; font-size: 14px;'>$success</p>";
    }
    ?>

    <form method="POST" style="display: flex; flex-direction: column;">
        <input type="text" name="title" placeholder="Job Title" required
            style="width: 100%; padding: 12px; margin: 8px 0 15px 0; border: 1px solid rgb(236, 202, 202); border-radius: 8px; font-size: 15px;">

        <textarea name="description" placeholder="Job Description" required
            style="width: 100%; padding: 12px; margin: 8px 0 15px 0; border: 1px solid rgb(236, 202, 202); border-radius: 8px; font-size: 15px; resize: vertical; min-height: 120px;"></textarea>

        <input type="text" name="location" placeholder="Location" required
            style="width: 100%; padding: 12px; margin: 8px 0 15px 0; border: 1px solid rgb(236, 202, 202); border-radius: 8px; font-size: 15px;">

        <input type="text" name="salary" placeholder="Salary" required
            style="width: 100%; padding: 12px; margin: 8px 0 15px 0; border: 1px solid rgb(236, 202, 202); border-radius: 8px; font-size: 15px;">

        <button type="submit" style="
            width: 100%;
            padding: 12px;
            background: rgb(236, 202, 202);
            border: none;
            border-radius: 8px;
            color: #6b2a2a;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            transition: background 0.3s;
        "
        onmouseover="this.style.background='#d9b7b7'"
        onmouseout="this.style.background='rgb(236, 202, 202)'"
        >
            Post Job
        </button>
    </form>
</div>

</body>
</html>
