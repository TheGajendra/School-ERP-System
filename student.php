<?php
session_start();
$conn = new mysqli("localhost", "root", "", "school_erp");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Redirect if not logged in
if (!isset($_SESSION['email'])) {
    header("Location: index.html");
    exit();
}

$email = $_SESSION['email'];

// Fetch student details
$stmt = $conn->prepare("SELECT id, name, class FROM students WHERE email = ?");
$stmt->bind_param("s", $email);
$stmt->execute();
$stmt->bind_result($student_id, $student_name, $student_class);
$stmt->fetch();
$stmt->close();

// Fetch attendance records
$total_days = 0;
$present_days = 0;

$att_stmt = $conn->prepare("SELECT COUNT(*) FROM attendance WHERE student_id = ?");
$att_stmt->bind_param("i", $student_id);
$att_stmt->execute();
$att_stmt->bind_result($total_days);
$att_stmt->fetch();
$att_stmt->close();

$pres_stmt = $conn->prepare("SELECT COUNT(*) FROM attendance WHERE student_id = ? AND status = 'Present'");
$pres_stmt->bind_param("i", $student_id);
$pres_stmt->execute();
$pres_stmt->bind_result($present_days);
$pres_stmt->fetch();
$pres_stmt->close();

// Calculate attendance percentage
$attendance_percentage = ($total_days > 0) ? ($present_days / $total_days) * 100 : 0;

// Fetch latest fee status without overriding old entries
$fee_stmt = $conn->prepare("SELECT fee_due_status FROM fees WHERE student_id = ? ORDER BY id DESC LIMIT 1");
$fee_stmt->bind_param("i", $student_id);
$fee_stmt->execute();
$fee_stmt->bind_result($fee_due_status);
$fee_stmt->fetch();
$fee_stmt->close();

// Logout logic
if (isset($_POST['logout'])) {
    session_destroy();
    header("Location: index.html");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Dashboard</title>
    <link rel="stylesheet" href="styles.css">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            margin: 0;
            padding: 0;
            background: #f4f4f4;
            text-align: center;
        }
        .dashboard {
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.2);
            display: inline-block;
            margin-top: 50px;
        }
        .logout-btn {
            background: red;
            color: white;
            border: none;
            padding: 10px 15px;
            cursor: pointer;
            border-radius: 5px;
            margin-top: 15px;
        }
        .logout-btn:hover {
            background: darkred;
        }
    </style>
</head>
<body>
<header>
        <nav>
            <div class="logo">School ERP</div>
            <ul>
                <li><a href="about.html">About</a></li>
                <li><a href="contact.html">Contact</a></li>
            </ul>
        </nav>
    </header>

    <div class="dashboard">
        <h2>Welcome, <?php echo htmlspecialchars($student_name); ?></h2>
        <p><strong>Class:</strong> <?php echo htmlspecialchars($student_class); ?></p>
        <p><strong>Attendance Percentage:</strong> <?php echo round($attendance_percentage, 2); ?>%</p>
        <p><strong>Fee Due Status:</strong> <?php echo htmlspecialchars($fee_due_status); ?></p>
        <form method="POST">
            <button type="submit" name="logout" class="logout-btn">Logout</button>
        </form>
    </div>

</body>
</html>

<?php $conn->close(); ?>
