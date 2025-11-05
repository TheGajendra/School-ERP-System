<?php
session_start();
$conn = new mysqli("localhost", "root", "", "school_erp");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $conn->real_escape_string($_POST['email']);
    $password = $_POST['password'];

    // Fetch student details from students table
    $stmt = $conn->prepare("SELECT id, email, password FROM students WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        $stmt->bind_result($id, $db_email, $db_password);
        $stmt->fetch();

        // Compare plain text passwords directly (Not recommended for security reasons)
        if ($password === $db_password) {
            $_SESSION['id'] = $id;
            $_SESSION['email'] = $db_email;
            $_SESSION['role'] = "student";
            header("Location: student.php");
            exit();
        } else {
            echo "<script>alert('Invalid Credentials'); window.location.href='student_login.php';</script>";
        }
    } else {
        echo "<script>alert('User not found'); window.location.href='student_login.php';</script>";
    }

    $stmt->close();
}
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Student Login</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f4f4f4; text-align: center; padding: 50px; }
        .login-container { background: white; padding: 20px; border-radius: 10px; display: inline-block; }
        input { padding: 10px; margin: 10px; width: 80%; }
        button { padding: 10px; background: #009688; color: white; border: none; }
    </style>
</head>
<body>
    <div class="login-container">
        <h2>Student Login</h2>
        <form method="POST">
            <input type="email" name="email" placeholder="Email" required><br>
            <input type="password" name="password" placeholder="Password" required><br>
            <button type="submit">Login</button>
        </form>
    </div>
</body>
</html>
