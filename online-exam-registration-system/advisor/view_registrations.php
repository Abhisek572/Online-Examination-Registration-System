<?php
session_start();
include("../config/db.php");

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

$result = mysqli_query($conn, "
    SELECT r.id, s.name, s.reg_no, e.exam_name,
           r.status, r.advisor_approval, r.payment_status, r.eligibility_status
    FROM registrations r
    JOIN students s ON r.student_id = s.id
    JOIN exams e ON r.exam_id = e.id
    ORDER BY r.id DESC
");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Student Registrations</title>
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
            padding: 20px;
            box-shadow: 0 2px 6px rgba(0,0,0,0.08);
        }

        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 18px;
            gap: 12px;
            flex-wrap: wrap;
        }

        .page-title {
            font-size: 28px;
            color: #222;
            font-weight: 700;
        }

        .page-subtitle {
            font-size: 15px;
            color: #666;
            margin-top: 6px;
        }

        .table-wrapper {
            overflow-x: auto;
            background: #fff;
            border-radius: 14px;
            box-shadow: inset 0 0 0 1px #e3e3ea;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 1100px;
        }

        th {
            background: #ece8ff;
            color: #2f2757;
            font-size: 15px;
            text-align: left;
            padding: 14px 12px;
            border-bottom: 1px solid #ddd;
            white-space: nowrap;
        }

        td {
            padding: 14px 12px;
            border-bottom: 1px solid #eee;
            color: #333;
            vertical-align: top;
        }

        tr:hover td {
            background: #faf9ff;
        }

        .badge {
            display: inline-block;
            padding: 6px 10px;
            border-radius: 999px;
            font-size: 13px;
            font-weight: 700;
            white-space: nowrap;
        }

        .paid {
            background: #e6f8ea;
            color: #1e7c34;
        }

        .pending {
            background: #fff5d9;
            color: #a06a00;
        }

        .approved {
            background: #e6f8ea;
            color: #1e7c34;
        }

        .rejected {
            background: #fde8e8;
            color: #b42318;
        }

        .generated {
            background: #e9f2ff;
            color: #175cd3;
        }

        .verified {
            background: #eef4ff;
            color: #3538cd;
        }

        .shortage {
            background: #fde8e8;
            color: #b42318;
        }

        .back-btn {
            display: inline-block;
            margin-top: 18px;
            text-decoration: none;
            background: #d8d0ee;
            color: #3b2e6e;
            padding: 11px 16px;
            border-radius: 10px;
            font-weight: 700;
            transition: 0.2s;
        }

        .back-btn:hover {
            background: #cdbfea;
        }

        .empty-state {
            padding: 30px;
            text-align: center;
            color: #666;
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

        @media (max-width: 650px) {
            .topbar {
                flex-direction: column;
                align-items: flex-start;
                gap: 10px;
            }

            .page-title {
                font-size: 22px;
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
            <li><a href="view_registrations.php" class="active">📋 View Registrations</a></li>
            <li><a href="upload_attendance.php">📤 Upload Attendance</a></li>
            <li><a href="eligibility.php">✅ Check Eligibility</a></li>
            <li><a href="approve_registration.php">✔ Approve Registration</a></li>
            <li><a href="verify_attendance.php">📝 Verify Attendance</a></li>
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
            <div class="page-header">
                <div>
                    <div class="page-title">View Student Registrations</div>
                    <div class="page-subtitle">Check registration, payment, approval and eligibility details of students.</div>
                </div>
            </div>

            <div class="table-wrapper">
                <table>
                    <tr>
                        <th>Reg ID</th>
                        <th>Student Name</th>
                        <th>Reg No</th>
                        <th>Exam Name</th>
                        <th>Status</th>
                        <th>Advisor Approval</th>
                        <th>Payment Status</th>
                        <th>Eligibility Status</th>
                    </tr>

                    <?php if ($result && mysqli_num_rows($result) > 0) { ?>
                        <?php while($row = mysqli_fetch_assoc($result)) { ?>
                        <tr>
                            <td><?php echo $row['id']; ?></td>
                            <td><?php echo htmlspecialchars($row['name']); ?></td>
                            <td><?php echo htmlspecialchars($row['reg_no']); ?></td>
                            <td><?php echo htmlspecialchars($row['exam_name']); ?></td>

                            <td>
                                <?php
                                $status = strtolower($row['status']);
                                $statusClass = "";
                                if (strpos($status, 'admit card generated') !== false) {
                                    $statusClass = "generated";
                                } elseif (strpos($status, 'attendance verified') !== false) {
                                    $statusClass = "verified";
                                } elseif (strpos($status, 'rejected') !== false) {
                                    $statusClass = "rejected";
                                } else {
                                    $statusClass = "pending";
                                }
                                ?>
                                <span class="badge <?php echo $statusClass; ?>">
                                    <?php echo htmlspecialchars($row['status']); ?>
                                </span>
                            </td>

                            <td>
                                <?php
                                $approval = strtolower($row['advisor_approval']);
                                $approvalClass = ($approval == 'approved') ? 'approved' : (($approval == 'rejected') ? 'rejected' : 'pending');
                                ?>
                                <span class="badge <?php echo $approvalClass; ?>">
                                    <?php echo htmlspecialchars($row['advisor_approval']); ?>
                                </span>
                            </td>

                            <td>
                                <?php
                                $payment = strtolower($row['payment_status']);
                                $paymentClass = ($payment == 'paid') ? 'paid' : 'pending';
                                ?>
                                <span class="badge <?php echo $paymentClass; ?>">
                                    <?php echo htmlspecialchars($row['payment_status']); ?>
                                </span>
                            </td>

                            <td>
                                <?php
                                $elig = strtolower($row['eligibility_status']);
                                $eligClass = (strpos($elig, 'eligible') !== false) ? 'approved' : ((strpos($elig, 'shortage') !== false || strpos($elig, 'rejected') !== false) ? 'shortage' : 'pending');
                                ?>
                                <span class="badge <?php echo $eligClass; ?>">
                                    <?php echo htmlspecialchars($row['eligibility_status']); ?>
                                </span>
                            </td>
                        </tr>
                        <?php } ?>
                    <?php } else { ?>
                        <tr>
                            <td colspan="8" class="empty-state">No student registrations found.</td>
                        </tr>
                    <?php } ?>
                </table>
            </div>

            <a href="dashboard.php" class="back-btn">← Back to Dashboard</a>
        </div>
    </div>
</div>

</body>
</html>