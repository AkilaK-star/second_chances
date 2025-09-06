<?php
include '../db.php';
include '../helpers.php';
include '../middleware.php';

requireLogin();
requireRole('ngo'); // Only NGOs

$ngo_name = $_SESSION['name'];

// Count linked users
$stmt = $conn->prepare("SELECT COUNT(*) FROM ngo_links WHERE ngo_id=?");
$stmt->bind_param("i", $_SESSION['user_id']);
$stmt->execute();
$stmt->bind_result($linked_count);
$stmt->fetch();
$stmt->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>NGO Dashboard - Second Chances</title>
</head>
<body style="margin:0; font-family:'Poppins', sans-serif; background: rgb(236, 202, 202); min-height: 100vh;">

<?php include '../ngo/navbar_ngo.php'; ?>

<div style="
    max-width: 900px;
    margin: 40px auto;
    padding: 30px;
    background: #fff;
    border-radius: 16px;
    box-shadow: 0 12px 28px rgba(0,0,0,0.1);
    color: #2c3e50;
">

    <h2 style="
        font-size: 32px;
        color: rgb(95, 27, 27);
        margin-bottom: 25px;
        text-align: center;
    ">Welcome, <?php echo htmlspecialchars($ngo_name); ?>!</h2>

    <div style="
        display: flex;
        gap: 20px;
        flex-wrap: wrap;
        justify-content: center;
        margin-bottom: 30px;
    ">
        <div style="
            flex: 1 1 200px;
            background: rgb(95, 27, 27);
            color: #fff;
            padding: 20px;
            border-radius: 12px;
            text-align: center;
            box-shadow: 0 8px 20px rgba(0,0,0,0.1);
            transition: all 0.3s ease;
        "
        onmouseover="this.style.transform='translateY(-5px)'; this.style.boxShadow='0 12px 28px rgba(0,0,0,0.2)'"
        onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 8px 20px rgba(0,0,0,0.1)'"
        >
            <h3 style="margin: 0 0 10px 0; font-size: 20px;">Linked Users</h3>
            <p style="font-size: 24px; font-weight: bold;"><?php echo $linked_count; ?></p>
        </div>
        <!-- Add more stat cards here if needed -->
    </div>

    <div style="
        display: flex;
        gap: 20px;
        flex-wrap: wrap;
        justify-content: center;
    ">
        <a href="link_user.php" style="
            flex: 1 1 180px;
            text-decoration: none;
            background: rgb(236, 202, 202);
            color: rgb(95, 27, 27);
            padding: 15px 20px;
            border-radius: 12px;
            text-align: center;
            font-weight: 600;
            transition: all 0.3s ease;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        "
        onmouseover="this.style.background='rgb(219, 182, 182)'"
        onmouseout="this.style.background='rgb(236, 202, 202)'"
        >Link New User</a>

        <a href="messages.php" style="
            flex: 1 1 180px;
            text-decoration: none;
            background: rgb(236, 202, 202);
            color: rgb(95, 27, 27);
            padding: 15px 20px;
            border-radius: 12px;
            text-align: center;
            font-weight: 600;
            transition: all 0.3s ease;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        "
        onmouseover="this.style.background='rgb(219, 182, 182)'"
        onmouseout="this.style.background='rgb(236, 202, 202)'"
        >View Messages</a>

        <a href="programs.php" style="
            flex: 1 1 180px;
            text-decoration: none;
            background: rgb(236, 202, 202);
            color: rgb(95, 27, 27);
            padding: 15px 20px;
            border-radius: 12px;
            text-align: center;
            font-weight: 600;
            transition: all 0.3s ease;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        "
        onmouseover="this.style.background='rgb(219, 182, 182)'"
        onmouseout="this.style.background='rgb(236, 202, 202)'"
        >Manage Programs</a>

        <a href="users.php" style="
            flex: 1 1 180px;
            text-decoration: none;
            background: rgb(236, 202, 202);
            color: rgb(95, 27, 27);
            padding: 15px 20px;
            border-radius: 12px;
            text-align: center;
            font-weight: 600;
            transition: all 0.3s ease;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        "
        onmouseover="this.style.background='rgb(219, 182, 182)'"
        onmouseout="this.style.background='rgb(236, 202, 202)'"
        >View Linked Users</a>
    </div>

</div>

</body>
</html>
