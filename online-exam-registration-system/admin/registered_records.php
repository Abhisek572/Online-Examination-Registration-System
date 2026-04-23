<?php
session_start();
include("../config/db.php");

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

// fetch all registrations with details
$result = mysqli_query($conn, "
    SELECT registrations.*, students.name, students.reg_no, exams.exam_name
    FROM registrations
    JOIN students ON registrations.student_id = students.id
    JOIN exams ON registrations.exam_id = exams.id
    ORDER BY registrations.id DESC
");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registered Student Records</title>
    <style>
        * {
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            margin: 0;
            background: #ececf3;
            padding: 20px;
            color: #222;
        }

        .container {
            max-width: 1250px;
            margin: auto;
        }

        .page-title {
            font-size: 22px;
            font-weight: 700;
            margin-bottom: 18px;
        }

        .card {
            background: #ffffff;
            border-radius: 16px;
            padding: 22px;
            box-shadow: 0 4px 14px rgba(0,0,0,0.08);
        }

        .section-title {
            margin: 0 0 18px;
            font-size: 28px;
            font-weight: 700;
            color: #2f2757;
        }

        .table-wrapper {
            overflow-x: auto;
        }

        table {
            width: 100%;
            min-width: 950px;
            border-collapse: collapse;
            border-radius: 12px;
            overflow: hidden;
        }

        thead th {
            background: #ece8ff;
            color: #2f2757;
            padding: 14px 12px;
            text-align: left;
            font-size: 14px;
            font-weight: 700;
        }

        tbody td {
            padding: 14px 12px;
            border-top: 1px solid #ececec;
            font-size: 14px;
            vertical-align: middle;
        }

        tbody tr:hover td {
            background: #faf9ff;
        }

        .badge {
            display: inline-block;
            padding: 7px 12px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: 700;
            white-space: nowrap;
        }

        .status-green {
            background: #e6f7ea;
            color: #187a35;
        }

        .status-yellow {
            background: #fff7df;
            color: #9a6b00;
        }

        .status-red {
            background: #ffe7e7;
            color: #b3261e;
        }

        .status-blue {
            background: #e8f0ff;
            color: #1d4ed8;
        }

        .status-gray {
            background: #f1f1f1;
            color: #555;
        }

        .back-row {
            margin-top: 20px;
        }

        .back-btn {
            display: inline-block;
            padding: 12px 18px;
            background: #d8d0ee;
            color: #3b2e6e;
            text-decoration: none;
            border-radius: 10px;
            font-weight: 700;
            transition: 0.2s;
        }

        .back-btn:hover {
            background: #cbbcf0;
        }

        @media (max-width: 768px) {
            .section-title {
                font-size: 24px;
            }

            body {
                padding: 14px;
            }
        }
    </style>
</head>
<body>

<div class="container">
    <div class="page-title">Online Examination Registration System</div>

    <div class="card">
        <h2 class="section-title">Registered Student Records</h2>

        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>Reg ID</th>
                        <th>Student Name</th>
                        <th>Reg No</th>
                        <th>Exam</th>
                        <th>Status</th>
                        <th>Advisor Approval</th>
                        <th>Payment Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = mysqli_fetch_assoc($result)) { ?>
                        <tr>
                            <td><?php echo $row['id']; ?></td>
                            <td><?php echo htmlspecialchars($row['name']); ?></td>
                            <td><?php echo htmlspecialchars($row['reg_no']); ?></td>
                            <td><?php echo htmlspecialchars($row['exam_name']); ?></td>
                            <td>
                                <?php
                                $status = $row['status'];
                                $status_class = "status-gray";

                                if ($status == "Admit Card Generated") {
                                    $status_class = "status-green";
                                } elseif ($status == "Attendance Verified") {
                                    $status_class = "status-blue";
                                } elseif ($status == "Rejected due to Attendance") {
                                    $status_class = "status-red";
                                } elseif ($status == "Pending") {
                                    $status_class = "status-yellow";
                                }
                                ?>
                                <span class="badge <?php echo $status_class; ?>">
                                    <?php echo htmlspecialchars($status); ?>
                                </span>
                            </td>
                            <td>
                                <?php
                                $approval = $row['advisor_approval'];
                                $approval_class = "status-gray";

                                if ($approval == "Approved") {
                                    $approval_class = "status-green";
                                } elseif ($approval == "Pending") {
                                    $approval_class = "status-yellow";
                                } elseif ($approval == "Rejected") {
                                    $approval_class = "status-red";
                                }
                                ?>
                                <span class="badge <?php echo $approval_class; ?>">
                                    <?php echo htmlspecialchars($approval); ?>
                                </span>
                            </td>
                            <td>
                                <?php
                                $payment = $row['payment_status'];
                                $payment_class = "status-gray";

                                if ($payment == "Paid") {
                                    $payment_class = "status-green";
                                } elseif ($payment == "Pending") {
                                    $payment_class = "status-yellow";
                                } elseif ($payment == "Failed") {
                                    $payment_class = "status-red";
                                }
                                ?>
                                <span class="badge <?php echo $payment_class; ?>">
                                    <?php echo htmlspecialchars($payment); ?>
                                </span>
                            </td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>

        <div class="back-row">
            <a href="dashboard.php" class="back-btn">← Back to Dashboard</a>
        </div>
    </div>
</div>

</body>
</html>