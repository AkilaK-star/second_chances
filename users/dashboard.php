<?php
include '../db.php';
include '../helpers.php';
include '../middleware.php';

requireLogin(); // Only logged-in users can access
requireRole('user'); // Only ex-prisoners

$user_name = $_SESSION['name'];

// ====================== Fetch linked NGO ======================
$ngo = null;
$ngo_query = $conn->prepare("
    SELECT u.id, u.name 
    FROM ngo_links l
    JOIN users u ON l.ngo_id = u.id
    WHERE l.user_id = ?
    LIMIT 1
");
$ngo_query->bind_param("i", $_SESSION['user_id']);
$ngo_query->execute();
$result = $ngo_query->get_result();
if($result->num_rows > 0){
    $ngo = $result->fetch_assoc();
}

// ====================== Fetch latest message (optional) ======================
$latest_msg = '';
if($ngo){
    $msg_query = $conn->prepare("
        SELECT body 
        FROM messages 
        WHERE user_id=? AND ngo_id=? 
        ORDER BY created_at DESC 
        LIMIT 1
    ");
    $msg_query->bind_param("ii", $_SESSION['user_id'], $ngo['id']);
    $msg_query->execute();
    $msg_result = $msg_query->get_result();
    if($msg_result->num_rows > 0){
        $latest_msg = substr($msg_result->fetch_assoc()['body'],0,50) . '...';
    }
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>User Dashboard - Second Chances</title>
    <style>
        /* =========================== Global =========================== */
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Inter', Arial, sans-serif;
            background: linear-gradient(135deg, #f9f1f1, #f0e0e0);
            color: #2D1B1B;
            line-height: 1.6;
        }

        h2 {
            text-align: center;
            font-size: 34px;
            margin: 30px 0;
            color: #9A3F3F;
        }

        h3 {
            font-size: 24px;
            color: #732828;
            margin-bottom: 15px;
        }

        /* =========================== Navbar =========================== */
        nav {
            background: #9A3F3F;
            padding: 12px 20px;
            color: white;
            display: flex;
            align-items: center;
            flex-wrap: wrap;
        }

        nav a {
            color: white;
            margin-right: 20px;
            font-weight: 600;
            transition: color 0.3s ease;
            text-decoration: none;
        }

        nav a:hover {
            color: #FFECEC;
        }

        /* =========================== Container =========================== */
        .dashboard-container {
            max-width: 1000px;
            margin: 40px auto;
            padding: 30px;
            backdrop-filter: blur(15px);
            background: rgb(236 202 202);
            border-radius: 20px;
            box-shadow: 0 8px 30px rgba(0,0,0,0.1);
        }

        /* =========================== Quick Links =========================== */
        .quick-links {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 25px;
            margin-top: 30px;
        }

        .quick-links a {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 25px 20px;
            border-radius: 18px;
            text-decoration: none;
            font-weight: 600;
            font-size: 16px;
            color: #2D1B1B;
            background: rgba(255, 255, 255, 0.3);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255,255,255,0.5);
            box-shadow: 0 8px 25px rgba(0,0,0,0.08);
            transition: all 0.4s ease;
            text-align: center;
        }

        .quick-links a i {
            font-size: 32px;
            margin-bottom: 12px;
            color: #9A3F3F;
            transition: color 0.3s ease;
        }

        .quick-links a:hover {
            transform: translateY(-5px) scale(1.05);
            background: rgba(154, 63, 63, 0.2);
            box-shadow: 0 15px 35px rgba(154, 63, 63, 0.25);
            color: #732828;
        }

        .quick-links a:hover i {
            color: #732828;
        }

        /* =========================== Cards =========================== */
        .card {
            background: rgba(255, 255, 255, 0.4);
            padding: 20px;
            border-radius: 16px;
            backdrop-filter: blur(10px);
            box-shadow: 0 6px 18px rgba(0,0,0,0.08);
            margin-bottom: 20px;
            transition: all 0.3s ease;
        }

        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 28px rgba(0,0,0,0.12);
        }

        .card h3 {
            margin-top: 0;
            font-size: 20px;
            color: #9A3F3F;
        }

        .card p {
            font-size: 14px;
            color: #4b3a3a;
        }

        /* =========================== Responsive =========================== */
        @media (max-width: 768px) {
            .dashboard-container {
                padding: 20px;
                margin: 20px;
            }

            h2 { font-size: 28px; }
            h3 { font-size: 20px; }

            .quick-links a {
                padding: 20px 15px;
                font-size: 15px;
            }

            .quick-links a i {
                font-size: 28px;
            }
        }
    </style>
</head>
<body>

<h2>Welcome, <?php echo $user_name; ?>!</h2>

<div class="dashboard-container">
    <h3>Quick Links</h3>
    <ul>
        <div class="quick-links">
            <a href="../jobs/list.php">
                <i class="fas fa-briefcase"></i>
                Browse Jobs
            </a>
            <a href="../courses/catalog.php">
                <i class="fas fa-book"></i>
                Available Courses
            </a>
            <a href="../users/assigned_programs.php">
                <i class="fas fa-book"></i>
                Programs Assigned
            </a>
            <a href="../stories/submit.php">
                <i class="fas fa-pen"></i>
                Submit Your Story
            </a>
            <a href="../emergency/help.php">
                <i class="fas fa-life-ring"></i>
                Emergency Help
            </a>
            <a href="../mh_assessment.php">
                <i class="fas fa-heart"></i>
                Mental Health Prediction
            </a>
            <a href="../courses/my_courses.php">
                <i class="fas fa-graduation-cap"></i>
                My Courses & Progress
            </a>
            <a href="../auth/logout.php">
                <i class="fas fa-graduation-cap"></i>
                Logout
            </a>

            <?php if($ngo): ?>
            <a href="user_messages.php">
                <i class="fas fa-comments"></i>
                Messages (<?php echo htmlspecialchars($ngo['name']); ?>)
                <?php if($latest_msg): ?>
                    <div style="font-size:12px; margin-top:5px; color:#555;"><?php echo htmlspecialchars($latest_msg); ?></div>
                <?php endif; ?>
            </a>
            <?php else: ?>
            <a href="#">
                <i class="fas fa-comments"></i>
                Messages (No NGO linked)
            </a>
            <?php endif; ?>
        </div>
    </ul>
</div>

<!-- Chatbot -->
<div id="chat-icon" style="position:fixed; bottom:20px; right:20px; background:#9A3F3F; color:#fff; padding:12px 18px; border-radius:25px; font-size:14px; font-weight:bold; cursor:pointer; z-index:1000; box-shadow:0 2px 6px rgba(0,0,0,0.2);">
  Need Help?
</div>

<div id="chat-box" style="position:fixed; bottom:80px; right:20px; width:320px; border:1px solid #ccc; border-radius:10px; background:#fff; font-family:sans-serif; z-index:1000; display:none; box-shadow:0 4px 12px rgba(0,0,0,0.3);">
  <div style="background:#9A3F3F; color:#fff; padding:10px; border-radius:10px 10px 0 0; display:flex; justify-content:space-between; align-items:center;">
    <span>Second Chances Assistant</span>
    <button id="close-chat" style="background:none; border:none; color:#fff; font-size:18px; cursor:pointer;">✖</button>
  </div>
  <div id="chat-messages" style="height:250px; overflow-y:auto; padding:10px; font-size:14px;"></div>
  <div style="display:flex; border-top:1px solid #ddd;">
    <input id="chat-input" style="flex:1; border:none; padding:10px; font-size:14px;" placeholder="Type a message...">
    <button id="chat-send" style="background:#9A3F3F; color:#fff; border:none; padding:10px 14px; cursor:pointer;">Send</button>
  </div>
</div>

<script>
const chatIcon = document.getElementById("chat-icon");
const chatBox = document.getElementById("chat-box");
const closeBtn = document.getElementById("close-chat");
const sendBtn = document.getElementById("chat-send");
const input = document.getElementById("chat-input");
const messages = document.getElementById("chat-messages");

chatIcon.onclick = () => {
  chatBox.style.display = chatBox.style.display === "none" ? "block" : "none";
};

closeBtn.onclick = () => {
  chatBox.style.display = "none";
};

function addMessage(text, sender) {
  const msg = document.createElement("div");
  msg.style.margin = "6px 0";
  msg.style.padding = "6px 10px";
  msg.style.borderRadius = "8px";
  msg.style.background = sender === "bot" ? "#f0dada" : "#fde2e2";
  msg.textContent = text;
  messages.appendChild(msg);
  messages.scrollTop = messages.scrollHeight;
}

sendBtn.onclick = async () => {
  const msg = input.value.trim();
  if (!msg) return;
  addMessage(msg, "user");
  input.value = "";

  const res = await fetch("chatbot.php", {
    method: "POST",
    headers: { "Content-Type": "application/json" },
    body: JSON.stringify({ message: msg })
  });

  const data = await res.json();
  addMessage(data.reply, "bot");
};

input.addEventListener("keypress", e => {
  if (e.key === "Enter") sendBtn.click();
});
</script>

<script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>

</body>
</html>
