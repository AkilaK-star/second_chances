<?php
include '../db.php';
include '../helpers.php';
include '../middleware.php';

requireLogin();
requireRole('ngo');

$errors = [];
$success = '';

// Fetch unlinked users
$ngo_id = $_SESSION['user_id'];
$users_result = $conn->query("
    SELECT id, name, email FROM users 
    WHERE role='user' AND id NOT IN (
        SELECT user_id FROM ngo_links WHERE ngo_id=$ngo_id
    )
");

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $user_id = intval($_POST['user_id']);

    $stmt = $conn->prepare("INSERT INTO ngo_links (ngo_id, user_id) VALUES (?, ?)");
    $stmt->bind_param("ii", $ngo_id, $user_id);

    if ($stmt->execute()) {
        $success = "User linked successfully!";
    } else {
        $errors[] = "Error linking user: " . $stmt->error;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Link User - Second Chances</title>
</head>
<body style="
    margin: 0;
    font-family: 'Poppins', sans-serif;
    background: rgb(236, 202, 202);
    min-height: 100vh;
    padding: 20px;
">

<?php include '../ngo/navbar_ngo.php'; ?>

<div style="
    max-width: 600px;
    margin: 40px auto;
    background: white;
    padding: 30px 25px;
    border-radius: 16px;
    box-shadow: 0 8px 20px rgba(0,0,0,0.1);
    color: rgb(95, 27, 27);
">

    <h2 style="text-align:center; font-size:28px; margin-bottom:25px;">Link a User</h2>

    <?php
    if (!empty($errors)) {
        foreach($errors as $err) {
            echo "<p style='
                background: rgba(255, 0, 0, 0.1);
                color: darkred;
                padding: 10px 15px;
                border-radius: 10px;
                margin-bottom: 15px;
                text-align: center;
            '>$err</p>";
        }
    }

    if ($success) {
        echo "<p style='
            background: rgba(0, 128, 0, 0.1);
            color: green;
            padding: 10px 15px;
            border-radius: 10px;
            margin-bottom: 15px;
            text-align: center;
        '>$success</p>";
    }
    ?>

    <form method="POST" style="display: flex; flex-direction: column;">
        <select name="user_id" required style="
            padding: 14px 16px;
            border-radius: 12px;
            border: 1px solid #ccc;
            margin-bottom: 20px;
            font-size: 15px;
            background: rgb(236, 202, 202);
            color: rgb(95, 27, 27);
        ">
            <option value="" disabled selected>Select User</option>
            <?php while($user = $users_result->fetch_assoc()): ?>
                <option value="<?php echo $user['id']; ?>" style="color: rgb(95, 27, 27);">
                    <?php echo $user['name'] . " (" . $user['email'] . ")"; ?>
                </option>
            <?php endwhile; ?>
        </select>

        <button type="submit" style="
            padding: 14px;
            background: rgb(236, 202, 202);
            color: rgb(95, 27, 27);
            border: none;
            border-radius: 12px;
            font-weight: 600;
            font-size: 16px;
            cursor: pointer;
            transition: background 0.3s ease;
        "
        onmouseover="this.style.background='rgb(219, 182, 182)'"
        onmouseout="this.style.background='rgb(236, 202, 202)'"
        >Link User</button>
    </form>

</div>

</body>
</html>
