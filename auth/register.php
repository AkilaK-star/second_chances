<?php
include '../db.php';
include '../helpers.php';

session_start();

$errors = [];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = sanitize($_POST['name']);
    $email = sanitize($_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role = sanitize($_POST['role']); // 'user', 'employer', 'ngo'

    // Check if email exists
    $check = $conn->prepare("SELECT id FROM users WHERE email=?");
    $check->bind_param("s", $email);
    $check->execute();
    $check->store_result();
    if ($check->num_rows > 0) {
        $errors[] = "Email already exists!";
    }

    if (empty($errors)) {
        $stmt = $conn->prepare("INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $name, $email, $password, $role);
        if ($stmt->execute()) {
            $_SESSION['success'] = "Registration successful! Login now.";
            redirect('login.php');
        } else {
            $errors[] = "Database error: " . $stmt->error;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <title>Register - Second Chances</title>
    <style>
      body {
        margin: 0;
        font-family: 'Poppins', sans-serif;
        min-height: 100vh;
        display: flex;
        justify-content: center;
        align-items: center;
        padding: 20px;

        /* Background image with overlay */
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
        padding: 50px 40px;
        width: 100%;
        max-width: 420px;
        box-shadow: 0 15px 40px rgba(0,0,0,0.2);
        color: rgb(95, 27, 27);
      }
      .error-message {
        padding: 12px;
        margin-bottom: 15px;
        border-radius: 8px;
        font-size: 14px;
        text-align: center;
        background: rgba(236, 202, 202, 0.4);
        color: rgb(95, 27, 27);
        font-weight: 600;
      }
      form {
        display: flex;
        flex-direction: column;
      }
      h2 {
        text-align: center;
        font-size: 30px;
        margin-bottom: 30px;
        font-weight: 700;
        color: rgb(95, 27, 27);
        text-shadow: 0 0 4px rgba(0,0,0,0.3);
      }
      input[type="text"],
      input[type="email"],
      input[type="password"],
      select {
        width: 100%;
        padding: 14px 16px;
        margin-bottom: 18px;
        border-radius: 12px;
        border: 1px solid #fff;
        background: #fff;
        color: rgb(95, 27, 27);
        font-size: 15px;
        outline: none;
        transition: all 0.3s ease;
      }
      input[type="text"]:focus,
      input[type="email"]:focus,
      input[type="password"]:focus,
      select:focus {
        border-color: rgb(236, 202, 202);
      }
      button[type="submit"] {
        width: 100%;
        padding: 14px;
        background: #fff;
        color: rgb(95, 27, 27);
        font-weight: 600;
        font-size: 16px;
        border: 1px solid #fff;
        border-radius: 12px;
        cursor: pointer;
        transition: all 0.3s ease;
        text-transform: uppercase;
        letter-spacing: 0.5px;
      }
      button[type="submit"]:hover {
        background: rgb(236, 202, 202);
      }
      p {
        text-align: center;
        margin-top: 15px;
        font-size: 14px;
        color: rgb(95, 27, 27);
      }
      p a {
        color: rgb(95, 27, 27);
        font-weight: 600;
        text-decoration: none;
        transition: color 0.3s;
      }
      p a:hover {
        color: rgba(95, 27, 27, 0.7);
      }
    </style>
</head>
<body>

    <div class="container">

        <?php if (!empty($errors)) {
            foreach ($errors as $err) {
                echo "<p class='error-message'>$err</p>";
            }
        } ?>

        <form method="POST">
            <h2>Register</h2>

            <input type="text" name="name" placeholder="Full Name" required>

            <input type="email" name="email" placeholder="Email" required>

            <input type="password" name="password" placeholder="Password" required>

            <select name="role" required>
                <option value="">Select Role</option>
                <option value="user">Ex-Prisoner</option>
                <option value="employer">Employer</option>
                <option value="ngo">NGO</option>
            </select>

            <button type="submit">Register</button>

            <p>
                Already registered? 
                <a href="login.php">Login here</a>
            </p>
        </form>
    </div>

</body>
</html>
