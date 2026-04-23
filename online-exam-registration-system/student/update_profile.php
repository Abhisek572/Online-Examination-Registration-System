<?php
session_start();
include("../config/db.php");

if (!isset($_SESSION['student_id'])) {
    header("Location: login.php");
    exit();
}

$student_id = $_SESSION['student_id'];
$message = "";
$message_type = "";

$sql = "SELECT * FROM students WHERE id='$student_id'";
$result = mysqli_query($conn, $sql);
$student = mysqli_fetch_assoc($result);

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $mobile = $_POST['mobile'];
    $semester = $_POST['semester'];

    $update_sql = "UPDATE students 
                   SET name='$name', email='$email', mobile='$mobile', semester='$semester'
                   WHERE id='$student_id'";

    if (mysqli_query($conn, $update_sql)) {
        $message = "Profile updated successfully.";
        $message_type = "success";
        $_SESSION['student_name'] = $name;

        $sql = "SELECT * FROM students WHERE id='$student_id'";
        $result = mysqli_query($conn, $sql);
        $student = mysqli_fetch_assoc($result);
    } else {
        $message = "Error: " . mysqli_error($conn);
        $message_type = "error";
    }
}

$student_name = isset($student['name']) ? $student['name'] : "Student";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Profile</title>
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
            padding: 24px;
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
            margin-bottom: 22px;
        }

        .form-card {
            background: #ffffff;
            border-radius: 16px;
            padding: 28px;
            max-width: 620px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.06);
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

        .form-group {
            margin-bottom: 18px;
        }

        .form-group label {
            display: block;
            font-size: 15px;
            font-weight: 700;
            color: #333;
            margin-bottom: 8px;
        }

        .form-group input {
            width: 100%;
            padding: 14px 14px;
            border: 1px solid #d4d4dc;
            border-radius: 12px;
            font-size: 15px;
            outline: none;
            transition: 0.2s;
            background: #fafafa;
        }

        .form-group input:focus {
            border-color: #8d76df;
            box-shadow: 0 0 0 3px rgba(141,118,223,0.15);
            background: #fff;
        }

        .action-row {
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
            margin-top: 10px;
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

        .secondary-btn {
            text-decoration: none;
            background: #ded8f3;
            color: #3b2e6e;
            padding: 13px 20px;
            border-radius: 12px;
            font-size: 15px;
            font-weight: 700;
            display: inline-block;
            transition: 0.2s;
        }

        .secondary-btn:hover {
            background: #d1c5ef;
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

            .form-card {
                padding: 18px;
            }

            .action-row {
                flex-direction: column;
            }

            .primary-btn,
            .secondary-btn {
                width: 100%;
                text-align: center;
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
            <li><a href="update_profile.php" class="active">👤 Update Profile</a></li>
            <li><a href="exam_schedule.php">📅 View Exam Schedule</a></li>
            <li><a href="register_exam.php">✅ Register for Exam</a></li>
            <li><a href="upload_documents.php">📄 Upload Documents</a></li>
            <li><a href="payment.php">💳 Make Payment</a></li>
            <li><a href="status.php">📝 View Registration Status</a></li>
            <li><a href="admit_card.php">⬇ Download Admit Card</a></li>
            <li><a href="receipt.php">🧾 Download Payment Receipt</a></li>
            <li><a href="logout.php">↪ Logout</a></li>
        </ul>
    </div>

    <div class="main-content">
        <div class="topbar">
            <div class="topbar-title">Odisha University of Technology and Research</div>
            <div class="topbar-user">
                <?php echo htmlspecialchars($student_name); ?> <span class="dot"></span>
                <div class="profile-icon">👤</div>
            </div>
        </div>

        <div class="content-box">
            <div class="page-title">Update Profile</div>
            <div class="page-subtitle">Edit your personal details and keep your student information updated.</div>

            <div class="form-card">
                <?php if ($message != "") { ?>
                    <div class="message <?php echo $message_type; ?>">
                        <?php echo htmlspecialchars($message); ?>
                    </div>
                <?php } ?>

                <form method="POST">
                    <div class="form-group">
                        <label>Name</label>
                        <input type="text" name="name" value="<?php echo htmlspecialchars($student['name']); ?>" required>
                    </div>

                    <div class="form-group">
                        <label>Email</label>
                        <input type="email" name="email" value="<?php echo htmlspecialchars($student['email']); ?>" required>
                    </div>

                    <div class="form-group">
                        <label>Mobile</label>
                        <input type="text" name="mobile" value="<?php echo htmlspecialchars($student['mobile']); ?>" required>
                    </div>

                    <div class="form-group">
                        <label>Semester</label>
                        <input type="number" name="semester" value="<?php echo htmlspecialchars($student['semester']); ?>" required>
                    </div>

                    <div class="action-row">
                        <button type="submit" class="primary-btn">Update Profile</button>
                        <a href="dashboard.php" class="secondary-btn">← Back to Dashboard</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

</body>
</html>