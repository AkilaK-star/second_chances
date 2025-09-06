<?php
include '../db.php';
include '../helpers.php';
include '../middleware.php';

// Only logged-in employers
requireLogin();
requireRole('employer'); 

$employer_name = $_SESSION['name'];
$employer_id = $_SESSION['user_id'];

// Count linked users
$stmt = $conn->prepare("SELECT COUNT(*) FROM linked_users WHERE employer_id = ?");
$stmt->bind_param("i", $employer_id);
$stmt->execute();
$stmt->bind_result($linked_count);
$stmt->fetch();
$stmt->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Employer Dashboard - Second Chances</title>
</head>
<body style="font-family: Arial, sans-serif; background: rgb(236, 202, 202); margin: 0; padding: 40px 20px;">

<?php include '../employers/navbar_employer.php'; ?>

<div style="
    max-width: 900px; 
    margin: 0 auto; 
    padding: 30px; 
    background: #fff; 
    border-radius: 16px; 
    box-shadow: 0 12px 28px rgba(0,0,0,0.1);
    ">

    <h2 style="
        font-size: 32px; 
        color: #6b2a2a; 
        margin-bottom: 25px; 
        text-align: center;
        ">
        Welcome, <?php echo htmlspecialchars($employer_name); ?>!
    </h2>



    <div style="
        display: flex; 
        gap: 20px; 
        flex-wrap: wrap; 
        justify-content: center;
        ">
        <a href="my_jobs.php" style="
            flex: 1 1 180px;
            text-decoration: none;
            background: rgb(236, 202, 202);
            color: #6b2a2a;
            padding: 15px 20px;
            border-radius: 12px;
            text-align: center;
            font-weight: 600;
            transition: all 0.3s ease;
            display: inline-block;
            ">
            My Jobs
        </a>
        <a href="post_job.php" style="
            flex: 1 1 180px;
            text-decoration: none;
            background: rgb(236, 202, 202);
            color: #6b2a2a;
            padding: 15px 20px;
            border-radius: 12px;
            text-align: center;
            font-weight: 600;
            transition: all 0.3s ease;
            display: inline-block;
            ">
            Post jobs
        </a>
        <a href="applications.php" style="
            flex: 1 1 180px;
            text-decoration: none;
            background: rgb(236, 202, 202);
            color: #6b2a2a;
            padding: 15px 20px;
            border-radius: 12px;
            text-align: center;
            font-weight: 600;
            transition: all 0.3s ease;
            display: inline-block;
            ">
            Applications
        </a>
    </div>
</div>

</body>
</html>
