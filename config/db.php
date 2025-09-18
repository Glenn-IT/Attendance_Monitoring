<?php
// Database connection for Attendance Monitoring System
$host = 'localhost';
$db   = 'attendance_monitoring';
$user = 'root';
$pass = '';

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die('Connection failed: ' . $conn->connect_error);
}
?>
