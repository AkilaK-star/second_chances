<?php
include '../db.php';
include '../helpers.php';
include '../middleware.php';

requireLogin();
requireRole('admin');

// Count total users
$user_count = $conn->query("SELECT COUNT(*) as total FROM users")->fetch_assoc()['total'];

// Count total jobs
$job_count = $conn->query("SELECT COUNT(*) as total FROM jobs")->fetch_assoc()['total'];

// Count total forum threads
$thread_count = $conn->query("SELECT COUNT(*) as total FROM forum_threads")->fetch_assoc()['total'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard - Second Chances</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
</head>
<body style="margin:0; font-family: 'Inter', Arial, sans-serif; background: rgb(236, 202, 202); min-height: 100vh; color: #1f2937;">

<?php include '../admin/adminnavbar.php'; ?>

<div style="
    max-width: 1100px;
    margin: 40px auto;
    padding: 30px;
    background: rgba(255,255,255,0.9);
    border-radius: 20px;
    box-shadow: 0 12px 35px rgba(0,0,0,0.1);
    ">
    <h2 style="text-align:center; font-size: 32px; margin: 30px 0; color: #6b2a2a;">Admin Dashboard</h2>

    <div style="
        display: flex;
        gap: 20px;
        flex-wrap: wrap;
        justify-content: center;
        margin-bottom: 40px;
    ">
        <div style="
            flex: 1 1 200px;
            background: rgba(255,255,255,0.7);
            border-radius: 16px;
            padding: 25px 20px;
            text-align: center;
            box-shadow: 0 6px 20px rgba(0,0,0,0.08);
            transition: all 0.3s ease;
            cursor: default;
        "
        onmouseover="this.style.background='rgba(236, 202, 202, 0.7)'; this.style.boxShadow='0 12px 28px rgba(0,0,0,0.12)';"
        onmouseout="this.style.background='rgba(255,255,255,0.7)'; this.style.boxShadow='0 6px 20px rgba(0,0,0,0.08)';"
        >
            <h3 style="font-size: 20px; margin-bottom: 15px; color: #6b2a2a;">Total Users</h3>
            <p style="font-size: 28px; font-weight: 700; color: #6b2a2a;"><?php echo $user_count; ?></p>
        </div>
        <div style="
            flex: 1 1 200px;
            background: rgba(255,255,255,0.7);
            border-radius: 16px;
            padding: 25px 20px;
            text-align: center;
            box-shadow: 0 6px 20px rgba(0,0,0,0.08);
            transition: all 0.3s ease;
            cursor: default;
        "
        onmouseover="this.style.background='rgba(236, 202, 202, 0.7)'; this.style.boxShadow='0 12px 28px rgba(0,0,0,0.12)';"
        onmouseout="this.style.background='rgba(255,255,255,0.7)'; this.style.boxShadow='0 6px 20px rgba(0,0,0,0.08)';"
        >
            <h3 style="font-size: 20px; margin-bottom: 15px; color: #6b2a2a;">Total Jobs</h3>
            <p style="font-size: 28px; font-weight: 700; color: #6b2a2a;"><?php echo $job_count; ?></p>
        </div>
        <div style="
            flex: 1 1 200px;
            background: rgba(255,255,255,0.7);
            border-radius: 16px;
            padding: 25px 20px;
            text-align: center;
            box-shadow: 0 6px 20px rgba(0,0,0,0.08);
            transition: all 0.3s ease;
            cursor: default;
        "
        onmouseover="this.style.background='rgba(236, 202, 202, 0.7)'; this.style.boxShadow='0 12px 28px rgba(0,0,0,0.12)';"
        onmouseout="this.style.background='rgba(255,255,255,0.7)'; this.style.boxShadow='0 6px 20px rgba(0,0,0,0.08)';"
        >
            <h3 style="font-size: 20px; margin-bottom: 15px; color: #6b2a2a;">Total Forum Threads</h3>
            <p style="font-size: 28px; font-weight: 700; color: #6b2a2a;"><?php echo $thread_count; ?></p>
        </div>
    </div>

    <div style="
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
        gap: 20px;
    ">
        <a href="users.php" style="
            display: block;
            padding: 20px 15px;
            background: rgba(255,255,255,0.7);
            border-radius: 14px;
            text-align: center;
            font-weight: 600;
            color: #6b2a2a;
            box-shadow: 0 6px 18px rgba(0,0,0,0.08);
            transition: all 0.3s ease;
            text-decoration: none;
        "
        onmouseover="this.style.background='rgb(236, 202, 202)'; this.style.color='#4b1a1a'; this.style.transform='translateY(-4px) scale(1.05)'; this.style.boxShadow='0 12px 28px rgba(0,0,0,0.12)';"
        onmouseout="this.style.background='rgba(255,255,255,0.7)'; this.style.color='#6b2a2a'; this.style.transform='none'; this.style.boxShadow='0 6px 18px rgba(0,0,0,0.08)';"
        >Manage Users</a>

        <a href="jobs_moderation.php" style="
            display: block;
            padding: 20px 15px;
            background: rgba(255,255,255,0.7);
            border-radius: 14px;
            text-align: center;
            font-weight: 600;
            color: #6b2a2a;
            box-shadow: 0 6px 18px rgba(0,0,0,0.08);
            transition: all 0.3s ease;
            text-decoration: none;
        "
        onmouseover="this.style.background='rgb(236, 202, 202)'; this.style.color='#4b1a1a'; this.style.transform='translateY(-4px) scale(1.05)'; this.style.boxShadow='0 12px 28px rgba(0,0,0,0.12)';"
        onmouseout="this.style.background='rgba(255,255,255,0.7)'; this.style.color='#6b2a2a'; this.style.transform='none'; this.style.boxShadow='0 6px 18px rgba(0,0,0,0.08)';"
        >Moderate Jobs</a>

        <a href="forum_moderation.php" style="
            display: block;
            padding: 20px 15px;
            background: rgba(255,255,255,0.7);
            border-radius: 14px;
            text-align: center;
            font-weight: 600;
            color: #6b2a2a;
            box-shadow: 0 6px 18px rgba(0,0,0,0.08);
            transition: all 0.3s ease;
            text-decoration: none;
        "
        onmouseover="this.style.background='rgb(236, 202, 202)'; this.style.color='#4b1a1a'; this.style.transform='translateY(-4px) scale(1.05)'; this.style.boxShadow='0 12px 28px rgba(0,0,0,0.12)';"
        onmouseout="this.style.background='rgba(255,255,255,0.7)'; this.style.color='#6b2a2a'; this.style.transform='none'; this.style.boxShadow='0 6px 18px rgba(0,0,0,0.08)';"
        >Moderate Forum</a>

        <a href="../stories/list.php" style="
            display: block;
            padding: 20px 15px;
            background: rgba(255,255,255,0.7);
            border-radius: 14px;
            text-align: center;
            font-weight: 600;
            color: #6b2a2a;
            box-shadow: 0 6px 18px rgba(0,0,0,0.08);
            transition: all 0.3s ease;
            text-decoration: none;
        "
        onmouseover="this.style.background='rgb(236, 202, 202)'; this.style.color='#4b1a1a'; this.style.transform='translateY(-4px) scale(1.05)'; this.style.boxShadow='0 12px 28px rgba(0,0,0,0.12)';"
        onmouseout="this.style.background='rgba(255,255,255,0.7)'; this.style.color='#6b2a2a'; this.style.transform='none'; this.style.boxShadow='0 6px 18px rgba(0,0,0,0.08)';"
        >View Stories</a>

        <a href="../admin/catalog_admin.php" style="
            display: block;
            padding: 20px 15px;
            background: rgba(255,255,255,0.7);
            border-radius: 14px;
            text-align: center;
            font-weight: 600;
            color: #6b2a2a;
            box-shadow: 0 6px 18px rgba(0,0,0,0.08);
            transition: all 0.3s ease;
            text-decoration: none;
        "
        onmouseover="this.style.background='rgb(236, 202, 202)'; this.style.color='#4b1a1a'; this.style.transform='translateY(-4px) scale(1.05)'; this.style.boxShadow='0 12px 28px rgba(0,0,0,0.12)';"
        onmouseout="this.style.background='rgba(255,255,255,0.7)'; this.style.color='#6b2a2a'; this.style.transform='none'; this.style.boxShadow='0 6px 18px rgba(0,0,0,0.08)';"
        >Courses</a>
    </div>
</div>

</body>
</html>
