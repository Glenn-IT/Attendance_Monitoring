<?php
session_start();
if (!isset($_SESSION['teacher_id'])) {
    header('Location: login.php');
    exit();
}
require_once '../config/db.php';
$teacher_id = $_SESSION['teacher_id'];

// Get today's events for this teacher
$today = date('Y-m-d');
$events = $conn->query("SELECT * FROM events WHERE created_by = $teacher_id AND date = '$today'");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Scan Attendance</title>
    <link rel="stylesheet" href="../assets/css/bootstrap.min.css">
    <script src="https://unpkg.com/html5-qrcode" type="text/javascript"></script>
</head>
<body>
<div class="container mt-5">
    <h2>Scan Student QR Code</h2>
    <form id="eventForm">
        <label for="event_id">Select Event:</label>
        <select id="event_id" class="form-control mb-3" required>
            <option value="">-- Select Event --</option>
            <?php while($event = $events->fetch_assoc()): ?>
                <option value="<?= $event['id'] ?>"><?= htmlspecialchars($event['title']) ?> (<?= $event['date'] ?>)</option>
            <?php endwhile; ?>
        </select>
    </form>
    <div id="reader" style="width:300px;"></div>
    <div id="result" class="mt-3"></div>
    <a href="dashboard.php" class="btn btn-secondary mt-3">Back to Dashboard</a>
</div>
<script>
let selectedEvent = '';
document.getElementById('event_id').addEventListener('change', function() {
    selectedEvent = this.value;
});
function onScanSuccess(decodedText, decodedResult) {
    if (!selectedEvent) {
        document.getElementById('result').innerHTML = '<div class="alert alert-warning">Please select an event first.</div>';
        return;
    }
    fetch('record_attendance.php', {
        method: 'POST',
        headers: {'Content-Type': 'application/x-www-form-urlencoded'},
        body: 'qr_data=' + encodeURIComponent(decodedText) + '&event_id=' + encodeURIComponent(selectedEvent)
    })
    .then(res => res.text())
    .then(data => {
        document.getElementById('result').innerHTML = data;
    });
}
let html5QrcodeScanner = new Html5QrcodeScanner(
    "reader", { fps: 10, qrbox: 250 });
html5QrcodeScanner.render(onScanSuccess);
</script>
</body>
</html>
