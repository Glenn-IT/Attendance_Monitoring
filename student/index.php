<?php
require_once '../config/db.php';
$announcements = $conn->query('SELECT * FROM announcements ORDER BY date DESC LIMIT 5');
$events = $conn->query('SELECT * FROM events ORDER BY date DESC LIMIT 5');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Student Homepage</title>
    <link rel="stylesheet" href="../assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="../assets/css/custom.css">
</head>
<body>
<div class="container mt-5">
    <h2>Welcome to the Attendance Monitoring System</h2>
    <h4 class="mt-4">Announcements</h4>
    <ul class="list-group mb-4">
        <?php while($a = $announcements->fetch_assoc()): ?>
            <li class="list-group-item">
                <strong><?= htmlspecialchars($a['title']) ?></strong><br>
                <?= htmlspecialchars($a['description']) ?>
                <span class="badge bg-info float-end"><?= $a['date'] ?></span>
            </li>
        <?php endwhile; ?>
    </ul>
    <h4>Events & Activities</h4>
    <ul class="list-group">
        <?php while($e = $events->fetch_assoc()): ?>
            <li class="list-group-item">
                <strong><?= htmlspecialchars($e['title']) ?></strong><br>
                <?= htmlspecialchars($e['description']) ?>
                <span class="badge bg-primary float-end"><?= $e['date'] ?></span>
            </li>
        <?php endwhile; ?>
    </ul>
</div>
<script src="../includes/validation.js"></script>
</body>
</html>
