<?php
// Export attendance records to PDF using FPDF (for teachers)
require_once '../config/db.php';
require_once '../vendor/fpdf/fpdf.php'; // Make sure FPDF is in vendor/fpdf

session_start();
if (!isset($_SESSION['teacher_id'])) exit('Unauthorized');

if (!isset($_GET['event_id'])) {
    die('Event ID required.');
}
$event_id = intval($_GET['event_id']);
$teacher_id = $_SESSION['teacher_id'];

// Get event info
$event = $conn->query("SELECT title, date FROM events WHERE id = $event_id AND created_by = $teacher_id")->fetch_assoc();
if (!$event) die('Event not found or not yours.');

// Get attendance data
$res = $conn->query("SELECT s.name, s.email, IF(a.status='present','Present','Absent') as status FROM students s LEFT JOIN attendance a ON s.id=a.student_id AND a.event_id=$event_id");

$pdf = new FPDF();
$pdf->AddPage();
$pdf->SetFont('Arial','B',16);
$pdf->Cell(0,10,'Attendance Report',0,1,'C');
$pdf->SetFont('Arial','',12);
$pdf->Cell(0,10,'Event: ' . $event['title'],0,1);
$pdf->Cell(0,10,'Date: ' . $event['date'],0,1);
$pdf->Ln(5);
$pdf->SetFont('Arial','B',12);
$pdf->Cell(60,10,'Name',1);
$pdf->Cell(70,10,'Email',1);
$pdf->Cell(40,10,'Status',1);
$pdf->Ln();
$pdf->SetFont('Arial','',12);
while ($r = $res->fetch_assoc()) {
    $pdf->Cell(60,10,$r['name'],1);
    $pdf->Cell(70,10,$r['email'],1);
    $pdf->Cell(40,10,$r['status'],1);
    $pdf->Ln();
}
$pdf->Output('D', 'attendance_event_'.$event_id.'.pdf');
exit;
