<?php
session_start();

if (!isset($_SESSION['advisor_id'])) {
    header("Location: login.php");
    exit();
}

$advisor_name = "Advisor";
if (isset($_SESSION['advisor_name']) && $_SESSION['advisor_name'] != "") {
    $advisor_name = $_SESSION['advisor_name'];
} elseif (isset($_SESSION['username']) && $_SESSION['username'] != "") {
    $advisor_name = $_SESSION['username'];
} elseif (isset($_SESSION['advisor_username']) && $_SESSION['advisor_username'] != "") {
    $advisor_name = $_SESSION['advisor_username'];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Attendance Verification</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background: #e7e7ec;
            padding: 12px;
            overflow-x: hidden;
        }

        .dashboard-wrapper {
            display: flex;
            min-height: 95vh;
            background: #cfcfd4;
            border-radius: 28px;
            padding: 18px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.12);
        }

        .sidebar {
            width: 255px;
            background: #f6f6f8;
            border-radius: 18px;
            padding: 18px 14px;
            box-shadow: inset -1px 0 0 rgba(0,0,0,0.08);
        }

        .logo-box {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 18px;
            padding-bottom: 12px;
            border-bottom: 1px solid #ddd;
        }

        .logo-box img {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            object-fit: contain;
            background: #fff;
        }

        .logo-box h2 {
            font-size: 17px;
            color: #222;
            font-weight: 700;
        }

        .menu {
            list-style: none;
        }

        .menu li {
            margin-bottom: 6px;
        }

        .menu a {
            display: flex;
            align-items: center;
            gap: 10px;
            text-decoration: none;
            color: #333;
            padding: 10px 12px;
            border-radius: 10px;
            font-size: 15px;
            transition: 0.2s;
        }

        .menu a:hover,
        .menu a.active {
            background: #d8d0ee;
            color: #3b2e6e;
            font-weight: 700;
        }

        .main-content {
            flex: 1;
            margin-left: 14px;
            background: #efeff2;
            border-radius: 18px;
            padding: 16px;
            position: relative;
            overflow: hidden;
        }

        .topbar {
            background: #f7f7f9;
            border-radius: 12px;
            padding: 14px 18px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 1px 4px rgba(0,0,0,0.08);
            margin-bottom: 14px;
            position: relative;
            z-index: 2;
        }

        .topbar-title {
            font-size: 20px;
            font-weight: 500;
            color: #222;
        }

        .topbar-user {
            display: flex;
            align-items: center;
            gap: 10px;
            font-weight: 700;
            color: #333;
            text-transform: uppercase;
        }

        .topbar-user .dot {
            width: 8px;
            height: 8px;
            background: #2dbb45;
            border-radius: 50%;
            display: inline-block;
        }

        .profile-icon {
            width: 42px;
            height: 42px;
            border-radius: 50%;
            border: 2px solid #444;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 22px;
            background: #fff;
        }

        .content-box {
            background: linear-gradient(135deg, #f7f7f9, #fbfbff);
            border-radius: 16px;
            padding: 28px;
            min-height: 76vh;
            box-shadow: 0 2px 6px rgba(0,0,0,0.08);
            position: relative;
            overflow: hidden;
        }

        .floating-shape {
            position: absolute;
            border-radius: 50%;
            opacity: 0.18;
            animation: floatShape 8s ease-in-out infinite;
        }

        .shape1 {
            width: 180px;
            height: 180px;
            background: #8d76df;
            top: 30px;
            right: 80px;
        }

        .shape2 {
            width: 120px;
            height: 120px;
            background: #5b63f6;
            bottom: 60px;
            left: 60px;
            animation-delay: 1.5s;
        }

        .shape3 {
            width: 90px;
            height: 90px;
            background: #8ad5ff;
            top: 220px;
            left: 120px;
            animation-delay: 0.7s;
        }

        @keyframes floatShape {
            0%   { transform: translateY(0px) translateX(0px); }
            50%  { transform: translateY(-20px) translateX(12px); }
            100% { transform: translateY(0px) translateX(0px); }
        }

        .notice-wrap {
            position: relative;
            z-index: 2;
            max-width: 820px;
            margin: 40px auto 0;
            text-align: center;
            animation: fadeUp 1s ease;
        }

        @keyframes fadeUp {
            from {
                opacity: 0;
                transform: translateY(28px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .page-badge {
            display: inline-block;
            background: #ece8ff;
            color: #3b2e6e;
            padding: 10px 16px;
            border-radius: 999px;
            font-size: 13px;
            font-weight: 700;
            margin-bottom: 18px;
            letter-spacing: 0.3px;
            animation: pulseBadge 2s infinite;
        }

        @keyframes pulseBadge {
            0% { transform: scale(1); box-shadow: 0 0 0 0 rgba(91,99,246,0.18); }
            70% { transform: scale(1.03); box-shadow: 0 0 0 10px rgba(91,99,246,0); }
            100% { transform: scale(1); box-shadow: 0 0 0 0 rgba(91,99,246,0); }
        }

        .page-title {
            font-size: 34px;
            font-weight: 800;
            color: #222;
            margin-bottom: 14px;
        }

        .page-subtitle {
            font-size: 17px;
            color: #666;
            margin-bottom: 30px;
        }

        .info-card {
            background: rgba(255,255,255,0.82);
            backdrop-filter: blur(6px);
            border: 1px solid #ece8ff;
            border-radius: 22px;
            padding: 26px;
            box-shadow: 0 14px 30px rgba(0,0,0,0.08);
            text-align: left;
            animation: cardFloat 4s ease-in-out infinite;
        }

        @keyframes cardFloat {
            0% { transform: translateY(0px); }
            50% { transform: translateY(-6px); }
            100% { transform: translateY(0px); }
        }

        .info-line {
            font-size: 18px;
            color: #333;
            line-height: 1.8;
            margin-bottom: 16px;
            opacity: 0;
            transform: translateX(-18px);
            animation: slideText 0.8s forwards;
        }

        .info-line:nth-child(1) { animation-delay: 0.2s; }
        .info-line:nth-child(2) { animation-delay: 0.6s; }
        .info-line:nth-child(3) { animation-delay: 1s; }

        @keyframes slideText {
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        .highlight {
            color: #2f2757;
            font-weight: 800;
        }

        .soft-note {
            margin-top: 24px;
            text-align: center;
            font-size: 14px;
            color: #777;
            font-style: italic;
            animation: blinkSoft 2.4s infinite;
        }

        @keyframes blinkSoft {
            0%, 100% { opacity: 0.55; }
            50% { opacity: 1; }
        }

        .action-row {
            margin-top: 28px;
            display: flex;
            justify-content: center;
            gap: 14px;
            flex-wrap: wrap;
        }

        .btn {
            text-decoration: none;
            padding: 13px 20px;
            border-radius: 12px;
            font-size: 15px;
            font-weight: 700;
            transition: 0.2s;
        }

        .btn-primary {
            background: #5b63f6;
            color: #fff;
        }

        .btn-primary:hover {
            background: #4750e6;
        }

        .btn-secondary {
            background: #ded8f3;
            color: #3b2e6e;
        }

        .btn-secondary:hover {
            background: #d1c5ef;
        }

        .decor-ring {
            position: absolute;
            right: -40px;
            bottom: -40px;
            width: 220px;
            height: 220px;
            border: 20px solid rgba(141,118,223,0.13);
            border-radius: 50%;
            z-index: 1;
        }

        @media (max-width: 1000px) {
            .dashboard-wrapper {
                flex-direction: column;
            }

            .sidebar {
                width: 100%;
                margin-bottom: 14px;
            }

            .main-content {
                margin-left: 0;
            }
        }

        @media (max-width: 700px) {
            .topbar {
                flex-direction: column;
                align-items: flex-start;
                gap: 10px;
            }

            .page-title {
                font-size: 26px;
            }

            .page-subtitle,
            .info-line {
                font-size: 15px;
            }

            .content-box {
                padding: 18px;
            }

            .info-card {
                padding: 18px;
            }
        }
    </style>
</head>
<body>

<div class="dashboard-wrapper">
    <div class="sidebar">
        <div class="logo-box">
            <img src="../assets/images/outr_logo.png" alt="OUTR Logo">
            <h2>OUTR - EXAM PAGE</h2>
        </div>

        <ul class="menu">
            <li><a href="dashboard.php">🏠 Dashboard</a></li>
            <li><a href="view_registrations.php">📋 View Registrations</a></li>
            <li><a href="upload_attendance.php">📤 Upload Attendance</a></li>
            <li><a href="eligibility.php">✅ Check Eligibility</a></li>
            <li><a href="approve_registration.php">✔ Approve Registration</a></li>
            <li><a href="verify_attendance.php" class="active">📝 Verify Attendance</a></li>
            <li><a href="logout.php">↪ Logout</a></li>
        </ul>
    </div>

    <div class="main-content">
        <div class="topbar">
            <div class="topbar-title">Odisha University of Technology and Research</div>
            <div class="topbar-user">
                <?php echo htmlspecialchars($advisor_name); ?> <span class="dot"></span>
                <div class="profile-icon">👤</div>
            </div>
        </div>

        <div class="content-box">
            <div class="floating-shape shape1"></div>
            <div class="floating-shape shape2"></div>
            <div class="floating-shape shape3"></div>
            <div class="decor-ring"></div>

            <div class="notice-wrap">
                <div class="page-badge">ATTENDANCE VERIFICATION MODULE</div>
                <div class="page-title">Attendance Verification</div>
                <div class="page-subtitle">Automated attendance checking workflow information</div>

                <div class="info-card">
                    <div class="info-line">
                        Attendance verification is now performed automatically through the
                        <span class="highlight">Upload Attendance Dataset</span> module.
                    </div>

                    <div class="info-line">
                        The advisor uploads a CSV file, and the system automatically checks whether
                        the student has attendance greater than or equal to <span class="highlight">75%</span>.
                    </div>

                    <div class="info-line">
                        Manual override is available separately for special cases such as
                        <span class="highlight">medical issues</span>.
                    </div>

                    <div class="soft-note">
                        This page is kept for workflow reference and presentation continuity.
                    </div>
                </div>

                <div class="action-row">
                    <a href="upload_attendance.php" class="btn btn-primary">Go to Upload Attendance</a>
                    <a href="dashboard.php" class="btn btn-secondary">← Back to Dashboard</a>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>