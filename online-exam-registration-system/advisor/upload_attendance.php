<?php
session_start();
include("../config/db.php");

if (!isset($_SESSION['advisor_id'])) {
    header("Location: login.php");
    exit();
}

$advisor_name = $_SESSION['advisor_name'] ?? "Advisor";

$message = "";
$message_type = "";
$updated_rows = [];
$not_found_rows = [];
$error_rows = [];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_FILES['attendance_file']) && $_FILES['attendance_file']['error'] == 0) {

        $file_name = $_FILES['attendance_file']['name'];
        $file_tmp  = $_FILES['attendance_file']['tmp_name'];
        $file_ext  = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));

        if (!in_array($file_ext, ['csv', 'txt'])) {
            $message = "Only CSV/TXT files allowed";
            $message_type = "warning";
        } else {

            $rows = array_map(function($line) {
                return str_getcsv($line);
            }, file($file_tmp));

            if (empty($rows)) {
                $message = "File is empty";
                $message_type = "warning";
            } else {

                $subjectRowIndex = -1;
                $dataHeaderIndex = -1;
                $subjectNames = [];

                foreach ($rows as $index => $row) {
                    if (($row[0] ?? "") == "Subject Name") {
                        $subjectRowIndex = $index;
                    }
                    if (($row[0] ?? "") == "Sno" && ($row[1] ?? "") == "Regd. No") {
                        $dataHeaderIndex = $index;
                    }
                }

                if ($subjectRowIndex == -1 || $dataHeaderIndex == -1) {
                    $message = "Invalid file format";
                    $message_type = "error";
                } else {

                    $subjectRow = $rows[$subjectRowIndex];
                    for ($i = 3; $i < count($subjectRow); $i++) {
                        if (!empty($subjectRow[$i])) {
                            $subjectNames[$i] = trim($subjectRow[$i]);
                        }
                    }

                    for ($r = $dataHeaderIndex + 1; $r < count($rows); $r++) {
                        $data = $rows[$r];
                        $reg_no = trim($data[1] ?? "");

                        if ($reg_no == "") {
                            continue;
                        }

                        $find = mysqli_query($conn, "
                            SELECT r.id, r.exam_id 
                            FROM registrations r 
                            JOIN students s ON r.student_id = s.id 
                            WHERE s.reg_no='$reg_no' 
                            ORDER BY r.id DESC LIMIT 1
                        ");

                        if (mysqli_num_rows($find) == 0) {
                            $not_found_rows[] = $reg_no;
                            continue;
                        }

                        $row = mysqli_fetch_assoc($find);
                        $registration_id = $row['id'];
                        $exam_id = $row['exam_id'];

                        $sub = mysqli_query($conn, "SELECT subject_name FROM subjects WHERE exam_id='$exam_id'");
                        $exam_subjects = [];
                        while ($s = mysqli_fetch_assoc($sub)) {
                            $exam_subjects[] = $s['subject_name'];
                        }

                        $shortage = [];

                        foreach ($exam_subjects as $db_subject) {
                            foreach ($subjectNames as $col => $file_subject) {
                                if (strcasecmp($db_subject, $file_subject) == 0) {
                                    $att = floatval($data[$col] ?? 0);
                                    if ($att < 75) {
                                        $shortage[] = $db_subject;
                                    }
                                }
                            }
                        }

                        if (empty($shortage)) {
                            $eligibility = "Eligible in all subjects";
                            $approval = "Approved";
                            $status = "Attendance Verified";
                        } else {
                            $eligibility = "Shortage in " . implode(", ", $shortage);
                            $approval = "Rejected";
                            $status = "Rejected due to Attendance";
                        }

                        mysqli_query($conn, "
                            UPDATE registrations 
                            SET eligibility_status='$eligibility',
                                advisor_approval='$approval',
                                status='$status'
                            WHERE id='$registration_id'
                        ");

                        $updated_rows[] = $reg_no;
                    }

                    $message = "Upload Successful";
                    $message_type = "success";
                }
            }
        }
    } else {
        $message = "Select a file first";
        $message_type = "warning";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Upload Attendance</title>
    <style>
        body {
            background: #e7e7ec;
            font-family: Arial, sans-serif;
            padding: 12px;
            margin: 0;
        }

        .container {
            padding: 20px;
        }

        .card {
            background: #fff;
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 15px;
        }

        .btn {
            background: #5b63f6;
            color: #fff;
            padding: 12px 20px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
        }

        .msg {
            padding: 10px;
            border-radius: 8px;
            margin-bottom: 10px;
            font-weight: bold;
        }

        .success {
            background: #e8f7ec;
            color: green;
        }

        .error {
            background: #fde8e8;
            color: red;
        }

        .warning {
            background: #fff5d9;
            color: #b36b00;
        }

        a {
            text-decoration: none;
            color: blue;
        }
    </style>
</head>
<body>

<div class="container">

    <h2>Upload Attendance Report</h2>

    <?php if ($message != "") { ?>
        <div class="msg <?php echo $message_type; ?>">
            <?php echo $message; ?>
        </div>
    <?php } ?>

    <div class="card">
        <form method="POST" enctype="multipart/form-data">
            <label>Select File:</label><br><br>
            <input type="file" name="attendance_file" required><br><br>
            <button type="submit" class="btn">Upload and Verify</button>
        </form>
    </div>

    <?php if (!empty($updated_rows)) { ?>
        <div class="card">
            <h3>Updated Students</h3>
            <?php foreach ($updated_rows as $r) { ?>
                <p><?php echo $r; ?></p>
            <?php } ?>
        </div>
    <?php } ?>

    <?php if (!empty($not_found_rows)) { ?>
        <div class="card">
            <h3>Not Found</h3>
            <?php foreach ($not_found_rows as $r) { ?>
                <p><?php echo $r; ?></p>
            <?php } ?>
        </div>
    <?php } ?>

    <?php if (!empty($error_rows)) { ?>
        <div class="card">
            <h3>Errors</h3>
            <?php foreach ($error_rows as $r) { ?>
                <p><?php echo $r; ?></p>
            <?php } ?>
        </div>
    <?php } ?>

    <a href="dashboard.php">← Back to Dashboard</a>

</div>

</body>
</html>