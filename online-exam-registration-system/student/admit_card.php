<?php
session_start();
include("../config/db.php");

if (!isset($_SESSION['student_id'])) {
    header("Location: login.php");
    exit();
}

$student_id = $_SESSION['student_id'];

$sql = "
SELECT 
    s.name, 
    s.reg_no, 
    s.semester, 
    e.exam_name, 
    a.admit_card_no, 
    a.issue_date,
    e.id AS exam_id
FROM admit_cards a
JOIN registrations r ON a.registration_id = r.id
JOIN students s ON r.student_id = s.id
JOIN exams e ON r.exam_id = e.id
WHERE r.student_id = '$student_id'
ORDER BY a.id DESC
LIMIT 1
";

$result = mysqli_query($conn, $sql);
$data = mysqli_fetch_assoc($result);

$subject_result = false;
if ($data) {
    $exam_id = $data['exam_id'];
    $subject_result = mysqli_query($conn, "
        SELECT subject_name, exam_date, exam_time, venue
        FROM subjects
        WHERE exam_id = '$exam_id'
        ORDER BY exam_date ASC, exam_time ASC
    ");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admit Card</title>
    <style>
        * {
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            margin: 0;
            padding: 20px;
            background: #ececf3;
        }

        .page-wrapper {
            max-width: 1100px;
            margin: auto;
        }

        .main-title {
            font-size: 22px;
            font-weight: bold;
            color: #222;
            margin-bottom: 12px;
        }

        .sub-title {
            font-size: 30px;
            font-weight: bold;
            color: #2f2757;
            margin-bottom: 20px;
        }

        .print-area {
            background: #fff;
            border-radius: 16px;
            padding: 25px;
            box-shadow: 0 4px 14px rgba(0,0,0,0.08);
            border: 2px solid #ddd6f7;
        }

        .header {
            text-align: center;
            border-bottom: 2px solid #ece8ff;
            padding-bottom: 14px;
            margin-bottom: 20px;
        }

        .header h1 {
            margin: 0;
            font-size: 30px;
            color: #2f2757;
        }

        .header h2 {
            margin: 8px 0 0;
            font-size: 18px;
            color: #444;
        }

        .info-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
            margin-bottom: 20px;
        }

        .info-box {
            background: #faf9ff;
            border: 1px solid #e8e3fb;
            border-radius: 12px;
            padding: 14px;
        }

        .label {
            font-size: 13px;
            font-weight: bold;
            color: #666;
            text-transform: uppercase;
            margin-bottom: 6px;
        }

        .value {
            font-size: 17px;
            font-weight: bold;
            color: #222;
        }

        .section-title {
            margin: 15px 0 12px;
            font-size: 22px;
            font-weight: bold;
            color: #2f2757;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
        }

        th {
            background: #ece8ff;
            color: #2f2757;
            padding: 12px;
            text-align: left;
        }

        td {
            padding: 12px;
            border-top: 1px solid #eee;
        }

        .note-box {
            margin-top: 18px;
            background: #f5f7ff;
            border-left: 5px solid #5b63f6;
            padding: 14px 16px;
            border-radius: 8px;
            color: #444;
            line-height: 1.6;
        }

        .action-row {
            margin-top: 18px;
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
        }

        .btn {
            border: none;
            padding: 12px 18px;
            border-radius: 8px;
            font-weight: bold;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
        }

        .btn-back {
            background: #d8d0ee;
            color: #3b2e6e;
        }

        .btn-download {
            background: #007bff;
            color: white;
        }

        .btn-download:hover {
            background: #0056b3;
        }

        @media print {
            body {
                background: white;
                padding: 0;
                margin: 0;
            }

            body * {
                visibility: hidden;
            }

            .print-area, .print-area * {
                visibility: visible;
            }

            .print-area {
                position: absolute;
                left: 0;
                top: 0;
                width: 100%;
                box-shadow: none;
                border: 1px solid #000;
                border-radius: 0;
            }

            .action-row, .main-title, .sub-title {
                display: none !important;
            }
        }
    </style>
</head>
<body>

<div class="page-wrapper">
    <div class="main-title">Online Examination Registration System</div>
    <div class="sub-title">Your Admit Card</div>

    <?php if ($data) { ?>
        <div class="print-area">
            <div class="header">
                <h1>ADMIT CARD</h1>
                <h2>Odisha University of Technology and Research</h2>
            </div>

            <div class="info-grid">
                <div class="info-box">
                    <div class="label">Student Name</div>
                    <div class="value"><?php echo htmlspecialchars($data['name']); ?></div>
                </div>

                <div class="info-box">
                    <div class="label">Registration Number</div>
                    <div class="value"><?php echo htmlspecialchars($data['reg_no']); ?></div>
                </div>

                <div class="info-box">
                    <div class="label">Semester</div>
                    <div class="value"><?php echo htmlspecialchars($data['semester']); ?></div>
                </div>

                <div class="info-box">
                    <div class="label">Semester Exam</div>
                    <div class="value"><?php echo htmlspecialchars($data['exam_name']); ?></div>
                </div>

                <div class="info-box">
                    <div class="label">Admit Card Number</div>
                    <div class="value"><?php echo htmlspecialchars($data['admit_card_no']); ?></div>
                </div>

                <div class="info-box">
                    <div class="label">Issue Date</div>
                    <div class="value"><?php echo htmlspecialchars($data['issue_date']); ?></div>
                </div>
            </div>

            <div class="section-title">Subject-wise Examination Schedule</div>

            <table>
                <tr>
                    <th>Subject Name</th>
                    <th>Exam Date</th>
                    <th>Exam Time</th>
                    <th>Venue</th>
                </tr>

                <?php if ($subject_result && mysqli_num_rows($subject_result) > 0) { ?>
                    <?php while ($subject = mysqli_fetch_assoc($subject_result)) { ?>
                        <tr>
                            <td><?php echo htmlspecialchars($subject['subject_name']); ?></td>
                            <td><?php echo $subject['exam_date'] ? htmlspecialchars($subject['exam_date']) : "Not set"; ?></td>
                            <td><?php echo $subject['exam_time'] ? htmlspecialchars($subject['exam_time']) : "Not set"; ?></td>
                            <td><?php echo $subject['venue'] ? htmlspecialchars($subject['venue']) : "Not set"; ?></td>
                        </tr>
                    <?php } ?>
                <?php } else { ?>
                    <tr>
                        <td colspan="4" style="text-align:center;">No subject schedule found</td>
                    </tr>
                <?php } ?>
            </table>

            <div class="note-box">
                Student must carry this admit card during the examination. Please check all subject dates, times and venue carefully before appearing.
            </div>
        </div>

        <div class="action-row">
            <a href="dashboard.php" class="btn btn-back">← Back to Dashboard</a>
            <button onclick="window.print()" class="btn btn-download">Download PDF</button>
        </div>
    <?php } else { ?>
        <div class="print-area">
            <div style="font-size:16px; color:#555;">No admit card generated yet.</div>
        </div>

        <div class="action-row">
            <a href="dashboard.php" class="btn btn-back">← Back to Dashboard</a>
        </div>
    <?php } ?>
</div>

</body>
</html>