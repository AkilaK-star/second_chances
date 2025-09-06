<?php
// Start session if not already started
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Base URL of your project folder
$base_url = "/second_chances";
?>

<nav class="admin-navbar">
    <div class="logo">
        <a href="<?php echo $base_url; ?>/admin/dashboard.php">Second Chances Admin</a>
    </div>
    <ul class="nav-links">
        <?php if(isset($_SESSION['user_id'])): ?>
            <li><a href="<?php echo $base_url; ?>/admin/dashboard.php">Dashboard</a></li>
            <li><a href="<?php echo $base_url; ?>/forum/threads.php">Forum</a></li>
            <li><a href="<?php echo $base_url; ?>/stories/list.php">Stories</a></li>
            <li><a href="<?php echo $base_url; ?>/admin/catalog_admin.php">Courses</a></li>
            <li><a href="<?php echo $base_url; ?>/emergency/help.php">Emergency</a></li>
            <li><a href="<?php echo $base_url; ?>/auth/logout.php" class="logout">Logout</a></li>
        <?php else: ?>
            <li><a href="<?php echo $base_url; ?>/auth/login.php">Login</a></li>
            <li><a href="<?php echo $base_url; ?>/auth/register.php">Register</a></li>
        <?php endif; ?>
    </ul>
    <div class="hamburger">
        <span></span>
        <span></span>
        <span></span>
    </div>
</nav>

<style>
/* ================= Navbar Styling ================= */
.admin-navbar {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 12px 25px;
    background: rgba(255, 255, 255, 0.15);
    backdrop-filter: blur(15px);
    border-bottom: 1px solid rgba(255,255,255,0.3);
    box-shadow: 0 8px 30px rgba(0,0,0,0.1);
    position: sticky;
    top: 0;
    z-index: 100;
    font-family: 'Inter', Arial, sans-serif;
}

.admin-navbar .logo a {
    font-size: 22px;
    font-weight: 700;
    color: #1e293b;
    text-decoration: none;
    transition: color 0.3s;
}
.admin-navbar .logo a:hover {
    color: #3b82f6;
}

.admin-navbar .nav-links {
    display: flex;
    list-style: none;
    gap: 20px;
}
.admin-navbar .nav-links li a {
    text-decoration: none;
    padding: 8px 15px;
    border-radius: 12px;
    font-weight: 600;
    color: #1e293b;
    transition: all 0.3s ease;
    background: rgba(255, 255, 255, 0.25);
    backdrop-filter: blur(10px);
}
.admin-navbar .nav-links li a:hover {
    background: #3b82f6;
    color: #fff;
    transform: translateY(-3px);
    box-shadow: 0 6px 20px rgba(0,0,0,0.2);
}
.admin-navbar .nav-links li a.logout {
    background: #ef4444;
    color: #fff;
}
.admin-navbar .nav-links li a.logout:hover {
    background: #dc2626;
}

/* ================= Hamburger Menu ================= */
.admin-navbar .hamburger {
    display: none;
    flex-direction: column;
    cursor: pointer;
    gap: 5px;
}
.admin-navbar .hamburger span {
    width: 25px;
    height: 3px;
    background: #1e293b;
    border-radius: 3px;
}

/* ================= Responsive ================= */
@media(max-width: 768px){
    .admin-navbar .nav-links {
        position: fixed;
        top: 60px;
        right: -100%;
        flex-direction: column;
        background: rgba(255,255,255,0.9);
        width: 250px;
        height: calc(100% - 60px);
        padding: 20px;
        gap: 15px;
        transition: right 0.3s ease;
        backdrop-filter: blur(15px);
        box-shadow: -2px 0 20px rgba(0,0,0,0.1);
    }
    .admin-navbar .nav-links.active {
        right: 0;
    }
    .admin-navbar .hamburger {
        display: flex;
    }
}
</style>

<script>
// Hamburger Toggle
const hamburger = document.querySelector('.admin-navbar .hamburger');
const navLinks = document.querySelector('.admin-navbar .nav-links');
hamburger.addEventListener('click', () => {
    navLinks.classList.toggle('active');
});
</script>
