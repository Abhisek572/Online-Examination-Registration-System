<?php
include("../config/db.php");

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $reg_no = $_POST['reg_no'];
    $email = $_POST['email'];
    $mobile = $_POST['mobile'];
    $semester = $_POST['semester'];
    $password = $_POST['password'];

    $sql = "INSERT INTO students (name, reg_no, email, mobile, semester, password)
            VALUES ('$name', '$reg_no', '$email', '$mobile', '$semester', '$password')";

    if (mysqli_query($conn, $sql)) {
        $message = "Registration successful";
    } else {
        $message = "Error: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Student Registration</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <h2>Online Examination Registration System</h2>
    <h3>Student Registration Form</h3>

    <?php if ($message != "") { echo "<p>$message</p>"; } ?>

    <form method="POST">
        <label>Name:</label><br>
        <input type="text" name="name" required><br><br>

        <label>Registration No:</label><br>
        <input type="text" name="reg_no" required><br><br>

        <label>Email:</label><br>
        <input type="email" name="email" required><br><br>

        <label>Mobile:</label><br>
        <input type="text" name="mobile" required><br><br>

        <label>Semester:</label><br>
        <input type="number" name="semester" required><br><br>

        <label>Password:</label><br>
        <input type="password" name="password" required><br><br>

        <button type="submit">Register</button>
    </form>
</body>
</html>