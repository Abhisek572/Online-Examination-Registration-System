<?php
session_start();
include("../config/db.php");

if (!isset($_SESSION['student_id'])) {
    header("Location: login.php");
    exit();
}

$student_id = $_SESSION['student_id'];

$sql = "SELECT name FROM students WHERE id = '$student_id' LIMIT 1";
$result = mysqli_query($conn, $sql);
$student = mysqli_fetch_assoc($result);

$student_name = $student ? $student['name'] : "Student";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Dashboard</title>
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
            object-fit: cover;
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

        .welcome-box {
            background: #f7f7f9;
            border-radius: 14px;
            min-height: 420px;
            padding: 18px;
            box-shadow: 0 2px 6px rgba(0,0,0,0.08);
            position: relative;
        }

        .welcome-small {
            font-size: 16px;
            color: #333;
            margin-bottom: 50px;
        }

        .welcome-small b {
            text-transform: uppercase;
        }

        .welcome-main {
            text-align: center;
            margin-top: 110px;
            font-size: 32px;
            color: #222;
            font-weight: 500;
        }

        .dashboard-image {
            position: absolute;
            top: 60px;
            right: 35px;
            width: 135px;
            opacity: 0.95;
        }

        .dashboard-image img {
            width: 100%;
            object-fit: contain;
        }

        .sparkle {
            position: absolute;
            right: 20px;
            bottom: 16px;
            font-size: 28px;
            color: #fff;
            text-shadow: 0 0 8px rgba(255,255,255,0.9);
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

            .dashboard-image {
                position: static;
                margin: 20px auto 0;
                display: block;
            }

            .welcome-main {
                margin-top: 30px;
                font-size: 24px;
            }
        }

        @media (max-width: 650px) {
            .topbar {
                flex-direction: column;
                align-items: flex-start;
                gap: 10px;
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
            <li><a href="dashboard.php" class="active">🏠 Dashboard</a></li>
            <li><a href="update_profile.php">👤 Update Profile</a></li>
            <li><a href="exam_schedule.php">📅 View Exam Schedule</a></li>
            <li><a href="register_exam.php">✅ Register for Exam</a></li>
            <li><a href="upload_documents.php">📄 Upload Documents</a></li>
            <li><a href="payment.php">💳 Make Payment</a></li>
            <li><a href="status.php">📝 View Registration Status</a></li>
            <li><a href="admit_card.php">⬇ Download Admit Card</a></li>
            <li><a href="receipt.php">🧾 Download Payment Receipt</a></li>
            <li><a href="logout.php">↪ Logout</a></li>
        </ul>
    </div>

    <div class="main-content">
        <div class="topbar">
            <div class="topbar-title">Odisha University of Technology and Research</div>
            <div class="topbar-user">
                <?php echo htmlspecialchars($student_name); ?> <span class="dot"></span>
                <div class="profile-icon">👤</div>
            </div>
        </div>

        <div class="welcome-box">
            <div class="welcome-small">Welcome <b><?php echo htmlspecialchars($student_name); ?></b> 🎉</div>

            <div class="dashboard-image">
                <img src="../assets/images/dashboard_pc.png" alt="Dashboard Image">
            </div>

            <div class="welcome-main">
                Welcome to your Dashboard, <?php echo htmlspecialchars($student_name); ?>!
            </div>

            <div class="sparkle">✦</div>
        </div>
    </div>
</div>

</body>
</html>