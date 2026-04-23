<?php
session_start();
include("../config/db.php");

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $reg_no = $_POST['reg_no'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM students WHERE reg_no='$reg_no' AND password='$password'";
    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) == 1) {
        $student = mysqli_fetch_assoc($result);
        $_SESSION['student_id'] = $student['id'];
        $_SESSION['student_name'] = $student['name'];
        header("Location: dashboard.php");
        exit();
    } else {
        $message = "Invalid Registration No or Password";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Student Login</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <h2>Online Examination Registration System</h2>
    <h3>Student Login</h3>

    <?php if ($message != "") echo "<p>$message</p>"; ?>

    <form method="POST">
        <label>Registration No:</label><br>
        <input type="text" name="reg_no" required><br><br>

        <label>Password:</label><br>
        <input type="password" name="password" required><br><br>

        <button type="submit">Login</button>
    </form>
</body>
</html>