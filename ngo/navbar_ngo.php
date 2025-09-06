<?php
// Ensure user is logged in and role is NGO
if (session_status() == PHP_SESSION_NONE) session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'ngo') {
    header("Location: ../auth/login.php");
    exit;
}
?>

<nav class="ngo-navbar">
    <div class="nav-logo">
        <a href="../dashboard/ngo_dashboard.php">Second Chances - NGO</a>
    </div>
    <div class="nav-links">
        <a href="../ngo/dashboard.php">Dashboard</a>
        <a href="../ngo/link_user.php">Link Users</a>
        <a href="../ngo/users.php">Linked Users</a>
        <a href="../ngo/programs.php">Programs</a>
        <a href="../ngo/messages.php">Messages</a>
        <a href="../forum/threads.php">Forum</a>
        <a href="../auth/logout.php">Logout</a>
    </div>
</nav>

<style>
/* =========================== NGO Navbar =========================== */
.ngo-navbar {
    display: flex;
    justify-content: space-between;
    align-items: center;
    background: #2c3e50;
    padding: 12px 20px;
    flex-wrap: wrap;
    box-shadow: 0 4px 10px rgba(0,0,0,0.1);
}

.ngo-navbar .nav-logo a {
    color: #10b981;
    font-weight: 700;
    font-size: 18px;
    text-decoration: none;
}

.ngo-navbar .nav-links a {
    margin-left: 15px;
    color: white;
    font-weight: 600;
    text-decoration: none;
    padding: 6px 12px;
    border-radius: 6px;
    transition: background 0.3s ease, transform 0.2s ease;
}

.ngo-navbar .nav-links a:hover {
    background: #10b981;
    color: white;
    transform: translateY(-2px);
}

@media (max-width:768px) {
    .ngo-navbar {
        flex-direction: column;
        align-items: flex-start;
    }
    .ngo-navbar .nav-links {
        display: flex;
        flex-direction: column;
        width: 100%;
        margin-top: 10px;
    }
    .ngo-navbar .nav-links a {
        margin: 5px 0;
        width: 100%;
        text-align: center;
    }
}
</style>
