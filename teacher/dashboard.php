<?php
session_start();
if (!isset($_SESSION['teacher_id'])) {
    header('Location: login.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Teacher Dashboard</title>
    <link rel="stylesheet" href="../assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="../assets/css/custom.css">
</head>
<body>
<div class="container mt-5">
    <h2>Welcome, Teacher!</h2>
    <a href="logout.php" class="btn btn-danger">Logout</a>
    <a href="../includes/profile.php" class="btn btn-info ms-2">Profile</a>
    <hr>
    <ul>
        <li><a href="#">Manage Events</a></li>
        <li><a href="#">Manage Announcements</a></li>
        <li><a href="#">Scan Attendance</a></li>
        <li><a href="#">View Attendance Records</a></li>
    </ul>
</div>
</body>
</html>
