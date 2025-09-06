<?php
// navbar_employer.php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
?>

<style>
    /* Navbar Styling */
    .navbar {
        background: rgba(30, 41, 59, 0.95);
        padding: 12px 20px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        border-bottom: 2px solid #2563eb;
        position: sticky;
        top: 0;
        z-index: 1000;
    }

    .navbar a {
        color: white;
        text-decoration: none;
        margin-right: 20px;
        font-weight: 600;
        transition: color 0.3s ease;
    }

    .navbar a:hover {
        color: #38bdf8;
    }

    .navbar .logo {
        font-size: 20px;
        font-weight: 700;
        color: #3b82f6;
    }

    .navbar .nav-links {
        display: flex;
        align-items: center;
        gap: 15px;
    }

    @media (max-width: 768px) {
        .navbar {
            flex-direction: column;
            align-items: flex-start;
        }
        .navbar .nav-links {
            flex-direction: column;
            width: 100%;
        }
        .navbar .nav-links a {
            margin: 8px 0;
        }
    }
</style>

<nav class="navbar">
    <div class="logo">Second Chances</div>
    <div class="nav-links">
        <a href="/second_chances/employers/dashboard.php">Dashboard</a>
        <a href="/second_chances/employers/my_jobs.php">Jobs</a>
        <a href="/second_chances/employers/applications.php">Applications</a>
        <a href="/second_chances/auth/logout.php">Logout</a>
    </div>
</nav>
