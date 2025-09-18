<?php
// Run this ONCE to create an initial teacher user, then delete this file for security.
require_once '../config/db.php';
$name = 'Teacher One'; // Change as needed
$username = 'teacher1'; // Change as needed
$password = 'teacher123'; // Change as needed
$hash = password_hash($password, PASSWORD_DEFAULT);
$stmt = $conn->prepare('INSERT INTO teachers (name, username, password) VALUES (?, ?, ?)');
$stmt->bind_param('sss', $name, $username, $hash);
if ($stmt->execute()) {
    echo 'Teacher user created successfully!';
} else {
    echo 'Error: ' . $stmt->error;
}
$stmt->close();
