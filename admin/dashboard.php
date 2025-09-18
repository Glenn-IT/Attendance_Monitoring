<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header('Location: login.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="../assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="../assets/css/custom.css">
</head>
<body>
<div class="container mt-5">
    <h2>Welcome, Admin!</h2>
    <a href="logout.php" class="btn btn-danger">Logout</a>
    <a href="../includes/profile.php" class="btn btn-info ms-2">Profile</a>
    <hr>
    <ul>
        <li><a href="#">Manage Students</a></li>
        <li><a href="#">Manage Teachers</a></li>
        <li><a href="#">Manage Events</a></li>
        <li><a href="#">Manage Announcements</a></li>
    </ul>
</div>
</body>
</html>
