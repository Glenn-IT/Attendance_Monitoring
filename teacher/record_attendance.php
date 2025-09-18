<?php
session_start();
if (!isset($_SESSION['teacher_id'])) exit('Unauthorized');
require_once '../config/db.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $qr_data = $_POST['qr_data'];
    $event_id = intval($_POST['event_id']);
    // Find student by QR data (email)
    $stmt = $conn->prepare('SELECT id FROM students WHERE email = ?');
    $stmt->bind_param('s', $qr_data);
    $stmt->execute();
    $stmt->bind_result($student_id);
    if ($stmt->fetch()) {
        $stmt->close();
        // Check if already marked
        $check = $conn->prepare('SELECT id FROM attendance WHERE student_id = ? AND event_id = ?');
        $check->bind_param('ii', $student_id, $event_id);
        $check->execute();
        $check->store_result();
        if ($check->num_rows > 0) {
            echo '<div class="alert alert-info">Attendance already recorded.</div>';
        } else {
            $check->close();
            $insert = $conn->prepare('INSERT INTO attendance (student_id, event_id, status) VALUES (?, ?, "present")');
            $insert->bind_param('ii', $student_id, $event_id);
            if ($insert->execute()) {
                echo '<div class="alert alert-success">Attendance recorded!</div>';
            } else {
                echo '<div class="alert alert-danger">Error saving attendance.</div>';
            }
            $insert->close();
        }
    } else {
        echo '<div class="alert alert-danger">Student not found.</div>';
    }
    $stmt->close();
}
