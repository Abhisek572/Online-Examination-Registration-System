<?php
session_start();
include("../config/db.php");

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

$message = "";

// Add or Update subject schedule
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['save_schedule'])) {
    $subject_id = mysqli_real_escape_string($conn, $_POST['subject_id']);
    $exam_date = mysqli_real_escape_string($conn, $_POST['exam_date']);
    $exam_time = mysqli_real_escape_string($conn, $_POST['exam_time']);
    $venue = mysqli_real_escape_string($conn, $_POST['venue']);

    if ($subject_id != "" && $exam_date != "" && $exam_time != "" && $venue != "") {
        $update_sql = "UPDATE subjects 
                       SET exam_date='$exam_date', exam_time='$exam_time', venue='$venue'
                       WHERE id='$subject_id'";

        if (mysqli_query($conn, $update_sql)) {
            $message = "Subject schedule saved successfully";
        } else {
            $message = "Error: " . mysqli_error($conn);
        }
    } else {
        $message = "Please fill all fields";
    }
}

// Fetch exams for dropdown
$exam_result = mysqli_query($conn, "SELECT * FROM exams ORDER BY id DESC");

// Selected exam filter
$selected_exam_id = "";
if (isset($_GET['exam_id'])) {
    $selected_exam_id = mysqli_real_escape_string($conn, $_GET['exam_id']);
}

// Fetch subjects
if ($selected_exam_id != "") {
    $subject_result = mysqli_query($conn, "
        SELECT subjects.*, exams.exam_name
        FROM subjects
        JOIN exams ON subjects.exam_id = exams.id
        WHERE subjects.exam_id = '$selected_exam_id'
        ORDER BY subjects.id ASC
    ");
} else {
    $subject_result = mysqli_query($conn, "
        SELECT subjects.*, exams.exam_name
        FROM subjects
        JOIN exams ON subjects.exam_id = exams.id
        ORDER BY exams.id DESC, subjects.id ASC
    ");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Schedule</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #ececf3;
            margin: 0;
            padding: 20px;
        }

        .container {
            max-width: 1250px;
            margin: auto;
        }

        .page-title {
            font-size: 22px;
            font-weight: bold;
            margin-bottom: 20px;
            color: #222;
        }

        .card {
            background: #fff;
            border-radius: 14px;
            padding: 20px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.08);
            margin-bottom: 20px;
        }

        h2 {
            margin-top: 0;
            color: #2f2757;
        }

        .message {
            padding: 12px 14px;
            border-radius: 8px;
            margin-bottom: 15px;
            font-weight: bold;
            background: #e8f7e8;
            color: #1f6f1f;
        }

        .filter-form, .schedule-form {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 15px;
            align-items: end;
        }

        .filter-form {
            grid-template-columns: 2fr 1fr;
        }

        label {
            display: block;
            margin-bottom: 6px;
            font-weight: bold;
            color: #444;
        }

        select, input[type="date"], input[type="time"], input[type="text"] {
            width: 100%;
            padding: 11px 12px;
            border: 1px solid #ccc;
            border-radius: 8px;
            font-size: 14px;
        }

        button {
            padding: 12px 16px;
            background: #5b63f6;
            color: white;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-weight: bold;
        }

        button:hover {
            background: #4851e6;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            overflow: hidden;
            border-radius: 12px;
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
            vertical-align: middle;
        }

        tr:hover {
            background: #faf9ff;
        }

        .back-btn {
            display: inline-block;
            margin-top: 15px;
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

        @media (max-width: 900px) {
            .filter-form, .schedule-form {
                grid-template-columns: 1fr;
            }

            table {
                display: block;
                overflow-x: auto;
            }
        }
    </style>
</head>
<body>

<div class="container">
    <div class="page-title">Online Examination Registration System</div>

    <div class="card">
        <h2>Manage Subject-wise Exam Schedule</h2>

        <?php if ($message != "") { ?>
            <div class="message"><?php echo $message; ?></div>
        <?php } ?>

        <form method="GET" class="filter-form">
            <div>
                <label>Select Semester Exam</label>
                <select name="exam_id">
                    <option value="">-- All Exams --</option>
                    <?php while ($exam = mysqli_fetch_assoc($exam_result)) { ?>
                        <option value="<?php echo $exam['id']; ?>" <?php if ($selected_exam_id == $exam['id']) echo "selected"; ?>>
                            <?php echo $exam['exam_name']; ?>
                        </option>
                    <?php } ?>
                </select>
            </div>

            <div>
                <button type="submit">Load Subjects</button>
            </div>
        </form>
    </div>

    <div class="card">
        <h2>Set / Update Schedule</h2>

        <form method="POST" class="schedule-form">
            <div>
                <label>Select Subject</label>
                <select name="subject_id" required>
                    <option value="">-- Select Subject --</option>
                    <?php
                    $subject_dropdown = mysqli_query($conn, "
                        SELECT subjects.id, subjects.subject_name, exams.exam_name
                        FROM subjects
                        JOIN exams ON subjects.exam_id = exams.id
                        ORDER BY exams.id DESC, subjects.id ASC
                    ");
                    while ($sub = mysqli_fetch_assoc($subject_dropdown)) {
                    ?>
                        <option value="<?php echo $sub['id']; ?>">
                            <?php echo $sub['exam_name'] . " - " . $sub['subject_name']; ?>
                        </option>
                    <?php } ?>
                </select>
            </div>

            <div>
                <label>Exam Date</label>
                <input type="date" name="exam_date" required>
            </div>

            <div>
                <label>Exam Time</label>
                <input type="time" name="exam_time" required>
            </div>

            <div>
                <label>Venue</label>
                <input type="text" name="venue" placeholder="Enter venue" required>
            </div>

            <div>
                <button type="submit" name="save_schedule">Save Schedule</button>
            </div>
        </form>
    </div>

    <div class="card">
        <h2>Published Subject Schedules</h2>

        <table>
            <tr>
                <th>ID</th>
                <th>Semester Exam</th>
                <th>Subject</th>
                <th>Date</th>
                <th>Time</th>
                <th>Venue</th>
            </tr>

            <?php while ($row = mysqli_fetch_assoc($subject_result)) { ?>
                <tr>
                    <td><?php echo $row['id']; ?></td>
                    <td><?php echo $row['exam_name']; ?></td>
                    <td><?php echo $row['subject_name']; ?></td>
                    <td><?php echo $row['exam_date'] ? $row['exam_date'] : "Not set"; ?></td>
                    <td><?php echo $row['exam_time'] ? $row['exam_time'] : "Not set"; ?></td>
                    <td><?php echo $row['venue'] ? $row['venue'] : "Not set"; ?></td>
                </tr>
            <?php } ?>
        </table>

        <a href="dashboard.php" class="back-btn">← Back to Dashboard</a>
    </div>
</div>

</body>
</html>