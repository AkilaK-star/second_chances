<?php
include '../db.php';
include '../helpers.php';
include '../middleware.php';

requireLogin();

$result = $conn->query("SELECT name, description, link FROM resources ORDER BY name ASC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Resources - Second Chances</title>
    <!--<link rel="stylesheet" href="../assets/css/style.css">-->
    <style>
        /* ==================== Global ==================== */
        * { margin:0; padding:0; box-sizing:border-box; }
        body {
            font-family: 'Poppins', sans-serif;
            background:#f3f4f6;
            color:#333;
            padding:20px;
        }

        h2 {
            text-align:center;
            margin-bottom:30px;
            font-size:32px;
            color:#1f2937;
        }

        /* ==================== Resource Cards ==================== */
        .resource-card {
            background:#fff;
            padding:20px 25px;
            border-radius:15px;
            margin-bottom:20px;
            box-shadow:0 6px 16px rgba(0,0,0,0.08);
            transition:transform 0.2s ease, box-shadow 0.2s ease;
        }
        .resource-card:hover {
            transform:translateY(-5px);
            box-shadow:0 12px 24px rgba(0,0,0,0.12);
        }
        .resource-card h3 {
            font-size:22px;
            color:#111827;
            margin-bottom:10px;
        }
        .resource-card p {
            font-size:15px;
            color:#4b5563;
            margin-bottom:12px;
            line-height:1.6;
        }

        /* ==================== Button Links ==================== */
        .resource-card a {
            display:inline-block;
            padding:10px 16px;
            background:linear-gradient(135deg, #10b981, #059669);
            color:#fff;
            font-size:14px;
            font-weight:600;
            border-radius:8px;
            text-decoration:none;
            transition:all 0.3s ease;
        }
        .resource-card a:hover {
            background:linear-gradient(135deg, #059669, #047857);
            box-shadow:0 4px 12px rgba(16,185,129,0.3);
        }

        /* ==================== Responsive ==================== */
        @media (max-width:600px) {
            .resource-card { padding:15px 18px; }
            h2 { font-size:26px; }
            .resource-card h3 { font-size:20px; }
        }
    </style>
</head>
<body>
<?php include '../partials/navbar.php'; ?>

<h2>Resources for Ex-Prisoners</h2>

<?php while($res = $result->fetch_assoc()): ?>
    <div class="resource-card">
        <h3><?php echo htmlspecialchars($res['name']); ?></h3>
        <p><?php echo htmlspecialchars($res['description']); ?></p>
        <?php if(!empty($res['link'])): ?>
            <a href="<?php echo htmlspecialchars($res['link']); ?>" target="_blank">Learn More</a>
        <?php endif; ?>
    </div>
<?php endwhile; ?>

</body>
</html>
