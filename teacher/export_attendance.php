<?php
// Export attendance records to Excel using PhpSpreadsheet (for teachers)
require_once '../config/db.php';
require_once '../vendor/autoload.php'; // Make sure PhpSpreadsheet is installed via Composer

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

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

$spreadsheet = new Spreadsheet();
$sheet = $spreadsheet->getActiveSheet();
$sheet->setCellValue('A1', 'Event: ' . $event['title']);
$sheet->setCellValue('B1', 'Date: ' . $event['date']);
$sheet->setCellValue('A2', 'Name');
$sheet->setCellValue('B2', 'Email');
$sheet->setCellValue('C2', 'Status');
$row = 3;
while ($r = $res->fetch_assoc()) {
    $sheet->setCellValue('A'.$row, $r['name']);
    $sheet->setCellValue('B'.$row, $r['email']);
    $sheet->setCellValue('C'.$row, $r['status']);
    $row++;
}

header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header('Content-Disposition: attachment;filename="attendance_event_'.$event_id.'.xlsx"');
header('Cache-Control: max-age=0');
$writer = new Xlsx($spreadsheet);
$writer->save('php://output');
exit;
