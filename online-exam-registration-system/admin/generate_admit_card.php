<?php
session_start();
include("../config/db.php");

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

$admin_name = $_SESSION['admin_name'] ?? "Admin";
$message = "";
$message_type = "";

// Generate admit card only once
if (isset($_GET['generate'])) {
    $registration_id = mysqli_real_escape_string($conn, $_GET['generate']);

    $check_sql = "
        SELECT r.id, r.advisor_approval, r.eligibility_status, r.status, s.name, s.reg_no, e.exam_name
        FROM registrations r
        JOIN students s ON r.student_id = s.id
        JOIN exams e ON r.exam_id = e.id
        WHERE r.id = '$registration_id'
        LIMIT 1
    ";
    $check_result = mysqli_query($conn, $check_sql);

    if ($check_result && mysqli_num_rows($check_result) > 0) {
        $row = mysqli_fetch_assoc($check_result);

        if ($row['advisor_approval'] != 'Approved' || strpos($row['eligibility_status'], 'Eligible') !== 0) {
            $message = "Admit card cannot be generated because the student is not approved.";
            $message_type = "error";
        } else {
            $exists_sql = "SELECT * FROM admit_cards WHERE registration_id = '$registration_id'";
            $exists_result = mysqli_query($conn, $exists_sql);

            if ($exists_result && mysqli_num_rows($exists_result) > 0) {
                $message = "Admit card already generated for this registration.";
                $message_type = "warning";
            } else {
                $admit_card_no = "ADMIT" . str_pad($registration_id, 5, "0", STR_PAD_LEFT);
                $issue_date = date("Y-m-d");

                $insert_sql = "
                    INSERT INTO admit_cards (registration_id, admit_card_no, issue_date)
                    VALUES ('$registration_id', '$admit_card_no', '$issue_date')
                ";

                if (mysqli_query($conn, $insert_sql)) {
                    mysqli_query($conn, "
                        UPDATE registrations
                        SET status = 'Admit Card Generated'
                        WHERE id = '$registration_id'
                    ");

                    $message = "Admit card generated successfully. Admit Card No: " . $admit_card_no;
                    $message_type = "success";
                } else {
                    $message = "Error generating admit card: " . mysqli_error($conn);
                    $message_type = "error";
                }
            }
        }
    } else {
        $message = "Registration record not found.";
        $message_type = "error";
    }
}

$sql = "
SELECT r.id, r.status, r.advisor_approval, r.eligibility_status,
       s.name, s.reg_no, e.exam_name
FROM registrations r
JOIN students s ON r.student_id = s.id
JOIN exams e ON r.exam_id = e.id
WHERE r.advisor_approval = 'Approved'
AND r.eligibility_status LIKE 'Eligible%'
ORDER BY r.id DESC
";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Generate Admit Card</title>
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
            margin-bottom: 20px;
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

        .message {
            padding: 14px 16px;
            border-radius: 12px;
            margin-bottom: 20px;
            font-size: 14px;
            font-weight: 700;
        }

        .message.success {
            background: #ecfdf3;
            color: #047857;
            border: 1px solid #bbf7d0;
        }

        .message.error {
            background: #fef2f2;
            color: #b91c1c;
            border: 1px solid #fecaca;
        }

        .message.warning {
            background: #fff7ed;
            color: #c2410c;
            border: 1px solid #fed7aa;
        }

        .section-head {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 14px;
            margin-bottom: 16px;
            flex-wrap: wrap;
        }

        .section-head h3 {
            font-size: 24px;
            color: #2f2757;
        }

        .summary-box {
            display: flex;
            gap: 14px;
            flex-wrap: wrap;
            margin-bottom: 22px;
        }

        .mini-card {
            flex: 1 1 180px;
            background: #fafbff;
            border: 1px solid #ecefff;
            border-radius: 16px;
            padding: 18px;
            min-width: 170px;
        }

        .mini-card .label {
            font-size: 13px;
            color: #666;
            margin-bottom: 8px;
        }

        .mini-card .value {
            font-size: 26px;
            font-weight: 700;
            color: #2f2757;
        }

        .table-box {
            overflow-x: auto;
            border: 1px solid #ecefff;
            border-radius: 16px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 1100px;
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
            vertical-align: middle;
        }

        tr:hover td {
            background: #fafbff;
        }

        .status-pill {
            display: inline-block;
            padding: 7px 12px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: 700;
        }

        .pill-approved {
            background: #ecfdf3;
            color: #047857;
        }

        .pill-eligible {
            background: #eff6ff;
            color: #1d4ed8;
        }

        .pill-generated {
            background: #ecfdf3;
            color: #047857;
        }

        .pill-pending {
            background: #fff7ed;
            color: #c2410c;
        }

        .action-btn {
            display: inline-block;
            text-decoration: none;
            background: linear-gradient(135deg, #6c63ff, #8679ff);
            color: white;
            padding: 10px 16px;
            border-radius: 10px;
            font-size: 13px;
            font-weight: 700;
            transition: 0.25s;
        }

        .action-btn:hover {
            transform: translateY(-1px);
            box-shadow: 0 8px 16px rgba(108, 99, 255, 0.18);
        }

        .done-text {
            color: #059669;
            font-weight: 700;
        }

        .back-link {
            display: inline-block;
            margin-top: 22px;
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

        .empty-row {
            text-align: center;
            color: #666;
            padding: 24px;
            font-weight: 600;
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

            .mini-card .value {
                font-size: 22px;
            }
        }
    </style>
</head>
<body>

<div class="page-container">
    <div class="top-title">Online Examination Registration System</div>

    <div class="main-card">
        <div class="card-header">
            <h2>Generate Admit Card</h2>
            <p>Generate admit cards only for approved and eligible students.</p>
        </div>

        <div class="content-area">

            <div class="info-strip">
                <div class="left-info">
                    Logged in as: <strong><?php echo htmlspecialchars($admin_name); ?></strong>
                </div>
                <div class="badge">Admin Panel</div>
            </div>

            <?php if ($message != "") { ?>
                <div class="message <?php echo $message_type; ?>">
                    <?php echo $message; ?>
                </div>
            <?php } ?>

            <?php
            $total_students = 0;
            $generated_count = 0;

            $count_sql = "
                SELECT r.status
                FROM registrations r
                WHERE r.advisor_approval = 'Approved'
                AND r.eligibility_status LIKE 'Eligible%'
            ";
            $count_result = mysqli_query($conn, $count_sql);

            if ($count_result) {
                while ($count_row = mysqli_fetch_assoc($count_result)) {
                    $total_students++;
                    if ($count_row['status'] == 'Admit Card Generated') {
                        $generated_count++;
                    }
                }
            }

            $pending_count = $total_students - $generated_count;
            ?>

            <div class="summary-box">
                <div class="mini-card">
                    <div class="label">Eligible Students</div>
                    <div class="value"><?php echo $total_students; ?></div>
                </div>

                <div class="mini-card">
                    <div class="label">Admit Cards Generated</div>
                    <div class="value"><?php echo $generated_count; ?></div>
                </div>

                <div class="mini-card">
                    <div class="label">Pending Generation</div>
                    <div class="value"><?php echo $pending_count; ?></div>
                </div>
            </div>

            <div class="section-head">
                <h3>Eligible Student List</h3>
            </div>

            <div class="table-box">
                <table>
                    <thead>
                        <tr>
                            <th>Reg ID</th>
                            <th>Student Name</th>
                            <th>Reg No</th>
                            <th>Semester Exam</th>
                            <th>Main Status</th>
                            <th>Advisor Approval</th>
                            <th>Eligibility Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($result && mysqli_num_rows($result) > 0) { ?>
                            <?php while($row = mysqli_fetch_assoc($result)) { ?>
                            <tr>
                                <td><?php echo $row['id']; ?></td>
                                <td><?php echo htmlspecialchars($row['name']); ?></td>
                                <td><?php echo htmlspecialchars($row['reg_no']); ?></td>
                                <td><?php echo htmlspecialchars($row['exam_name']); ?></td>
                                <td>
                                    <?php if ($row['status'] == 'Admit Card Generated') { ?>
                                        <span class="status-pill pill-generated">Admit Card Generated</span>
                                    <?php } else { ?>
                                        <span class="status-pill pill-pending"><?php echo htmlspecialchars($row['status']); ?></span>
                                    <?php } ?>
                                </td>
                                <td>
                                    <span class="status-pill pill-approved"><?php echo htmlspecialchars($row['advisor_approval']); ?></span>
                                </td>
                                <td>
                                    <span class="status-pill pill-eligible"><?php echo htmlspecialchars($row['eligibility_status']); ?></span>
                                </td>
                                <td>
                                    <?php if ($row['status'] == 'Admit Card Generated') { ?>
                                        <span class="done-text">Already Generated</span>
                                    <?php } else { ?>
                                        <a class="action-btn" href="?generate=<?php echo $row['id']; ?>" onclick="return confirm('Generate admit card for this student?')">
                                            Generate Admit Card
                                        </a>
                                    <?php } ?>
                                </td>
                            </tr>
                            <?php } ?>
                        <?php } else { ?>
                            <tr>
                                <td colspan="8" class="empty-row">No approved and eligible students found.</td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>

            <a href="dashboard.php" class="back-link">← Back to Dashboard</a>
        </div>
    </div>
</div>

</body>
</html>