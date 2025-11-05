<?php
session_start();

$conn = new mysqli("localhost", "root", "", "school_erp");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Create default admin if not exists
$default_admin_email = 'admin@school.com';
$default_admin_password = 'admin123'; // Plain text password
$conn->query("INSERT IGNORE INTO admins (email, password) VALUES ('$default_admin_email', '$default_admin_password')");

// Admin Login Logic
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['login'])) {
    $email = $_POST['email'];
    $password = $_POST['password'];
    
    $sql = "SELECT * FROM admins WHERE email = ? AND password = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ss", $email, $password);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows == 1) {
        $_SESSION['admin_logged_in'] = true;
        header("Location: admin_dashboard.php"); // Redirect to dashboard after login
        exit();
    } else {
        echo "<script>alert('Invalid credentials');</script>";
    }
    $stmt->close();
}
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - School ERP</title>
    <style>
        body { font-family: 'Poppins', sans-serif; background: #f4f4f4; text-align: center; }
        .login-container { width: 30%; margin: 100px auto; background: white; padding: 20px; border-radius: 10px; box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.2); }
        input { width: 90%; padding: 10px; margin: 10px 0; border: 1px solid #ccc; border-radius: 5px; }
        button { background: #ff6b6b; color: white; border: none; padding: 10px; cursor: pointer; border-radius: 5px; font-size: 16px; width: 100%; }
        button:hover { background: #e85a4f; }
    </style>
</head>
<body>
    <div class="login-container">
        <h2>Admin Login</h2>
        <form action="" method="POST">
            <input type="email" name="email" placeholder="Admin Email" required>
            <input type="password" name="password" placeholder="Password" required>
            <button type="submit" name="login">Login</button>
        </form>
    </div>
</body>
</html>
