<?php
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: admin.php");
    exit();
}

$conn = new mysqli("localhost", "root", "", "school_erp");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Handling student addition
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['add_student'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $class = $_POST['class'];
    $password = $_POST['password']; // Plain text password (Not secure)

    $sql = "INSERT INTO students (name, email, class, password) VALUES (?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssss", $name, $email, $class, $password);
    
    if ($stmt->execute()) {
        echo "<script>alert('Student added successfully');</script>";
    } else {
        echo "<script>alert('Error adding student');</script>";
    }
    $stmt->close();
}

// Logout logic
if (isset($_POST['logout'])) {
    session_destroy();
    header("Location: index.html");
    exit();
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Add Students</title>
    <style>
        body { font-family: 'Poppins', sans-serif; background: #f4f4f4; text-align: center; }
        .container { width: 40%; margin: 50px auto; background: white; padding: 20px; border-radius: 10px; box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.2); }
        input { width: 90%; padding: 10px; margin: 10px 0; border: 1px solid #ccc; border-radius: 5px; }
        button { background: #28a745; color: white; border: none; padding: 10px; cursor: pointer; border-radius: 5px; font-size: 16px; width: 100%; }
        button:hover { background: #218838; }
        .btn { background: blue; color: white; padding: 10px; width: 50%; margin: 10px 0; border: none; cursor: pointer; border-radius: 5px; }
        .logout-btn { background: red; }
        .logout-btn:hover { background: darkred; }
    </style>
</head>
<body>
    <div class="container">
        <h2>Admin Dashboard - Add Student</h2>
        <button class="btn" onclick="window.open('admin_teachers.php')">Add Teachers</button>
        <form action="" method="POST">
            <input type="text" name="name" placeholder="Student Name" required>
            <input type="email" name="email" placeholder="Student Email" required>
            <input type="text" name="class" placeholder="Class" required>
            <input type="password" name="password" placeholder="Password" required>
            <button type="submit" name="add_student">Add Student</button>
        </form>
        
        <!-- Logout Form -->
        <form action="" method="POST">
            <button type="submit" name="logout" class="btn logout-btn">Logout</button>
        </form>
    </div>
</body>
</html>
