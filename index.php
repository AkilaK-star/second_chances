<?php
// Start session
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Include helpers if needed
include 'helpers.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>Second Chances - Home</title>
<style>
  /* Reset */
  * {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
  }

  /* Body and overall container */
  body {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    min-height: 100vh;
    display: flex;
    flex-direction: column;
    justify-content: space-between;

    /* Background image with overlay */
    background: 
      linear-gradient(rgba(0,0,0,0.5), rgba(0,0,0,0.5)),
      url('https://images.unsplash.com/photo-1506744038136-46273834b3fb?auto=format&fit=crop&w=1470&q=80') no-repeat center center fixed;
    background-size: cover;
    color: #f3e9e9; /* light pastel pink/white for readability */
  }

  /* Navbar */
  nav {
    background-color: rgba(44, 62, 80, 0.85); /* semi-transparent dark blue */
    padding: 1rem 2rem;
    box-shadow: 0 3px 6px rgba(0,0,0,0.4);
  }

  nav a {
    color: rgb(236, 202, 202);
    text-decoration: none;
    margin-right: 1.5rem;
    font-weight: 600;
    font-size: 1rem;
    transition: color 0.3s ease;
  }

  nav a:hover,
  nav a:focus {
    color: #d99c9c;
  }

  /* Main content container */
  .home-container {
    max-width: 720px;
    background: rgba(255, 255, 255, 0.15); /* translucent white */
    margin: 4rem auto;
    padding: 3rem 2.5rem;
    border-radius: 16px;
    box-shadow: 0 8px 20px rgba(236, 202, 202, 0.4);
    text-align: center;
    color: #f3e9e9; /* white pastel for text */
    line-height: 1.5;
    backdrop-filter: blur(10px);
    -webkit-backdrop-filter: blur(10px);
  }

  /* Heading */
  .home-container h1 {
    font-size: 2.8rem;
    font-weight: 700;
    color: #f7d1d1; /* soft pastel pink, lighter */
    margin-bottom: 1rem;
    letter-spacing: -0.03em;
    text-shadow: 0 0 5px rgba(0,0,0,0.5);
  }

  /* Paragraph */
  .home-container p {
    font-size: 1.15rem;
    margin-bottom: 2rem;
    max-width: 600px;
    margin-left: auto;
    margin-right: auto;
    text-shadow: 0 0 3px rgba(0,0,0,0.4);
  }

  /* Links in paragraph */
  .home-container > p a {
    color: #ffd4d4; /* pastel pink */
    font-weight: 700;
    text-decoration: none;
    border-bottom: 2px solid transparent;
    transition: border-color 0.3s ease;
  }

  .home-container > p a:hover,
  .home-container > p a:focus {
    border-bottom-color: #ffd4d4;
  }

  /* Footer */
  footer {
    background-color: rgba(44, 62, 80, 0.85);
    padding: 1.5rem 2rem;
    text-align: center;
    color: rgb(236, 202, 202);
    font-size: 0.9rem;
    box-shadow: inset 0 1px 3px rgba(255,255,255,0.1);
  }

  /* Responsive */
  @media (max-width: 600px) {
    .home-container {
      margin: 2rem 1rem;
      padding: 2rem 1.5rem;
    }

    nav {
      padding: 1rem;
    }

    nav a {
      font-size: 0.9rem;
      margin-right: 1rem;
    }
  }
</style>
</head>
<body>

<nav>
  <a href="index.php">Home</a>
  <a href="auth/login.php">Login</a>
  <a href="auth/register.php">Register</a>
</nav>

<div class="home-container">
  <h1>Welcome to Second Chances</h1>
  <p>
    Helping former prisoners reintegrate into society by providing employment opportunities, courses, mentorship, and resources.
  </p>

  <?php if(isset($_SESSION['user_id'])): ?>
    <p>Hello, <strong><?php echo htmlspecialchars($_SESSION['name'] ?? "User"); ?></strong>! You are logged in.</p>
    <p>
      <a href="/second_chances/users/dashboard.php">Go to Dashboard</a> |
      <a href="/second_chances/stories/list.php">Read Stories</a> |
      <a href="/second_chances/forum/threads.php">Visit Forum</a> |
      <a href="/second_chances/courses/catalog.php">Browse Courses</a> |
      <a href="/second_chances/resources/index.php">View Resources</a> |
      <a href="/second_chances/emergency/help.php">Emergency Help</a>
    </p>
  <?php else: ?>
    <p>Please <a href="auth/login.php">Login</a> or <a href="auth/register.php">Register</a> to access all features.</p>
  <?php endif; ?>
</div>

<footer>
  © 2025 Second Chances. All rights reserved.
</footer>

</body>
</html>
