<?php
// Run this ONCE to create the admin account, then delete this file for security.
require_once '../config/db.php';
$username = 'admin';
$password = 'admin';
$hash = password_hash($password, PASSWORD_DEFAULT);
$stmt = $conn->prepare('INSERT INTO admins (username, password) VALUES (?, ?)');
$stmt->bind_param('ss', $username, $hash);
if ($stmt->execute()) {
    echo 'Admin account created: username=admin, password=admin';
} else {
    echo 'Error: ' . $stmt->error;
}
$stmt->close();
