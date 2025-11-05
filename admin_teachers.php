<?php
$conn = new mysqli("localhost", "root", "", "school_erp");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Handling teacher addition
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['add_teacher'])) {
    $username = $_POST['username'];
    $password = $_POST['password']; // Plain text password (Not secure)
    $role = "teacher";

    $sql = "INSERT INTO users (username, password, role) VALUES (?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sss", $username, $password, $role);
    
    if ($stmt->execute()) {
        echo "<script>alert('Teacher added successfully');</script>";
    } else {
        echo "<script>alert('Error adding teacher');</script>";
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
    <title>Admin Dashboard - Add Teachers</title>
    <style>
        body { font-family: 'Poppins', sans-serif; background: #f4f4f4; text-align: center; }
        .container { width: 40%; margin: 50px auto; background: white; padding: 20px; border-radius: 10px; box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.2); }
        input { width: 90%; padding: 10px; margin: 10px 0; border: 1px solid #ccc; border-radius: 5px; }
        button { background: #007bff; color: white; border: none; padding: 10px; cursor: pointer; border-radius: 5px; font-size: 16px; width: 100%; }
        button:hover { background: #0056b3; }
    </style>
</head>
<body>
    <div class="container">
        <h2>Admin Dashboard - Add Teacher</h2>
        <form action="" method="POST">
            <input type="text" name="username" placeholder="Teacher Username" required>
            <input type="password" name="password" placeholder="Password" required>
            <button type="submit" name="add_teacher">Add Teacher</button>
        </form>
    </div>
</body>
</html>
