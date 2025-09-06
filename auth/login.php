<?php
include '../db.php';
include '../helpers.php';

session_start();

$errors = [];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = sanitize($_POST['email']);
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT id, name, password, role FROM users WHERE email=?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();
    if ($stmt->num_rows > 0) {
        $stmt->bind_result($id, $name, $hashed_password, $role);
        $stmt->fetch();
        if (password_verify($password, $hashed_password)) {
            $_SESSION['user_id'] = $id;
            $_SESSION['name'] = $name;
            $_SESSION['role'] = $role;

            // Redirect based on role
            if ($role == 'user') redirect('../users/dashboard.php');
            elseif ($role == 'employer') redirect('../employers/dashboard.php');
            elseif ($role == 'ngo') redirect('../ngo/dashboard.php');
            elseif ($role == 'admin') redirect('../admin/dashboard.php');
            else redirect('../index.php');
        } else {
            $errors[] = "Incorrect password!";
        }
    } else {
        $errors[] = "Email not registered!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <title>Login - Second Chances</title>
    <style>
      body {
        font-family: 'Poppins', sans-serif;
        min-height: 100vh;
        margin: 0;
        padding: 20px;
        display: flex;
        justify-content: center;
        align-items: center;

        /* Background image + dark overlay */
        background: 
          linear-gradient(rgba(0,0,0,0.5), rgba(0,0,0,0.5)),
          url('https://images.unsplash.com/photo-1506744038136-46273834b3fb?auto=format&fit=crop&w=1470&q=80') no-repeat center center fixed;
        background-size: cover;
        color: #f3e9e9;
      }
      .login-container {
        background: rgba(236, 202, 202, 0.3);
        backdrop-filter: blur(15px);
        padding: 50px 60px;
        border-radius: 20px;
        box-shadow: 0 25px 40px rgba(110, 95, 95, 0.4);
        width: 100%;
        max-width: 420px;
        position: relative;
        transition: transform 0.3s;
        color: rgb(95, 27, 27);
      }
      .login-container:hover {
        transform: translateY(-6px);
      }
      .error-message {
        text-align: center;
        padding: 12px 16px;
        margin-bottom: 20px;
        border-radius: 10px;
        font-size: 14px;
        background: rgb(236, 202, 202);
        color: rgb(95, 27, 27);
        font-weight: 600;
      }
      form {
        display: flex;
        flex-direction: column;
      }
      h2 {
        text-align: center;
        font-size: 32px;
        color: rgb(95, 27, 27);
        margin-bottom: 35px;
        font-weight: 700;
        letter-spacing: 1px;
        text-shadow: 0 0 4px rgba(0,0,0,0.3);
      }
      input[type="email"],
      input[type="password"] {
        width: 100%;
        padding: 16px 20px;
        margin-bottom: 18px;
        border-radius: 12px;
        border: 1px solid rgb(236, 202, 202);
        font-size: 16px;
        background: rgba(236, 202, 202, 0.4);
        color: rgb(95, 27, 27);
        transition: all 0.3s ease;
        outline: none;
      }
      input[type="email"]:focus,
      input[type="password"]:focus {
        border-color: rgb(95, 27, 27);
        background: rgba(236, 202, 202, 0.7);
      }
      button[type="submit"] {
        width: 100%;
        padding: 16px;
        background: rgba(255, 255, 255, 1);
        color: rgb(95, 27, 27);
        font-size: 16px;
        font-weight: 600;
        border: none;
        border-radius: 12px;
        cursor: pointer;
        transition: all 0.3s ease;
        text-transform: uppercase;
        letter-spacing: 0.5px;
      }
      button[type="submit"]:hover {
        background: rgba(255, 255, 255, 0.8);
      }
      p {
        text-align: center;
        margin-top: 12px;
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

    <div class="login-container">

        <?php if(!empty($errors)) {
            foreach($errors as $err) {
                echo "<p class='error-message'>$err</p>";
            }
        } ?>

        <form method="POST">
            <h2>Login</h2>

            <input type="email" name="email" placeholder="Email" required>

            <input type="password" name="password" placeholder="Password" required>

            <button type="submit">Login</button>

            <p>
                Forgot password? 
                <a href="forgot_password.php">Reset here</a>
            </p>
            <p>
                New user? 
                <a href="register.php">Register here</a>
            </p>
        </form>
    </div>

</body>
</html>
