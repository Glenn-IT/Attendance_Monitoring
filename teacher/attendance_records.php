<?php
session_start();
if (!isset($_SESSION['teacher_id'])) {
    header('Location: login.php');
    exit();
}
require_once '../config/db.php';
$teacher_id = $_SESSION['teacher_id'];
$events = $conn->query("SELECT * FROM events WHERE created_by = $teacher_id ORDER BY date DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Attendance Records</title>
    <link rel="stylesheet" href="../assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="../assets/css/custom.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>
<div class="container mt-5">
    <h2>Attendance Records</h2>
    <form method="GET" class="mb-3">
        <label for="event_id">Select Event:</label>
        <select name="event_id" id="event_id" class="form-control" onchange="this.form.submit()">
            <option value="">-- Select Event --</option>
            <?php while($event = $events->fetch_assoc()): ?>
                <option value="<?= $event['id'] ?>" <?= (isset($_GET['event_id']) && $_GET['event_id'] == $event['id']) ? 'selected' : '' ?>><?= htmlspecialchars($event['title']) ?> (<?= $event['date'] ?>)</option>
            <?php endwhile; ?>
        </select>
    </form>
    <?php
    if (isset($_GET['event_id']) && $_GET['event_id']) {
        $event_id = intval($_GET['event_id']);
        $present = $conn->query("SELECT COUNT(*) as c FROM attendance WHERE event_id = $event_id AND status = 'present'")->fetch_assoc()['c'];
        $total = $conn->query("SELECT COUNT(*) as c FROM students")->fetch_assoc()['c'];
        $absent = $total - $present;
        $percent = $total > 0 ? round(($present/$total)*100,1) : 0;
        echo "<canvas id='attChart' width='400' height='200'></canvas>";
        echo "<div class='mt-2'><strong>Attendance Rate: $percent%</strong></div>";
        echo "<script>const ctx = document.getElementById('attChart').getContext('2d');new Chart(ctx,{type:'pie',data:{labels:['Present','Absent'],datasets:[{data:[$present,$absent],backgroundColor:['#28a745','#dc3545']}]} });</script>";
        // List students
        $res = $conn->query("SELECT s.name, s.email, IF(a.status='present','Present','Absent') as status FROM students s LEFT JOIN attendance a ON s.id=a.student_id AND a.event_id=$event_id");
        echo '<table class="table table-bordered mt-4"><thead><tr><th>Name</th><th>Email</th><th>Status</th></tr></thead><tbody>';
        while($row = $res->fetch_assoc()) {
            $color = $row['status']==='Present' ? 'success' : 'danger';
            echo "<tr><td>".htmlspecialchars($row['name'])."</td><td>".htmlspecialchars($row['email'])."</td><td><span class='badge bg-$color'>".$row['status']."</span></td></tr>";
        }
        echo '</tbody></table>';
    }
    ?>
    <a href="dashboard.php" class="btn btn-secondary mt-3">Back to Dashboard</a>
</div>
</body>
</html>
