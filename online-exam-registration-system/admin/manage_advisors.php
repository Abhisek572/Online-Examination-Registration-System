<?php
session_start();
include("../config/db.php");

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

$message = "";
$message_type = "";

// DELETE
if (isset($_GET['delete'])) {
    $id = mysqli_real_escape_string($conn, $_GET['delete']);

    if (mysqli_query($conn, "DELETE FROM advisors WHERE id='$id'")) {
        $message = "Advisor deleted successfully.";
        $message_type = "success";
    } else {
        $message = "Error deleting advisor.";
        $message_type = "error";
    }
}

// ADD / UPDATE
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = mysqli_real_escape_string($conn, $_POST['id']);
    $name = mysqli_real_escape_string($conn, trim($_POST['name']));
    $email = mysqli_real_escape_string($conn, trim($_POST['email']));

    if ($id == "") {
        $check_email = mysqli_query($conn, "SELECT id FROM advisors WHERE email='$email'");
        if (mysqli_num_rows($check_email) > 0) {
            $message = "Advisor email already exists.";
            $message_type = "error";
        } else {
            $insert_sql = "INSERT INTO advisors (name, email, password)
                           VALUES ('$name', '$email', 'advisor123')";

            if (mysqli_query($conn, $insert_sql)) {
                $message = "Advisor added successfully.";
                $message_type = "success";
            } else {
                $message = "Error: " . mysqli_error($conn);
                $message_type = "error";
            }
        }
    } else {
        $check_email = mysqli_query($conn, "SELECT id FROM advisors WHERE email='$email' AND id!='{$id}'");
        if (mysqli_num_rows($check_email) > 0) {
            $message = "Advisor email already exists for another advisor.";
            $message_type = "error";
        } else {
            $update_sql = "UPDATE advisors SET name='$name', email='$email' WHERE id='$id'";

            if (mysqli_query($conn, $update_sql)) {
                $message = "Advisor updated successfully.";
                $message_type = "success";
            } else {
                $message = "Error: " . mysqli_error($conn);
                $message_type = "error";
            }
        }
    }
}

// EDIT FETCH
$edit = null;
if (isset($_GET['edit'])) {
    $id = mysqli_real_escape_string($conn, $_GET['edit']);
    $edit_result = mysqli_query($conn, "SELECT * FROM advisors WHERE id='$id'");
    $edit = mysqli_fetch_assoc($edit_result);
}

// FETCH ALL
$result = mysqli_query($conn, "SELECT * FROM advisors ORDER BY id ASC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Advisors</title>
    <style>
        * {
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            margin: 0;
            background: #ececf3;
            padding: 20px;
            color: #222;
        }

        .container {
            max-width: 1100px;
            margin: auto;
        }

        .page-title {
            font-size: 22px;
            font-weight: 700;
            margin-bottom: 18px;
        }

        .section-card {
            background: #fff;
            border-radius: 16px;
            padding: 22px;
            margin-bottom: 20px;
            box-shadow: 0 4px 14px rgba(0,0,0,0.08);
        }

        .section-heading {
            font-size: 28px;
            font-weight: 700;
            color: #2f2757;
            margin: 0 0 18px;
        }

        .sub-heading {
            font-size: 20px;
            font-weight: 700;
            color: #2f2757;
            margin: 0 0 18px;
        }

        .message {
            padding: 12px 16px;
            border-radius: 10px;
            margin-bottom: 18px;
            font-weight: 700;
        }

        .message.success {
            background: #e8f7e8;
            color: #1f6f1f;
            border: 1px solid #c8e9c8;
        }

        .message.error {
            background: #ffe7e7;
            color: #b3261e;
            border: 1px solid #f1b5b5;
        }

        .advisor-form {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 14px;
            align-items: end;
        }

        .form-group {
            display: flex;
            flex-direction: column;
        }

        label {
            font-size: 14px;
            font-weight: 700;
            margin-bottom: 7px;
            color: #444;
        }

        input {
            padding: 11px 12px;
            border: 1px solid #ccc;
            border-radius: 10px;
            font-size: 14px;
            outline: none;
            transition: 0.2s;
        }

        input:focus {
            border-color: #6f63ff;
            box-shadow: 0 0 0 3px rgba(111, 99, 255, 0.12);
        }

        .form-actions {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
            margin-top: 16px;
        }

        .btn {
            border: none;
            border-radius: 10px;
            padding: 12px 18px;
            font-size: 14px;
            font-weight: 700;
            cursor: pointer;
            text-decoration: none;
            transition: 0.2s;
            display: inline-block;
        }

        .btn-primary {
            background: #5b63f6;
            color: white;
        }

        .btn-primary:hover {
            background: #4851e6;
        }

        .btn-secondary {
            background: #d8d0ee;
            color: #3b2e6e;
        }

        .btn-secondary:hover {
            background: #cbbcf0;
        }

        .table-wrap {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 700px;
        }

        th {
            background: #ece8ff;
            color: #2f2757;
            padding: 13px 12px;
            text-align: left;
            font-size: 14px;
        }

        td {
            padding: 13px 12px;
            border-top: 1px solid #ececec;
            font-size: 14px;
            vertical-align: middle;
        }

        tr:hover td {
            background: #faf9ff;
        }

        .action-links a {
            text-decoration: none;
            font-weight: 700;
            margin-right: 10px;
        }

        .edit-link {
            color: #2563eb;
        }

        .delete-link {
            color: #dc2626;
        }

        .back-row {
            margin-top: 18px;
        }

        @media (max-width: 700px) {
            .advisor-form {
                grid-template-columns: 1fr;
            }

            .section-heading {
                font-size: 24px;
            }
        }
    </style>
</head>
<body>

<div class="container">
    <div class="page-title">Online Examination Registration System</div>

    <div class="section-card">
        <h2 class="section-heading">Manage Advisors</h2>

        <?php if ($message != "") { ?>
            <div class="message <?php echo $message_type; ?>">
                <?php echo $message; ?>
            </div>
        <?php } ?>

        <form method="POST">
            <input type="hidden" name="id" value="<?php echo $edit['id'] ?? ''; ?>">

            <div class="advisor-form">
                <div class="form-group">
                    <label>Advisor Name</label>
                    <input type="text" name="name" placeholder="Enter advisor name" value="<?php echo htmlspecialchars($edit['name'] ?? ''); ?>" required>
                </div>

                <div class="form-group">
                    <label>Email Address</label>
                    <input type="email" name="email" placeholder="Enter advisor email" value="<?php echo htmlspecialchars($edit['email'] ?? ''); ?>" required>
                </div>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">
                    <?php echo isset($edit['id']) ? 'Update Advisor' : 'Add Advisor'; ?>
                </button>

                <?php if (isset($edit['id'])) { ?>
                    <a href="manage_advisors.php" class="btn btn-secondary">Cancel Edit</a>
                <?php } ?>
            </div>
        </form>
    </div>

    <div class="section-card">
        <h3 class="sub-heading">Advisor List</h3>

        <div class="table-wrap">
            <table>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Action</th>
                </tr>

                <?php while ($row = mysqli_fetch_assoc($result)) { ?>
                    <tr>
                        <td><?php echo $row['id']; ?></td>
                        <td><?php echo htmlspecialchars($row['name']); ?></td>
                        <td><?php echo htmlspecialchars($row['email']); ?></td>
                        <td class="action-links">
                            <a class="edit-link" href="?edit=<?php echo $row['id']; ?>">Edit</a>
                            <a class="delete-link" href="?delete=<?php echo $row['id']; ?>" onclick="return confirm('Delete this advisor?')">Delete</a>
                        </td>
                    </tr>
                <?php } ?>
            </table>
        </div>

        <div class="back-row">
            <a href="dashboard.php" class="btn btn-secondary">← Back to Dashboard</a>
        </div>
    </div>
</div>

</body>
</html>