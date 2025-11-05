<?php
session_start();
if (!isset($_SESSION['username']) || $_SESSION['role'] !== 'teacher') {
    header("Location: login.html");
    exit();
}

$conn = new mysqli("localhost", "root", "", "school_erp");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Fetch all students
$students = $conn->query("SELECT * FROM students");

// Handle logout
if (isset($_POST['logout'])) {
    session_destroy();
    header("Location: index.html");
    exit();
}

// Handle attendance & fee updates
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['student_id'])) {
    $student_id = intval($_POST['student_id']); // Sanitize ID

    if (isset($_POST['attendance'])) {
        $status = $_POST['attendance'];
        $date = date("Y-m-d");

        // Use prepared statements to prevent SQL injection
        $stmt = $conn->prepare("INSERT INTO attendance (student_id, date, status) VALUES (?, ?, ?) ON DUPLICATE KEY UPDATE status = VALUES(status)");
        $stmt->bind_param("iss", $student_id, $date, $status);
        $stmt->execute();
        $stmt->close();
    }

    if (isset($_POST['fee_status'])) {
        $fee_status = $_POST['fee_status'];

        // Use prepared statements to prevent SQL injection
        $stmt = $conn->prepare("INSERT INTO fees (student_id, fee_due_status) VALUES (?, ?) ON DUPLICATE KEY UPDATE fee_due_status = VALUES(fee_due_status)");
        $stmt->bind_param("is", $student_id, $fee_status);
        $stmt->execute();
        $stmt->close();
    }

    echo "<script>alert('Updated Successfully'); window.location.href='teacher.php';</script>";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Teacher Dashboard</title>
    <link rel="stylesheet" href="styles.css">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            margin: 0;
            padding: 0;
            background: #f4f4f4;
        }
        .header {
            background: #005792;
            color: white;
            padding: 15px;
            text-align: center;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .header h2 {
            margin: 0;
        }
        .logout-btn {
            background: #dc3545;
            color: white;
            border: none;
            padding: 10px;
            cursor: pointer;
            border-radius: 5px;
            font-size: 14px;
        }
        .container {
            width: 80%;
            margin: auto;
            padding: 20px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.1);
        }
        th, td {
            padding: 12px;
            text-align: center;
            border-bottom: 1px solid #ddd;
        }
        th {
            background: #005792;
            color: white;
        }
        .btn {
            padding: 8px 12px;
            border: none;
            cursor: pointer;
            font-size: 14px;
            border-radius: 5px;
        }
        .btn-present {
            background: #28a745;
            color: white;
        }
        .btn-absent {
            background: #dc3545;
            color: white;
        }
        .btn-paid {
            background: #007bff;
            color: white;
        }
        .btn-due {
            background: #ffc107;
            color: black;
        }
    </style>
</head>
<body>

<div class="header">
<header>
        <nav>
            <div class="logo">School ERP</div>
            <ul>
                <li><a href="about.html">About</a></li>
                <li><a href="contact.html">Contact</a></li>
            </ul>
        </nav>
    </header>
    <form method="POST">
        <button type="submit" name="logout" class="logout-btn">Logout</button>
    </form>
</div>

<div class="container">
    <h2>Manage Students</h2>
    <table>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Email</th>
            <th>Class</th>
            <th>Attendance</th>
            <th>Fee Status</th>
        </tr>
        <?php while ($row = $students->fetch_assoc()) { ?>
        <tr>
            <td><?php echo htmlspecialchars($row['id']); ?></td>
            <td><?php echo htmlspecialchars($row['name']); ?></td>
            <td><?php echo htmlspecialchars($row['email']); ?></td>
            <td><?php echo htmlspecialchars($row['class']); ?></td>
            <td>
                <form method="POST">
                    <input type="hidden" name="student_id" value="<?php echo $row['id']; ?>">
                    <button type="submit" name="attendance" value="Present" class="btn btn-present">Present</button>
                    <button type="submit" name="attendance" value="Absent" class="btn btn-absent">Absent</button>
                </form>
            </td>
            <td>
                <form method="POST">
                    <input type="hidden" name="student_id" value="<?php echo $row['id']; ?>">
                    <button type="submit" name="fee_status" value="Paid" class="btn btn-paid">Paid</button>
                    <button type="submit" name="fee_status" value="Due" class="btn btn-due">Due</button>
                </form>
            </td>
        </tr>
        <?php } ?>
    </table>
</div>

</body>
</html>
