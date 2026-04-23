<?php
session_start();
include("../config/db.php");

if (!isset($_SESSION['student_id'])) {
    header("Location: login.php");
    exit();
}

$student_id = $_SESSION['student_id'];

$result = mysqli_query($conn, "
    SELECT e.exam_name, s.subject_name, s.exam_date, s.exam_time, s.venue
    FROM registrations r
    JOIN exams e ON r.exam_id = e.id
    JOIN subjects s ON s.exam_id = e.id
    WHERE r.student_id = '$student_id'
    ORDER BY s.exam_date ASC, s.exam_time ASC
");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Exam Schedule</title>
    <style>
        body {
            background: #ececf3;
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 20px;
        }

        .container {
            max-width: 1150px;
            margin: auto;
        }

        .title {
            font-size: 22px;
            font-weight: bold;
            color: #222;
            margin-bottom: 20px;
        }

        .card {
            background: #fff;
            padding: 22px;
            border-radius: 14px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.08);
        }

        h2 {
            color: #2f2757;
            margin-top: 0;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 16px;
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

        tr:hover {
            background: #faf9ff;
        }

        .back-btn {
            display: inline-block;
            margin-top: 18px;
            background: #d8d0ee;
            color: #3b2e6e;
            padding: 10px 16px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: bold;
        }

        .back-btn:hover {
            background: #cbbcf0;
        }
    </style>
</head>
<body>

<div class="container">
    <div class="title">Online Examination Registration System</div>

    <div class="card">
        <h2>Subject-wise Exam Schedule</h2>

        <table>
            <tr>
                <th>Semester Exam</th>
                <th>Subject Name</th>
                <th>Date</th>
                <th>Time</th>
                <th>Venue</th>
            </tr>

            <?php if (mysqli_num_rows($result) > 0) { ?>
                <?php while ($row = mysqli_fetch_assoc($result)) { ?>
                    <tr>
                        <td><?php echo $row['exam_name']; ?></td>
                        <td><?php echo $row['subject_name']; ?></td>
                        <td><?php echo $row['exam_date'] ? $row['exam_date'] : "Not published"; ?></td>
                        <td><?php echo $row['exam_time'] ? $row['exam_time'] : "Not published"; ?></td>
                        <td><?php echo $row['venue'] ? $row['venue'] : "Not published"; ?></td>
                    </tr>
                <?php } ?>
            <?php } else { ?>
                <tr>
                    <td colspan="5" style="text-align:center;">No schedule available</td>
                </tr>
            <?php } ?>
        </table>

        <a href="dashboard.php" class="back-btn">← Back to Dashboard</a>
    </div>
</div>

</body>
</html>