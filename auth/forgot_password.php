<?php
include '../db.php';
include '../helpers.php';
session_start();

$success = '';
$errors = [];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = sanitize($_POST['email']);

    $stmt = $conn->prepare("SELECT id FROM users WHERE email=?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        $stmt->bind_result($id);
        $stmt->fetch();

        // Generate a unique token
        $token = bin2hex(random_bytes(50));

        // Store token in DB
        $update = $conn->prepare("UPDATE users SET reset_token=? WHERE id=?");
        $update->bind_param("si", $token, $id);
        $update->execute();

        // For localhost, show the link instead of sending email
        $reset_link = BASE_URL . "auth/reset_password.php?token=$token";
        $success = "Password reset link: <a href='$reset_link'>$reset_link</a>";
    } else {
        $errors[] = "Email not found!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Forgot Password</title>
    <!--<link rel="stylesheet" href="../assets/css/style.css">-->
    <style>
        /* =============== Global =============== */
        * { margin:0; padding:0; box-sizing:border-box; }
        body {
            font-family: 'Poppins', sans-serif;

            /* Background image + dark overlay */
            background: 
              linear-gradient(rgba(0,0,0,0.5), rgba(0,0,0,0.5)),
              url('https://images.unsplash.com/photo-1506744038136-46273834b3fb?auto=format&fit=crop&w=1470&q=80') no-repeat center center fixed;
            background-size: cover;

            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
            color: #333;
        }

        /* =============== Card =============== */
        .forgot-card {
            background: rgba(255,255,255,0.15);
            backdrop-filter: blur(15px);
            -webkit-backdrop-filter: blur(15px);
            padding: 40px 30px;
            border-radius: 15px;
            width: 100%;
            max-width: 420px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.3);
            text-align: center;
            color: rgb(95, 27, 27);
        }

        .forgot-card h2 {
            margin-bottom: 20px;
            font-size: 26px;
            color: rgb(95, 27, 27);
        }

        /* =============== Messages =============== */
        .message {
            margin-bottom: 20px;
            padding: 12px 15px;
            border-radius: 8px;
            font-size: 14px;
        }
        .message.error {
            background: rgba(236, 202, 202, 0.6);
            color: rgb(95, 27, 27);
            border: 1px solid rgb(236, 202, 202);
        }
        .message.success {
            background: rgba(202, 236, 202, 0.6);
            color: rgb(27, 95, 27);
            border: 1px solid rgb(27, 95, 27);
        }

        /* =============== Form Inputs =============== */
        form input {
            width: 100%;
            padding: 14px 18px;
            margin-bottom: 16px;
            border-radius: 10px;
            border: 1px solid #d1d5db;
            font-size: 15px;
            transition: 0.3s;
            background: #fff;
            color: rgb(95, 27, 27);
        }
        form input:focus {
            border-color: rgb(236, 202, 202);
            box-shadow: 0 0 0 3px rgba(236, 202, 202, 0.25);
            outline: none;
        }

        /* =============== Button =============== */
        form button {
            width: 100%;
            padding: 14px;
            background: #fff;
            color: rgb(95, 27, 27);
            font-weight: 600;
            border: none;
            border-radius: 10px;
            cursor: pointer;
            transition: all 0.3s ease;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        form button:hover {
            background: rgb(236, 202, 202);
            box-shadow: 0 8px 16px rgba(236, 202, 202, 0.3);
            transform: translateY(-2px);
        }

        /* =============== Footer Link =============== */
        .forgot-card p {
            margin-top: 15px;
            font-size: 14px;
            color: rgb(95, 27, 27);
        }
        .forgot-card a {
            color: rgb(95, 27, 27);
            font-weight: 600;
            text-decoration: none;
            transition: 0.3s;
        }
        .forgot-card a:hover {
            color: rgba(95, 27, 27, 0.7);
        }
    </style>
</head>
<body>
    <div class="forgot-card">
        <h2>Forgot Password</h2>
        <?php
        if (!empty($errors)) { foreach($errors as $err) echo "<p class='message error'>$err</p>"; }
        if ($success) { echo "<p class='message success'>$success</p>"; }
        ?>
        <form method="POST">
            <input type="email" name="email" placeholder="Enter your email" required>
            <button type="submit">Send Reset Link</button>
        </form>
        <p><a href="login.php">Back to Login</a></p>
    </div>
</body>
</html>
