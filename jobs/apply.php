<?php
include '../db.php';
include '../helpers.php';
include '../middleware.php';

requireLogin();
requireRole('user');

if (!isset($_GET['job_id'])) die("Job not specified");

$job_id = intval($_GET['job_id']);
$user_id = $_SESSION['user_id'];
$errors = [];
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_FILES['resume']) && $_FILES['resume']['error'] == 0) {
        $filename = time() . '_' . basename($_FILES['resume']['name']);
        $target_dir = "../uploads/resumes/";
        $target_file = $target_dir . $filename;

        if (move_uploaded_file($_FILES['resume']['tmp_name'], $target_file)) {
            $stmt = $conn->prepare("INSERT INTO applications (user_id, job_id, resume) VALUES (?, ?, ?)");
            $stmt->bind_param("iis", $user_id, $job_id, $filename);

            if ($stmt->execute()) {
                $success = "Application submitted successfully!";
            } else {
                $errors[] = "Error submitting application: " . $stmt->error;
            }
        } else {
            $errors[] = "Failed to upload resume.";
        }
    } else {
        $errors[] = "Please upload your resume.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Apply for Job - Second Chances</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<?php include '../partials/navbar.php'; ?>

<h2>Apply for Job ID: <?php echo $job_id; ?></h2>

<?php
if (!empty($errors)) { foreach($errors as $err) echo "<p style='color:red;'>$err</p>"; }
if ($success) { echo "<p style='color:green;'>$success</p>"; }
?>

<form method="POST" enctype="multipart/form-data">
    <label>Upload Resume (PDF/DOC):</label><br>
    <input type="file" name="resume" required><br><br>
    <button type="submit">Submit Application</button>
</form>

</body>
</html>
