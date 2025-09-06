<?php
include '../db.php';
include '../helpers.php';
session_start();

$errors = [];
$success = '';

if (!isset($_GET['token'])) {
    die("Invalid request!");
}

$token = $_GET['token'];

// Check if token exists
$stmt = $conn->prepare("SELECT id FROM users WHERE reset_token=?");
$stmt->bind_param("s", $token);
$stmt->execute();
$stmt->store_result();

if ($stmt->num_rows == 0) {
    die("Invalid or expired token!");
}

$stmt->bind_result($user_id);
$stmt->fetch();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $confirm_password = $_POST['confirm_password'];

    if ($_POST['password'] !== $_POST['confirm_password']) {
        $errors[] = "Passwords do not match!";
    } else {
        $update = $conn->prepare("UPDATE users SET password=?, reset_token=NULL WHERE id=?");
        $update->bind_param("si", $password, $user_id);
        if ($update->execute()) {
            $success = "Password reset successfully! <a href='login.php'>Login now</a>";
        } else {
            $errors[] = "Database error: " . $update->error;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Reset Password</title>
    <style>
      body {
        margin: 0;
        font-family: 'Poppins', sans-serif;
        min-height: 100vh;
        display: flex;
        justify-content: center;
        align-items: center;
        padding: 20px;

        /* Background with dark overlay */
        background: 
          linear-gradient(rgba(0,0,0,0.5), rgba(0,0,0,0.5)),
          url('https://images.unsplash.com/photo-1506744038136-46273834b3fb?auto=format&fit=crop&w=1470&q=80') no-repeat center center fixed;
        background-size: cover;
        color: #f3e9e9;
      }
      .container {
        background: rgba(255,255,255,0.15);
        backdrop-filter: blur(15px);
        -webkit-backdrop-filter: blur(15px);
        border-radius: 20px;
        padding: 40px 50px;
        width: 100%;
        max-width: 400px;
        box-shadow: 0 15px 40px rgba(0,0,0,0.3);
        color: rgb(95, 27, 27);
        text-align: center;
      }
      h2 {
        margin-bottom: 30px;
        font-weight: 700;
        font-size: 28px;
        text-shadow: 0 0 5px rgba(0,0,0,0.4);
      }
      input[type="password"] {
        width: 100%;
        padding: 14px 16px;
        margin-bottom: 20px;
        border-radius: 12px;
        border: 1px solid #fff;
        background: #fff;
        color: rgb(95, 27, 27);
        font-size: 15px;
        outline: none;
        transition: border-color 0.3s ease;
      }
      input[type="password"]:focus {
        border-color: rgb(236, 202, 202);
      }
      button {
        width: 100%;
        padding: 14px;
        background: #fff;
        color: rgb(95, 27, 27);
        font-weight: 600;
        font-size: 16px;
        border: 1px solid #fff;
        border-radius: 12px;
        cursor: pointer;
        transition: background 0.3s ease;
        text-transform: uppercase;
        letter-spacing: 0.5px;
      }
      button:hover {
        background: rgb(236, 202, 202);
      }
      p.message {
        font-weight: 600;
        font-size: 14px;
        margin-bottom: 15px;
      }
      p.error {
        color: rgb(95, 27, 27);
        background: rgba(236, 202, 202, 0.4);
        padding: 10px;
        border-radius: 8px;
        margin-bottom: 15px;
      }
      p.success {
        color: rgb(27, 95, 27);
        background: rgba(202, 236, 202, 0.4);
        padding: 10px;
        border-radius: 8px;
        margin-bottom: 15px;
      }
      a {
        color: rgb(95, 27, 27);
        font-weight: 600;
        text-decoration: none;
        transition: color 0.3s;
      }
      a:hover {
        color: rgba(95, 27, 27, 0.7);
      }
    </style>
</head>
<body>

<div class="container">
    <h2>Reset Password</h2>

    <?php
    if (!empty($errors)) {
        foreach ($errors as $err) {
            echo "<p class='error'>$err</p>";
        }
    }
    if ($success) {
        echo "<p class='success'>$success</p>";
    }
    ?>

    <form method="POST">
        <input type="password" name="password" placeholder="New Password" required>
        <input type="password" name="confirm_password" placeholder="Confirm Password" required>
        <button type="submit">Reset Password</button>
    </form>
</div>

</body>
</html>
