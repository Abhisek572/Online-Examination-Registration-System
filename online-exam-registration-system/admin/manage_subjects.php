<?php
session_start();
include("../config/db.php");

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

$admin_name = "Admin";
if (isset($_SESSION['admin_name']) && $_SESSION['admin_name'] != "") {
    $admin_name = $_SESSION['admin_name'];
} elseif (isset($_SESSION['username']) && $_SESSION['username'] != "") {
    $admin_name = $_SESSION['username'];
}

$message = "";
$message_type = "";

// Add subject
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $exam_id = $_POST['exam_id'];
    $subject_name = trim($_POST['subject_name']);

    if ($exam_id != "" && $subject_name != "") {
        $exam_id = mysqli_real_escape_string($conn, $exam_id);
        $subject_name = mysqli_real_escape_string($conn, $subject_name);

        $sql = "INSERT INTO subjects (exam_id, subject_name) VALUES ('$exam_id', '$subject_name')";
        if (mysqli_query($conn, $sql)) {
            $message = "Subject added successfully";
            $message_type = "success";
        } else {
            $message = "Error: " . mysqli_error($conn);
            $message_type = "error";
        }
    } else {
        $message = "Please select exam and enter subject name";
        $message_type = "warning";
    }
}

// Delete subject
if (isset($_GET['delete'])) {
    $id = mysqli_real_escape_string($conn, $_GET['delete']);

    $sql = "DELETE FROM subjects WHERE id='$id'";
    if (mysqli_query($conn, $sql)) {
        $message = "Subject deleted successfully";
        $message_type = "success";
    } else {
        $message = "Error deleting subject";
        $message_type = "error";
    }
}

// Fetch exams
$exam_result = mysqli_query($conn, "SELECT * FROM exams ORDER BY id DESC");

// Fetch subjects with exam names
$subject_result = mysqli_query($conn, "
    SELECT subjects.*, exams.exam_name
    FROM subjects
    JOIN exams ON subjects.exam_id = exams.id
    ORDER BY exams.id DESC, subjects.id ASC
");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Subjects</title>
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

        .page-title {
            font-size: 28px;
            color: #222;
            font-weight: 700;
            margin-bottom: 6px;
        }

        .page-subtitle {
            font-size: 15px;
            color: #666;
            margin-bottom: 18px;
        }

        .message {
            padding: 12px 14px;
            border-radius: 10px;
            font-size: 14px;
            margin-bottom: 18px;
            font-weight: 700;
        }

        .success {
            background: #e8f7ec;
            color: #1e7c34;
            border: 1px solid #ccefd5;
        }

        .error {
            background: #fde8e8;
            color: #b42318;
            border: 1px solid #f5c2c2;
        }

        .warning {
            background: #fff5d9;
            color: #a06a00;
            border: 1px solid #f2e2a8;
        }

        .form-card,
        .table-card {
            background: #ffffff;
            border-radius: 16px;
            padding: 22px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.06);
            margin-bottom: 18px;
        }

        .section-title {
            font-size: 20px;
            color: #2f2757;
            font-weight: 700;
            margin-bottom: 16px;
        }

        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 16px;
        }

        .form-group {
            margin-bottom: 14px;
        }

        .form-group label {
            display: block;
            font-size: 15px;
            font-weight: 700;
            color: #333;
            margin-bottom: 8px;
        }

        .form-group select,
        .form-group input {
            width: 100%;
            padding: 12px 14px;
            border: 1px solid #d4d4dc;
            border-radius: 12px;
            font-size: 15px;
            outline: none;
            background: #fafafa;
        }

        .form-group select:focus,
        .form-group input:focus {
            border-color: #8d76df;
            background: #fff;
        }

        .action-row {
            margin-top: 6px;
        }

        .primary-btn {
            border: none;
            background: #5b63f6;
            color: white;
            padding: 13px 22px;
            border-radius: 12px;
            font-size: 15px;
            font-weight: 700;
            cursor: pointer;
            transition: 0.2s;
        }

        .primary-btn:hover {
            background: #4750e6;
        }

        .table-wrapper {
            overflow-x: auto;
            border-radius: 14px;
            box-shadow: inset 0 0 0 1px #e3e3ea;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 800px;
        }

        th {
            background: #ece8ff;
            color: #2f2757;
            font-size: 15px;
            text-align: left;
            padding: 14px 12px;
            border-bottom: 1px solid #ddd;
        }

        td {
            padding: 14px 12px;
            border-bottom: 1px solid #eee;
            color: #333;
        }

        tr:hover td {
            background: #faf9ff;
        }

        .id-badge {
            display: inline-block;
            min-width: 34px;
            text-align: center;
            padding: 6px 10px;
            border-radius: 999px;
            background: #ded8f3;
            color: #3b2e6e;
            font-size: 13px;
            font-weight: 700;
        }

        .delete-btn {
            text-decoration: none;
            background: #fde8e8;
            color: #b42318;
            padding: 8px 12px;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 700;
            border: 1px solid #f5c2c2;
            display: inline-block;
        }

        .delete-btn:hover {
            background: #fad6d6;
        }

        .back-btn {
            display: inline-block;
            margin-top: 4px;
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

            .form-grid {
                grid-template-columns: 1fr;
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
            <li><a href="manage_exams.php">🗂 Manage Exams</a></li>
            <li><a href="manage_subjects.php" class="active">📚 Manage Subjects</a></li>
            <li><a href="manage_schedule.php">📅 Manage Schedule</a></li>
            <li><a href="manage_students.php">🎓 Manage Students</a></li>
            <li><a href="manage_advisors.php">👨‍🏫 Manage Advisors</a></li>
            <li><a href="verify_documents.php">📄 Verify Documents</a></li>
            <li><a href="registered_records.php">📝 Registered Records</a></li>
            <li><a href="generate_admit_card.php">🪪 Generate Admit Card</a></li>
            <li><a href="reports.php">📊 Reports</a></li>
            <li><a href="logout.php">↪ Logout</a></li>
        </ul>
    </div>

    <div class="main-content">
        <div class="topbar">
            <div class="topbar-title">Odisha University of Technology and Research</div>
            <div class="topbar-user">
                <?php echo htmlspecialchars($admin_name); ?> <span class="dot"></span>
                <div class="profile-icon">👤</div>
            </div>
        </div>

        <div class="content-box">
            <div class="page-title">Manage Subjects</div>
            <div class="page-subtitle">Add subjects under semester exams and manage the existing subject list.</div>

            <?php if ($message != "") { ?>
                <div class="message <?php echo $message_type; ?>">
                    <?php echo htmlspecialchars($message); ?>
                </div>
            <?php } ?>

            <div class="form-card">
                <div class="section-title">Add New Subject</div>

                <form method="POST">
                    <div class="form-grid">
                        <div class="form-group">
                            <label>Select Exam</label>
                            <select name="exam_id" required>
                                <option value="">-- Select Exam --</option>
                                <?php while($exam = mysqli_fetch_assoc($exam_result)) { ?>
                                    <option value="<?php echo $exam['id']; ?>">
                                        <?php echo htmlspecialchars($exam['exam_name']); ?>
                                    </option>
                                <?php } ?>
                            </select>
                        </div>

                        <div class="form-group">
                            <label>Subject Name</label>
                            <input type="text" name="subject_name" placeholder="Enter subject name" required>
                        </div>
                    </div>

                    <div class="action-row">
                        <button type="submit" class="primary-btn">Add Subject</button>
                    </div>
                </form>
            </div>

            <div class="table-card">
                <div class="section-title">Subject List</div>

                <div class="table-wrapper">
                    <table>
                        <tr>
                            <th>ID</th>
                            <th>Exam Name</th>
                            <th>Subject Name</th>
                            <th>Action</th>
                        </tr>

                        <?php if ($subject_result && mysqli_num_rows($subject_result) > 0) { ?>
                            <?php while($row = mysqli_fetch_assoc($subject_result)) { ?>
                            <tr>
                                <td><span class="id-badge"><?php echo htmlspecialchars($row['id']); ?></span></td>
                                <td><?php echo htmlspecialchars($row['exam_name']); ?></td>
                                <td><?php echo htmlspecialchars($row['subject_name']); ?></td>
                                <td>
                                    <a class="delete-btn" href="?delete=<?php echo $row['id']; ?>" onclick="return confirm('Delete this subject?')">Delete</a>
                                </td>
                            </tr>
                            <?php } ?>
                        <?php } else { ?>
                            <tr>
                                <td colspan="4" class="empty-state">No subjects found.</td>
                            </tr>
                        <?php } ?>
                    </table>
                </div>
            </div>

            <a href="dashboard.php" class="back-btn">← Back to Dashboard</a>
        </div>
    </div>
</div>

</body>
</html>