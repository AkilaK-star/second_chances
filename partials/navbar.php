<?php
// Start session if not already started
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Base URL of your project folder
$base_url = "/second_chances";
?>

<nav style="background:#2c3e50; padding:10px; color:white;">
    <a href="<?php echo $base_url; ?>/index.php" style="color:white; margin-right:15px;">Home</a>
    
    <?php if(isset($_SESSION['user_id'])): ?>
        <a href="<?php echo $base_url; ?>/users/dashboard.php" style="color:white; margin-right:15px;">Dashboard</a>
        <a href="<?php echo $base_url; ?>/forum/threads.php" style="color:white; margin-right:15px;">Forum</a>
        <a href="<?php echo $base_url; ?>/stories/list.php" style="color:white; margin-right:15px;">Stories</a>
        <a href="<?php echo $base_url; ?>/courses/catalog.php" style="color:white; margin-right:15px;">Courses</a>
        <a href="<?php echo $base_url; ?>/resources/index.php" style="color:white; margin-right:15px;">Resources</a>
        <a href="<?php echo $base_url; ?>/emergency/help.php" style="color:white; margin-right:15px;">Emergency</a>
        <a href="<?php echo $base_url; ?>/auth/logout.php" style="color:white;">Logout</a>
    <?php else: ?>
        <a href="<?php echo $base_url; ?>/auth/login.php" style="color:white; margin-right:15px;">Login</a>
        <a href="<?php echo $base_url; ?>/auth/register.php" style="color:white;">Register</a>
    <?php endif; ?>
</nav>
<hr>
