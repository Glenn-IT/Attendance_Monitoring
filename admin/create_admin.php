<?php
// Run this ONCE to create an initial admin user, then delete this file for security.
require_once '../config/db.php';
$username = 'admin'; // Change as needed
$password = 'admin123'; // Change as needed
$hash = password_hash($password, PASSWORD_DEFAULT);
$stmt = $conn->prepare('INSERT INTO admins (username, password) VALUES (?, ?)');
$stmt->bind_param('ss', $username, $hash);
if ($stmt->execute()) {
    echo 'Admin user created successfully!';
} else {
    echo 'Error: ' . $stmt->error;
}
$stmt->close();
