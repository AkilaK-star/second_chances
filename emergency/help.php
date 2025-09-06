<?php
include '../db.php';
include '../helpers.php';
include '../middleware.php';

requireLogin();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Emergency Help - Second Chances</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        /* ===========================
           🚨 Emergency Help Styles
        =========================== */
        :root {
            --emergency-red: #ff4757;
            --emergency-orange: #ff6348;
            --emergency-yellow: #ffa502;
            --emergency-green: #2ed573;
            --emergency-blue: #1e90ff;
            --emergency-purple: #8e44ad;
            --dark-bg: #2c2c54;
            --light-bg: #f1f2f6;
            --white: #ffffff;
            --shadow-emergency: 0 15px 40px rgba(255, 71, 87, 0.3);
            --pulse-shadow: 0 0 0 0 rgba(255, 71, 87, 0.7);
        }

        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            font-family: 'SF Pro Display', -apple-system, BlinkMacSystemFont, sans-serif;
            position: relative;
            overflow-x: hidden;
        }

        /* Animated emergency background */
        body::before {
            content: '';
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><circle cx="20" cy="20" r="1" fill="rgba(255,255,255,0.1)"><animate attributeName="r" values="1;3;1" dur="2s" repeatCount="indefinite"/></circle><circle cx="80" cy="80" r="1.5" fill="rgba(255,255,255,0.08)"><animate attributeName="r" values="1.5;4;1.5" dur="3s" repeatCount="indefinite"/></circle><circle cx="60" cy="30" r="1" fill="rgba(255,255,255,0.06)"><animate attributeName="r" values="1;2.5;1" dur="2.5s" repeatCount="indefinite"/></circle></svg>') repeat;
            background-size: 300px 300px;
            animation: emergencyFloat 20s linear infinite;
            pointer-events: none;
            z-index: -1;
        }

        @keyframes emergencyFloat {
            0% { transform: translateY(0px) rotate(0deg); opacity: 0.8; }
            50% { opacity: 1; }
            100% { transform: translateY(-100px) rotate(360deg); opacity: 0.8; }
        }

        .emergency-container {
            max-width: 1000px;
            margin: 40px auto;
            padding: 0 20px;
        }

        .emergency-header {
            text-align: center;
            margin-bottom: 50px;
            animation: emergencyPulse 2s ease-in-out infinite;
        }

        @keyframes emergencyPulse {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.02); }
        }

        .emergency-title {
            font-size: 3.5rem;
            font-weight: 800;
            color: white;
            text-shadow: 0 4px 20px rgba(0,0,0,0.3);
            margin-bottom: 15px;
            background: linear-gradient(45deg, #ff4757, #ff6348, #ffa502);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            animation: textGlow 3s ease-in-out infinite;
        }

        @keyframes textGlow {
            0%, 100% { filter: drop-shadow(0 0 5px rgba(255, 71, 87, 0.5)); }
            50% { filter: drop-shadow(0 0 20px rgba(255, 71, 87, 0.8)); }
        }

        .emergency-subtitle {
            font-size: 1.3rem;
            color: rgba(255,255,255,0.9);
            font-weight: 500;
            text-shadow: 0 2px 10px rgba(0,0,0,0.2);
        }

        .alert-banner {
            background: linear-gradient(135deg, var(--emergency-red), var(--emergency-orange));
            color: white;
            padding: 20px 30px;
            border-radius: 20px;
            margin-bottom: 40px;
            text-align: center;
            font-size: 1.1rem;
            font-weight: 600;
            box-shadow: var(--shadow-emergency);
            animation: bannerPulse 2s ease-in-out infinite;
            position: relative;
            overflow: hidden;
        }

        @keyframes bannerPulse {
            0%, 100% { box-shadow: var(--shadow-emergency); }
            50% { box-shadow: 0 15px 40px rgba(255, 71, 87, 0.5); }
        }

        .alert-banner::before {
            content: '⚠️';
            font-size: 2rem;
            margin-right: 15px;
            animation: shake 1s ease-in-out infinite;
        }

        @keyframes shake {
            0%, 100% { transform: rotate(0deg); }
            25% { transform: rotate(-10deg); }
            75% { transform: rotate(10deg); }
        }

        .emergency-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 25px;
            margin-bottom: 40px;
        }

        .emergency-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            border-radius: 25px;
            padding: 35px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.15);
            border: 1px solid rgba(255,255,255,0.2);
            transition: all 0.4s cubic-bezier(0.25, 0.8, 0.25, 1);
            position: relative;
            overflow: hidden;
            animation: cardSlideIn 0.8s ease-out;
            animation-fill-mode: both;
        }

        .emergency-card:nth-child(1) { animation-delay: 0.1s; }
        .emergency-card:nth-child(2) { animation-delay: 0.2s; }
        .emergency-card:nth-child(3) { animation-delay: 0.3s; }
        .emergency-card:nth-child(4) { animation-delay: 0.4s; }

        @keyframes cardSlideIn {
            from { opacity: 0; transform: translateY(50px) scale(0.9); }
            to { opacity: 1; transform: translateY(0) scale(1); }
        }

        .emergency-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 5px;
            border-radius: 25px 25px 0 0;
        }

        .police-card::before { background: linear-gradient(90deg, #1e3c72, #2a5298); }
        .suicide-card::before { background: linear-gradient(90deg, #ff4757, #ff6348); }
        .ngo-card::before { background: linear-gradient(90deg, #2ed573, #7bed9f); }
        .medical-card::before { background: linear-gradient(90deg, #ff6348, #ffa502); }

        .emergency-card:hover {
            transform: translateY(-15px) scale(1.02);
            box-shadow: 0 30px 80px rgba(0,0,0,0.25);
        }

        .emergency-icon {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2.5rem;
            margin-bottom: 25px;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .police-card .emergency-icon {
            background: linear-gradient(135deg, #1e3c72, #2a5298);
            color: white;
        }

        .suicide-card .emergency-icon {
            background: linear-gradient(135deg, #ff4757, #ff6348);
            color: white;
        }

        .ngo-card .emergency-icon {
            background: linear-gradient(135deg, #2ed573, #7bed9f);
            color: white;
        }

        .medical-card .emergency-icon {
            background: linear-gradient(135deg, #ff6348, #ffa502);
            color: white;
        }

        .emergency-card:hover .emergency-icon {
            transform: rotate(360deg) scale(1.1);
            animation: iconGlow 1s ease-in-out;
        }

        @keyframes iconGlow {
            0%, 100% { box-shadow: 0 0 20px rgba(0,0,0,0.3); }
            50% { box-shadow: 0 0 40px rgba(0,0,0,0.5); }
        }

        .emergency-service {
            font-size: 1.4rem;
            font-weight: 700;
            color: #2c3e50;
            margin-bottom: 10px;
        }

        .emergency-number {
            font-size: 2.2rem;
            font-weight: 800;
            margin-bottom: 15px;
            font-family: 'SF Mono', 'Monaco', 'Consolas', monospace;
        }

        .police-card .emergency-number { color: #1e3c72; }
        .suicide-card .emergency-number { color: #ff4757; }
        .ngo-card .emergency-number { color: #2ed573; }
        .medical-card .emergency-number { color: #ff6348; }

        .emergency-description {
            color: #64748b;
            font-size: 1rem;
            line-height: 1.6;
            margin-bottom: 20px;
        }

        .call-button {
            width: 100%;
            padding: 15px 25px;
            border: none;
            border-radius: 15px;
            font-size: 1.1rem;
            font-weight: 600;
            color: white;
            cursor: pointer;
            transition: all 0.3s ease;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            position: relative;
            overflow: hidden;
        }

        .police-card .call-button { background: linear-gradient(135deg, #1e3c72, #2a5298); }
        .suicide-card .call-button { background: linear-gradient(135deg, #ff4757, #ff6348); }
        .ngo-card .call-button { background: linear-gradient(135deg, #2ed573, #7bed9f); }
        .medical-card .call-button { background: linear-gradient(135deg, #ff6348, #ffa502); }

        .call-button::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.3), transparent);
            transition: left 0.5s;
        }

        .call-button:hover::before {
            left: 100%;
        }

        .call-button:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 30px rgba(0,0,0,0.3);
        }

        .call-button:active {
            transform: translateY(0);
            animation: buttonPulse 0.3s ease;
        }

        @keyframes buttonPulse {
            0% { transform: scale(1); }
            50% { transform: scale(0.95); }
            100% { transform: scale(1); }
        }

        .safety-tips {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            border-radius: 25px;
            padding: 40px;
            margin-top: 40px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.15);
            border: 1px solid rgba(255,255,255,0.2);
            animation: fadeInUp 1s ease-out 0.5s both;
        }

        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .safety-tips h3 {
            font-size: 1.8rem;
            color: #2c3e50;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
        }

        .safety-tips h3::before {
            content: '🛡️';
            font-size: 2rem;
            margin-right: 15px;
        }

        .safety-tips p {
            font-size: 1.1rem;
            color: #64748b;
            line-height: 1.8;
            margin-bottom: 20px;
        }

        .tips-list {
            list-style: none;
            padding: 0;
        }

        .tips-list li {
            background: linear-gradient(135deg, #f8fafc, #e2e8f0);
            margin-bottom: 15px;
            padding: 20px;
            border-radius: 15px;
            font-size: 1rem;
            color: #475569;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .tips-list li::before {
            content: '✓';
            position: absolute;
            left: 20px;
            top: 50%;
            transform: translateY(-50%);
            width: 30px;
            height: 30px;
            background: linear-gradient(135deg, #10b981, #059669);
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            font-size: 0.9rem;
        }

        .tips-list li {
            padding-left: 70px;
        }

        .tips-list li:hover {
            transform: translateX(10px);
            background: linear-gradient(135deg, #e0e7ff, #c7d2fe);
        }

        /* Emergency Pulse Animation for Critical Elements */
        .critical-pulse {
            animation: criticalPulse 1.5s ease-in-out infinite;
        }

        @keyframes criticalPulse {
            0% { 
                transform: scale(1);
                box-shadow: 0 0 0 0 rgba(255, 71, 87, 0.7);
            }
            70% { 
                transform: scale(1.05);
                box-shadow: 0 0 0 10px rgba(255, 71, 87, 0);
            }
            100% { 
                transform: scale(1);
                box-shadow: 0 0 0 0 rgba(255, 71, 87, 0);
            }
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .emergency-title {
                font-size: 2.5rem;
            }

            .emergency-grid {
                grid-template-columns: 1fr;
                gap: 20px;
            }

            .emergency-card {
                padding: 25px;
            }

            .emergency-number {
                font-size: 1.8rem;
            }

            .safety-tips {
                padding: 25px;
            }
        }

        @media (max-width: 480px) {
            .emergency-container {
                padding: 0 15px;
            }

            .emergency-title {
                font-size: 2rem;
            }

            .emergency-subtitle {
                font-size: 1.1rem;
            }

            .alert-banner {
                padding: 15px 20px;
                font-size: 1rem;
            }

            .emergency-card {
                padding: 20px;
            }

            .emergency-icon {
                width: 60px;
                height: 60px;
                font-size: 2rem;
            }
        }
    </style>
</head>
<body>
 

    <div class="emergency-container">
        <div class="emergency-header">
            <h1 class="emergency-title">🚨 Emergency Help</h1>
            <p class="emergency-subtitle">Immediate assistance when you need it most</p>
        </div>

        <div class="alert-banner critical-pulse">
            If you are in immediate danger, call emergency services now!
        </div>

        <div class="emergency-grid">
            <!-- Police Emergency Card -->
            <div class="emergency-card police-card">
                <div class="emergency-icon">🚔</div>
                <h3 class="emergency-service">Police Emergency</h3>
                <div class="emergency-number">119</div>
                <p class="emergency-description">
                    For immediate police assistance, crimes in progress, or life-threatening situations.
                </p>
                <button class="call-button" onclick="makeCall('119')">📞 Call Police Now</button>
            </div>

            <!-- Suicide Prevention Card -->
            <div class="emergency-card suicide-card">
                <div class="emergency-icon">💚</div>
                <h3 class="emergency-service">Mental Health Crisis</h3>
                <div class="emergency-number">1926</div>
                <p class="emergency-description">
                    24/7 suicide prevention hotline with trained counselors ready to help.
                </p>
                <button class="call-button" onclick="makeCall('1926')">📞 Get Support Now</button>
            </div>

            <!-- NGO Support Card -->
            <div class="emergency-card ngo-card">
                <div class="emergency-icon">🤝</div>
                <h3 class="emergency-service">Community Support</h3>
                <div class="emergency-number">011-1234567</div>
                <p class="emergency-description">
                    Local NGO providing specialized support for reintegration and assistance.
                </p>
                <button class="call-button" onclick="makeCall('0111234567')">📞 Contact NGO</button>
            </div>

            <!-- Medical Emergency Card -->
            <div class="emergency-card medical-card">
                <div class="emergency-icon">🏥</div>
                <h3 class="emergency-service">Medical Emergency</h3>
                <div class="emergency-number">110</div>
                <p class="emergency-description">
                    For medical emergencies, accidents, and urgent health situations.
                </p>
                <button class="call-button" onclick="makeCall('110')">📞 Call Ambulance</button>
            </div>
        </div>

        <div class="safety-tips">
            <h3>Safety Guidelines</h3>
            <p>Your safety and wellbeing are our top priority. Here are important reminders:</p>
            
            <ul class="tips-list">
                <li>Always prioritize your immediate safety - remove yourself from dangerous situations first</li>
                <li>Keep these emergency numbers saved in your phone for quick access</li>
                <li>If possible, let a trusted person know your location when seeking help</li>
                <li>Don't hesitate to reach out - emergency services are there to help, not judge</li>
                <li>Consider contacting multiple resources if your situation requires different types of support</li>
                <li>Remember: asking for help is a sign of strength, not weakness</li>
            </ul>
        </div>
    </div>

    <script>
        // Function to handle emergency calls
        function makeCall(number) {
            // Create a more prominent confirmation
            const confirmCall = confirm(`📞 Call ${number}?\n\nThis will attempt to open your phone's dialer.`);
            
            if (confirmCall) {
                // Try to initiate the call
                window.location.href = `tel:${number}`;
                
                // Add visual feedback
                event.target.style.transform = 'scale(0.95)';
                event.target.style.background = 'linear-gradient(135deg, #2ed573, #7bed9f)';
                event.target.innerHTML = '☎️ Calling...';
                
                setTimeout(() => {
                    event.target.style.transform = 'scale(1)';
                    event.target.innerHTML = event.target.innerHTML.replace('☎️ Calling...', '📞 Call ' + number);
                }, 2000);
            }
        }

        // Add breathing animation to critical elements
        document.addEventListener('DOMContentLoaded', function() {
            // Add extra emphasis to suicide prevention card
            const suicideCard = document.querySelector('.suicide-card');
            if (suicideCard) {
                suicideCard.style.border = '2px solid rgba(255, 71, 87, 0.3)';
            }

            // Add keyboard shortcuts for emergency calls
            document.addEventListener('keydown', function(e) {
                if (e.altKey) {
                    switch(e.key) {
                        case '1':
                            e.preventDefault();
                            makeCall('119');
                            break;
                        case '2':
                            e.preventDefault();
                            makeCall('1926');
                            break;
                        case '3':
                            e.preventDefault();
                            makeCall('0111234567');
                            break;
                        case '4':
                            e.preventDefault();
                            makeCall('110');
                            break;
                    }
                }
            });

            // Show keyboard shortcuts hint
            console.log('💡 Tip: Use Alt+1, Alt+2, Alt+3, Alt+4 for quick emergency calls');
        });

        // Add urgent visual cues every 30 seconds
        setInterval(() => {
            document.querySelector('.alert-banner').style.animation = 'none';
            setTimeout(() => {
                document.querySelector('.alert-banner').style.animation = 'bannerPulse 2s ease-in-out infinite';
            }, 100);
        }, 30000);
    </script>
</body>
</html>