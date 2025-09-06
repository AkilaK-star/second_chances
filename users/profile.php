<?php
include '../db.php';
include '../helpers.php';
include '../middleware.php';

requireLogin();
requireRole('user');

$user_id = $_SESSION['user_id'];
$errors = [];
$success = '';

// Fetch user info
$stmt = $conn->prepare("SELECT name, email FROM users WHERE id=?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$stmt->bind_result($name, $email);
$stmt->fetch();
$stmt->close();

// Update profile
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $new_name = sanitize($_POST['name']);
    $new_email = sanitize($_POST['email']);

    $update = $conn->prepare("UPDATE users SET name=?, email=? WHERE id=?");
    $update->bind_param("ssi", $new_name, $new_email, $user_id);
    if ($update->execute()) {
        $success = "Profile updated successfully!";
        $_SESSION['name'] = $new_name;
        $name = $new_name;
        $email = $new_email;
    } else {
        $errors[] = "Error updating profile: " . $update->error;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>User Profile - Second Chances</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<?php include '../partials/navbar.php'; ?>

<h2>Your Profile</h2>
<?php
if (!empty($errors)) { foreach($errors as $err) echo "<p style='color:red;'>$err</p>"; }
if ($success) { echo "<p style='color:green;'>$success</p>"; }
?>

<form method="POST">
    <input type="text" name="name" value="<?php echo $name; ?>" placeholder="Full Name" required><br>
    <input type="email" name="email" value="<?php echo $email; ?>" placeholder="Email" required><br>
    <button type="submit">Update Profile</button>
</form>

</body>
</html>
