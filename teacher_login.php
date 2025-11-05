<?php
session_start();
$conn = new mysqli("localhost", "root", "", "school_erp");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $conn->real_escape_string($_POST['username']);
    $password = $_POST['password'];

    // Fetch teacher details from users table
    $stmt = $conn->prepare("SELECT id, username, password FROM users WHERE username = ? AND role = 'teacher'");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        $stmt->bind_result($id, $db_username, $db_password);
        $stmt->fetch();

        // Directly compare passwords (NO HASHING)
        if ($password === $db_password) {  
            $_SESSION['id'] = $id;
            $_SESSION['username'] = $db_username;
            $_SESSION['role'] = "teacher";
            header("Location: teacher.php");
            exit();
        } else {
            echo "<script>alert('Invalid Credentials'); window.location.href='teacher_login.php';</script>";
        }
    } else {
        echo "<script>alert('User not found'); window.location.href='teacher_login.php';</script>";
    }

    $stmt->close();
}
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Teacher Login</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f4f4f4; text-align: center; padding: 50px; }
        .login-container { background: white; padding: 20px; border-radius: 10px; display: inline-block; }
        input { padding: 10px; margin: 10px; width: 80%; }
        button { padding: 10px; background: #005792; color: white; border: none; }
    </style>
</head>
<body>
    <div class="login-container">
        <h2>Teacher Login</h2>
        <form method="POST">
            <input type="text" name="username" placeholder="Username" required><br>
            <input type="password" name="password" placeholder="Password" required><br>
            <button type="submit">Login</button>
        </form>
    </div>
</body>
</html>
