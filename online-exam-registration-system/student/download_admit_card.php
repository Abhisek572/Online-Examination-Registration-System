<?php
session_start();
include("../config/db.php");

if (!isset($_SESSION['student_id'])) {
    header("Location: login.php");
    exit();
}

require_once("../vendor/autoload.php");

use Dompdf\Dompdf;
use Dompdf\Options;

$student_id = $_SESSION['student_id'];

// Get latest admit card of logged-in student
$sql = "
SELECT 
    a.id AS admit_id,
    a.admit_card_no,
    a.issue_date,
    r.id AS registration_id,
    r.exam_id,
    s.name,
    s.reg_no,
    s.semester,
    e.exam_name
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

if (!$data) {
    die("No admit card generated yet.");
}

$exam_id = $data['exam_id'];

$subject_result = mysqli_query($conn, "
    SELECT subject_name, exam_date, exam_time, venue
    FROM subjects
    WHERE exam_id = '$exam_id'
    ORDER BY exam_date ASC, exam_time ASC
");

$html = '
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Admit Card</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            color: #222;
            margin: 20px;
        }

        .header {
            text-align: center;
            border-bottom: 2px solid #444;
            padding-bottom: 12px;
            margin-bottom: 22px;
        }

        .header h1 {
            margin: 0;
            font-size: 28px;
        }

        .header h2 {
            margin: 6px 0 0;
            font-size: 18px;
            font-weight: normal;
        }

        .info-table, .subject-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 22px;
        }

        .info-table td {
            padding: 10px;
            border: 1px solid #ccc;
            font-size: 14px;
        }

        .label {
            width: 30%;
            font-weight: bold;
            background: #f2f2f2;
        }

        .subject-table th, .subject-table td {
            border: 1px solid #ccc;
            padding: 10px;
            text-align: left;
            font-size: 14px;
        }

        .subject-table th {
            background: #e9e9e9;
        }

        .footer-note {
            margin-top: 20px;
            font-size: 13px;
            border-top: 1px solid #aaa;
            padding-top: 10px;
            line-height: 1.5;
        }
    </style>
</head>
<body>

<div class="header">
    <h1>ADMIT CARD</h1>
    <h2>Odisha University of Technology and Research</h2>
</div>

<table class="info-table">
    <tr>
        <td class="label">Student Name</td>
        <td>' . htmlspecialchars($data['name']) . '</td>
    </tr>
    <tr>
        <td class="label">Registration Number</td>
        <td>' . htmlspecialchars($data['reg_no']) . '</td>
    </tr>
    <tr>
        <td class="label">Semester</td>
        <td>' . htmlspecialchars($data['semester']) . '</td>
    </tr>
    <tr>
        <td class="label">Semester Exam</td>
        <td>' . htmlspecialchars($data['exam_name']) . '</td>
    </tr>
    <tr>
        <td class="label">Admit Card Number</td>
        <td>' . htmlspecialchars($data['admit_card_no']) . '</td>
    </tr>
    <tr>
        <td class="label">Issue Date</td>
        <td>' . htmlspecialchars($data['issue_date']) . '</td>
    </tr>
</table>

<h3>Subject-wise Examination Schedule</h3>

<table class="subject-table">
    <tr>
        <th>Subject Name</th>
        <th>Exam Date</th>
        <th>Exam Time</th>
        <th>Venue</th>
    </tr>';

if ($subject_result && mysqli_num_rows($subject_result) > 0) {
    while ($subject = mysqli_fetch_assoc($subject_result)) {
        $html .= '
        <tr>
            <td>' . htmlspecialchars($subject['subject_name']) . '</td>
            <td>' . htmlspecialchars($subject['exam_date']) . '</td>
            <td>' . htmlspecialchars($subject['exam_time']) . '</td>
            <td>' . htmlspecialchars($subject['venue']) . '</td>
        </tr>';
    }
} else {
    $html .= '
    <tr>
        <td colspan="4" style="text-align:center;">No subject schedule found.</td>
    </tr>';
}

$html .= '
</table>

<div class="footer-note">
    Student must carry this admit card during examination. Please verify all subject dates, times and venue before appearing in the examination.
</div>

</body>
</html>
';

$options = new Options();
$options->set('isRemoteEnabled', true);

$dompdf = new Dompdf($options);
$dompdf->loadHtml($html);
$dompdf->setPaper('A4', 'portrait');
$dompdf->render();

$filename = "Admit_Card_" . preg_replace('/[^A-Za-z0-9_\-]/', '_', $data['reg_no']) . ".pdf";
$dompdf->stream($filename, array("Attachment" => true));
exit();
?>