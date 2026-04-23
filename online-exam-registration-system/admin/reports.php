<?php
session_start();
include("../config/db.php");

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

$admin_name = $_SESSION['admin_name'] ?? "Admin";

$total_students = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM students"))['total'];
$total_registrations = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM registrations"))['total'];
$total_approved = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM registrations WHERE advisor_approval='Approved'"))['total'];
$total_rejected = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM registrations WHERE advisor_approval='Rejected'"))['total'];
$total_paid = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM registrations WHERE payment_status='Paid'"))['total'];
$total_admit_cards = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM admit_cards"))['total'];
$total_pending = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM registrations WHERE advisor_approval='Pending'"))['total'];
$total_eligible = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM registrations WHERE eligibility_status LIKE 'Eligible%'"))['total'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration Reports</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background: linear-gradient(135deg, #eef2ff, #f8faff);
            min-height: 100vh;
            padding: 24px;
            color: #222;
        }

        .page-container {
            max-width: 1400px;
            margin: 0 auto;
        }

        .top-title {
            font-size: 20px;
            font-weight: 700;
            color: #2d2d2d;
            margin-bottom: 18px;
        }

        .main-card {
            background: #ffffff;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(70, 88, 150, 0.10);
            overflow: hidden;
            border: 1px solid #edf0ff;
        }

        .card-header {
            padding: 24px 28px;
            background: linear-gradient(135deg, #6c63ff, #8a7dff);
            color: #fff;
        }

        .card-header h2 {
            font-size: 30px;
            font-weight: 700;
            margin-bottom: 6px;
        }

        .card-header p {
            font-size: 15px;
            opacity: 0.95;
        }

        .content-area {
            padding: 26px 28px 30px;
        }

        .info-strip {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            background: #f7f8ff;
            border: 1px solid #e7eaff;
            border-radius: 14px;
            padding: 16px 18px;
            margin-bottom: 22px;
            flex-wrap: wrap;
        }

        .info-strip .left-info {
            font-size: 15px;
            color: #3d3d3d;
        }

        .info-strip .left-info strong {
            color: #2f2757;
        }

        .badge {
            padding: 8px 14px;
            border-radius: 999px;
            font-size: 13px;
            font-weight: 700;
            background: #ebe8ff;
            color: #4b3dbf;
        }

        .section-head {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 14px;
            margin-bottom: 18px;
            flex-wrap: wrap;
        }

        .section-head h3 {
            font-size: 24px;
            color: #2f2757;
        }

        .report-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 18px;
            margin-bottom: 26px;
        }

        .report-card {
            background: #fafbff;
            border: 1px solid #ecefff;
            border-radius: 18px;
            padding: 22px 20px;
            box-shadow: 0 6px 14px rgba(70, 88, 150, 0.05);
            transition: 0.25s;
        }

        .report-card:hover {
            transform: translateY(-3px);
        }

        .report-card .label {
            font-size: 14px;
            color: #666;
            margin-bottom: 10px;
            font-weight: 600;
        }

        .report-card .value {
            font-size: 34px;
            font-weight: 700;
            color: #2f2757;
        }

        .table-box {
            overflow-x: auto;
            border: 1px solid #ecefff;
            border-radius: 16px;
            margin-top: 10px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 700px;
            background: #fff;
        }

        thead {
            background: #f4f5ff;
        }

        th {
            padding: 16px 14px;
            text-align: left;
            font-size: 14px;
            color: #2f2757;
            border-bottom: 1px solid #e6e8f5;
        }

        td {
            padding: 15px 14px;
            font-size: 14px;
            color: #333;
            border-bottom: 1px solid #f0f1f7;
        }

        tr:hover td {
            background: #fafbff;
        }

        .count-badge {
            display: inline-block;
            min-width: 60px;
            text-align: center;
            padding: 8px 14px;
            border-radius: 999px;
            background: #ece8ff;
            color: #4b3dbf;
            font-weight: 700;
        }

        .back-link {
            display: inline-block;
            margin-top: 24px;
            text-decoration: none;
            color: #4b3dbf;
            font-weight: 700;
            background: #ece8ff;
            padding: 12px 18px;
            border-radius: 10px;
            transition: 0.2s;
        }

        .back-link:hover {
            background: #dfd8ff;
        }

        @media (max-width: 768px) {
            body {
                padding: 14px;
            }

            .card-header h2 {
                font-size: 24px;
            }

            .section-head h3 {
                font-size: 20px;
            }

            .report-card .value {
                font-size: 28px;
            }
        }
    </style>
</head>
<body>

<div class="page-container">
    <div class="top-title">Online Examination Registration System</div>

    <div class="main-card">
        <div class="card-header">
            <h2>Registration Reports</h2>
            <p>View complete report summary of students, registrations, approvals, payments, and admit cards.</p>
        </div>

        <div class="content-area">

            <div class="info-strip">
                <div class="left-info">
                    Logged in as: <strong><?php echo htmlspecialchars($admin_name); ?></strong>
                </div>
                <div class="badge">Admin Report Panel</div>
            </div>

            <div class="section-head">
                <h3>Quick Report Summary</h3>
            </div>

            <div class="report-grid">
                <div class="report-card">
                    <div class="label">Total Students</div>
                    <div class="value"><?php echo $total_students; ?></div>
                </div>

                <div class="report-card">
                    <div class="label">Total Registrations</div>
                    <div class="value"><?php echo $total_registrations; ?></div>
                </div>

                <div class="report-card">
                    <div class="label">Approved Registrations</div>
                    <div class="value"><?php echo $total_approved; ?></div>
                </div>

                <div class="report-card">
                    <div class="label">Rejected Registrations</div>
                    <div class="value"><?php echo $total_rejected; ?></div>
                </div>

                <div class="report-card">
                    <div class="label">Pending Approvals</div>
                    <div class="value"><?php echo $total_pending; ?></div>
                </div>

                <div class="report-card">
                    <div class="label">Paid Registrations</div>
                    <div class="value"><?php echo $total_paid; ?></div>
                </div>

                <div class="report-card">
                    <div class="label">Eligible Students</div>
                    <div class="value"><?php echo $total_eligible; ?></div>
                </div>

                <div class="report-card">
                    <div class="label">Admit Cards Generated</div>
                    <div class="value"><?php echo $total_admit_cards; ?></div>
                </div>
            </div>

            <div class="section-head">
                <h3>Detailed Report Table</h3>
            </div>

            <div class="table-box">
                <table>
                    <thead>
                        <tr>
                            <th>Report Item</th>
                            <th>Count</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>Total Students</td>
                            <td><span class="count-badge"><?php echo $total_students; ?></span></td>
                        </tr>
                        <tr>
                            <td>Total Registrations</td>
                            <td><span class="count-badge"><?php echo $total_registrations; ?></span></td>
                        </tr>
                        <tr>
                            <td>Approved Registrations</td>
                            <td><span class="count-badge"><?php echo $total_approved; ?></span></td>
                        </tr>
                        <tr>
                            <td>Rejected Registrations</td>
                            <td><span class="count-badge"><?php echo $total_rejected; ?></span></td>
                        </tr>
                        <tr>
                            <td>Pending Approvals</td>
                            <td><span class="count-badge"><?php echo $total_pending; ?></span></td>
                        </tr>
                        <tr>
                            <td>Paid Registrations</td>
                            <td><span class="count-badge"><?php echo $total_paid; ?></span></td>
                        </tr>
                        <tr>
                            <td>Eligible Students</td>
                            <td><span class="count-badge"><?php echo $total_eligible; ?></span></td>
                        </tr>
                        <tr>
                            <td>Admit Cards Generated</td>
                            <td><span class="count-badge"><?php echo $total_admit_cards; ?></span></td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <a href="dashboard.php" class="back-link">← Back to Dashboard</a>
        </div>
    </div>
</div>

</body>
</html>