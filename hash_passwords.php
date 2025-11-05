<?php
$conn = new mysqli("localhost", "root", "", "school_erp");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get all users with plain text passwords
$result = $conn->query("SELECT id, password FROM users");

while ($row = $result->fetch_assoc()) {
    $hashed_password = password_hash($row['password'], PASSWORD_DEFAULT);
    $conn->query("UPDATE users SET password = '$hashed_password' WHERE id = " . $row['id']);
}

echo "Passwords updated successfully!";
$conn->close();
?>
