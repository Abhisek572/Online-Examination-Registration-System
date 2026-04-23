<?php
session_start();
include("../config/db.php");

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

$admin_name = $_SESSION['admin_name'] ?? "Admin";
$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $exam_name = $_POST['exam_name'];
    $description = $_POST['description'];

    $sql = "INSERT INTO exams (exam_name, description) VALUES ('$exam_name', '$description')";

    if (mysqli_query($conn, $sql)) {
        $message = "Exam added successfully";
    } else {
        $message = "Error: " . mysqli_error($conn);
    }
}

$exam_result = mysqli_query($conn, "SELECT * FROM exams ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Exams</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial;
        }

        body {
            background: #e7e7ec;
        }

        .container {
            display: flex;
            min-height: 100vh;
            padding: 15px;
        }

        /* Sidebar */
        .sidebar {
            width: 260px;
            background: #f5f5f7;
            border-radius: 20px;
            padding: 20px;
        }

        .sidebar h2 {
            font-size: 18px;
            margin-bottom: 20px;
        }

        .menu a {
            display: block;
            padding: 10px;
            margin-bottom: 5px;
            text-decoration: none;
            color: black;
            border-radius: 10px;
        }

        .menu a:hover,
        .menu a.active {
            background: #dcd2ff;
            font-weight: bold;
        }

        /* Main */
        .main {
            flex: 1;
            margin-left: 15px;
            background: #efeff2;
            border-radius: 20px;
            padding: 20px;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            background: #f7f7f9;
            padding: 15px;
            border-radius: 10px;
            margin-bottom: 20px;
        }

        .topbar-user {
            font-weight: bold;
        }

        /* Form Card */
        .card {
            background: white;
            padding: 25px;
            border-radius: 15px;
            margin-bottom: 25px;
            box-shadow: 0 3px 10px rgba(0,0,0,0.1);
        }

        .card h3 {
            margin-bottom: 15px;
        }

        input, textarea {
            width: 100%;
            padding: 10px;
            border-radius: 8px;
            border: 1px solid #ccc;
            margin-top: 5px;
        }

        textarea {
            resize: none;
        }

        button {
            margin-top: 15px;
            padding: 12px;
            width: 100%;
            border: none;
            background: #2d7ef7;
            color: white;
            border-radius: 10px;
            font-weight: bold;
            cursor: pointer;
        }

        button:hover {
            background: #1a5fd1;
        }

        /* Table */
        table {
            width: 100%;
            border-collapse: collapse;
        }

        th {
            background: #2d7ef7;
            color: white;
            padding: 10px;
        }

        td {
            padding: 10px;
            border-bottom: 1px solid #ddd;
        }

        tr:hover {
            background: #f2f2f2;
        }

        .message {
            margin-bottom: 10px;
            color: green;
            font-weight: bold;
        }
    </style>
</head>

<body>

<div class="container">

    <!-- Sidebar -->
    <div class="sidebar">
        <h2>OUTR - EXAM PAGE</h2>

        <div class="menu">
            <a href="dashboard.php">Dashboard</a>
            <a href="manage_exams.php" class="active">Manage Exams</a>
            <a href="manage_subjects.php">Manage Subjects</a>
            <a href="manage_schedule.php">Manage Schedule</a>
            <a href="manage_students.php">Manage Students</a>
            <a href="manage_advisors.php">Manage Advisors</a>
            <a href="logout.php">Logout</a>
        </div>
    </div>

    <!-- Main -->
    <div class="main">

        <!-- Topbar -->
        <div class="topbar">
            <div>Odisha University of Technology and Research</div>
            <div class="topbar-user"><?php echo $admin_name; ?> ●</div>
        </div>

        <!-- Message -->
        <?php if ($message != "") { ?>
            <div class="message"><?php echo $message; ?></div>
        <?php } ?>

        <!-- Add Exam -->
        <div class="card">
            <h3>Add New Exam</h3>

            <form method="POST">
                <label>Exam Name</label>
                <input type="text" name="exam_name" required>

                <label>Description</label>
                <textarea name="description" rows="3" required></textarea>

                <button type="submit">Add Exam</button>
            </form>
        </div>

        <!-- Exam List -->
        <div class="card">
            <h3>Exam List</h3>

            <table>
                <tr>
                    <th>ID</th>
                    <th>Exam Name</th>
                    <th>Description</th>
                </tr>

                <?php while ($row = mysqli_fetch_assoc($exam_result)) { ?>
                <tr>
                    <td><?php echo $row['id']; ?></td>
                    <td><?php echo $row['exam_name']; ?></td>
                    <td><?php echo $row['description']; ?></td>
                </tr>
                <?php } ?>

            </table>
        </div>

    </div>

</div>

</body>
</html>