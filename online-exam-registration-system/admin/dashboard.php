<?php
session_start();
include("../config/db.php");

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

$admin_name = "Admin";

if (isset($_SESSION['admin_name']) && $_SESSION['admin_name'] != "") {
    $admin_name = $_SESSION['admin_name'];
} elseif (isset($_SESSION['username']) && $_SESSION['username'] != "") {
    $admin_name = $_SESSION['username'];
} elseif (isset($_SESSION['admin_username']) && $_SESSION['admin_username'] != "") {
    $admin_name = $_SESSION['admin_username'];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Dashboard</title>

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
    width: 270px;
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
    width: 38px;
    height: 38px;
    object-fit: contain;
    background: #fff;
    border-radius: 50%;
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
    min-height: 520px;
    padding: 18px;
    box-shadow: 0 2px 6px rgba(0,0,0,0.08);
    position: relative;
}

.welcome-small {
    font-size: 16px;
    color: #333;
    margin-bottom: 20px;
}

.welcome-small b {
    text-transform: uppercase;
}

.center-area {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    min-height: 400px;
    text-align: center;
}

.welcome-main {
    font-size: 32px;
    color: #222;
    font-weight: 500;
    margin-bottom: 35px;
}

.pc-container {
    position: relative;
    width: 250px;
    display: flex;
    justify-content: center;
    align-items: center;
}

.pc-img {
    width: 250px;
    display: block;
}

.pc-logo {
    position: absolute;
    top: 41%;
    left: 50%;
    transform: translate(-50%, -50%);
    width: 62px;
    filter: drop-shadow(0 0 8px rgba(0,150,255,0.55));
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

    .welcome-main {
        font-size: 24px;
    }

    .pc-container {
        width: 200px;
    }

    .pc-img {
        width: 200px;
    }

    .pc-logo {
        width: 50px;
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
            <li><a href="manage_exams.php">🗂 Manage Exams</a></li>
            <li><a href="manage_subjects.php">📚 Manage Subjects</a></li>
            <li><a href="manage_schedule.php">📅 Manage Schedule</a></li>
            <li><a href="manage_students.php">👨‍🎓 Manage Students</a></li>
            <li><a href="manage_advisors.php">👨‍🏫 Manage Advisors</a></li>
            <li><a href="verify_documents.php">📄 Verify Documents</a></li>
            <li><a href="registered_records.php">📝 Registered Records</a></li>
            <li><a href="generate_admit_card.php">🎫 Generate Admit Card</a></li>
            <li><a href="reports.php">📊 Reports</a></li>
            <li><a href="logout.php">↪ Logout</a></li>
        </ul>
    </div>

    <div class="main-content">
        <div class="topbar">
            <div class="topbar-title">Odisha University of Technology and Research</div>
            <div class="topbar-user">
                <?php echo htmlspecialchars($admin_name); ?> <span class="dot"></span>
                <div class="profile-icon">👤</div>
            </div>
        </div>

        <div class="welcome-box">
            <div class="welcome-small">Welcome <b><?php echo htmlspecialchars($admin_name); ?></b> 🎉</div>

            <div class="center-area">
                <div class="welcome-main">
                    Welcome to your Dashboard, <?php echo htmlspecialchars($admin_name); ?>!
                </div>

                <div class="pc-container">
                    <img src="../assets/images/dashboard_pc.png" alt="Dashboard PC" class="pc-img">
                    <img src="../assets/images/outr_logo.png" alt="OUTR Logo on Screen" class="pc-logo">
                </div>
            </div>

            <div class="sparkle">✦</div>
        </div>
    </div>
</div>

</body>
</html>