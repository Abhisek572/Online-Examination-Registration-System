<?php
session_start();
include("../config/db.php");

if (!isset($_SESSION['student_id'])) {
    header("Location: login.php");
    exit();
}

$student_id = $_SESSION['student_id'];

$student_name = "Student";
if (isset($_SESSION['student_name']) && $_SESSION['student_name'] != "") {
    $student_name = $_SESSION['student_name'];
} elseif (isset($_SESSION['username']) && $_SESSION['username'] != "") {
    $student_name = $_SESSION['username'];
}

$result = mysqli_query($conn, "
    SELECT payments.*, exams.exam_name, students.name
    FROM payments
    JOIN registrations ON payments.registration_id = registrations.id
    JOIN students ON registrations.student_id = students.id
    JOIN exams ON registrations.exam_id = exams.id
    WHERE students.id = '$student_id'
    ORDER BY payments.id DESC
");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment Receipt</title>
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

        .content-box {
            background: #f7f7f9;
            border-radius: 14px;
            padding: 24px;
            box-shadow: 0 2px 6px rgba(0,0,0,0.08);
        }

        .page-title {
            font-size: 28px;
            color: #222;
            font-weight: 700;
            margin-bottom: 6px;
        }

        .page-subtitle {
            font-size: 15px;
            color: #666;
            margin-bottom: 22px;
        }

        .receipt-list {
            display: grid;
            gap: 20px;
        }

        .receipt-card {
            max-width: 760px;
            background: linear-gradient(135deg, #ffffff, #f8f7ff);
            border: 2px solid #d8d0ee;
            border-radius: 20px;
            padding: 26px;
            box-shadow: 0 10px 24px rgba(0,0,0,0.08);
            position: relative;
            overflow: hidden;
        }

        .receipt-card::before {
            content: "";
            position: absolute;
            top: -35px;
            right: -35px;
            width: 120px;
            height: 120px;
            background: rgba(141,118,223,0.12);
            border-radius: 50%;
        }

        .receipt-card::after {
            content: "";
            position: absolute;
            bottom: -45px;
            left: -45px;
            width: 140px;
            height: 140px;
            background: rgba(91,99,246,0.08);
            border-radius: 50%;
        }

        .receipt-header {
            position: relative;
            z-index: 2;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 14px;
            flex-wrap: wrap;
            border-bottom: 1px solid #e5e0f7;
            padding-bottom: 16px;
            margin-bottom: 20px;
        }

        .receipt-title {
            font-size: 24px;
            font-weight: 700;
            color: #2f2757;
        }

        .receipt-badge {
            background: #e8f7ec;
            color: #1e7c34;
            padding: 8px 14px;
            border-radius: 999px;
            font-size: 13px;
            font-weight: 700;
        }

        .receipt-grid {
            position: relative;
            z-index: 2;
            display: grid;
            grid-template-columns: 190px 1fr;
            gap: 16px 18px;
            align-items: center;
        }

        .label {
            font-weight: 700;
            color: #333;
            font-size: 16px;
        }

        .value {
            color: #222;
            font-size: 17px;
            background: #fff;
            border: 1px solid #ece8ff;
            border-radius: 12px;
            padding: 12px 14px;
        }

        .amount-highlight {
            font-weight: 700;
            color: #175cd3;
        }

        .empty-state {
            max-width: 620px;
            background: #ffffff;
            border: 1px dashed #d7cff5;
            border-radius: 16px;
            padding: 28px;
            color: #666;
            font-size: 16px;
        }

        .action-row {
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
            margin-top: 22px;
        }

        .secondary-btn {
            text-decoration: none;
            background: #ded8f3;
            color: #3b2e6e;
            padding: 13px 20px;
            border-radius: 12px;
            font-size: 15px;
            font-weight: 700;
            display: inline-block;
            transition: 0.2s;
        }

        .secondary-btn:hover {
            background: #d1c5ef;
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
                font-size: 22px;
            }

            .receipt-grid {
                grid-template-columns: 1fr;
                gap: 10px;
            }

            .receipt-card {
                padding: 20px;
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
            <li><a href="update_profile.php">👤 Update Profile</a></li>
            <li><a href="exam_schedule.php">📅 View Exam Schedule</a></li>
            <li><a href="register_exam.php">✅ Register for Exam</a></li>
            <li><a href="upload_documents.php">📄 Upload Documents</a></li>
            <li><a href="payment.php">💳 Make Payment</a></li>
            <li><a href="status.php">📝 View Registration Status</a></li>
            <li><a href="admit_card.php">⬇ Download Admit Card</a></li>
            <li><a href="receipt.php" class="active">🧾 Download Payment Receipt</a></li>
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

        <div class="content-box">
            <div class="page-title">Payment Receipt</div>
            <div class="page-subtitle">View your payment receipt details for registered examinations.</div>

            <?php if ($result && mysqli_num_rows($result) > 0) { ?>
                <div class="receipt-list">
                    <?php while ($row = mysqli_fetch_assoc($result)) { ?>
                        <div class="receipt-card">
                            <div class="receipt-header">
                                <div class="receipt-title">Payment Receipt</div>
                                <div class="receipt-badge"><?php echo htmlspecialchars($row['status']); ?></div>
                            </div>

                            <div class="receipt-grid">
                                <div class="label">Student Name</div>
                                <div class="value"><?php echo htmlspecialchars($row['name']); ?></div>

                                <div class="label">Exam Name</div>
                                <div class="value"><?php echo htmlspecialchars($row['exam_name']); ?></div>

                                <div class="label">Amount</div>
                                <div class="value amount-highlight"><?php echo htmlspecialchars($row['amount']); ?></div>

                                <div class="label">Payment Date</div>
                                <div class="value"><?php echo htmlspecialchars($row['payment_date']); ?></div>

                                <div class="label">Status</div>
                                <div class="value"><?php echo htmlspecialchars($row['status']); ?></div>
                            </div>
                        </div>
                    <?php } ?>
                </div>
            <?php } else { ?>
                <div class="empty-state">
                    No payment record found.
                </div>
            <?php } ?>

            <div class="action-row">
                <a href="dashboard.php" class="secondary-btn">← Back to Dashboard</a>
            </div>
        </div>
    </div>
</div>

</body>
</html>