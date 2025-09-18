<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header('Location: login.php');
    exit();
}
require_once '../config/db.php';
require_once '../vendor/phpqrcode/qrlib.php';

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$name = $email = '';

if ($id) {
    $stmt = $conn->prepare('SELECT name, email FROM students WHERE id = ?');
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $stmt->bind_result($name, $email);
    $stmt->fetch();
    $stmt->close();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $qrData = $email;
    $qrFile = '../assets/images/' . md5($qrData) . '.png';
    QRcode::png($qrData, $qrFile, QR_ECLEVEL_L, 4);
    if ($id) {
        $stmt = $conn->prepare('UPDATE students SET name=?, email=?, qr_code=? WHERE id=?');
        $stmt->bind_param('sssi', $name, $email, $qrFile, $id);
    } else {
        $stmt = $conn->prepare('INSERT INTO students (name, email, qr_code) VALUES (?, ?, ?)');
        $stmt->bind_param('sss', $name, $email, $qrFile);
    }
    if ($stmt->execute()) {
        header('Location: students.php');
        exit();
    } else {
        $error = 'Error: ' . $stmt->error;
    }
    $stmt->close();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?= $id ? 'Edit' : 'Add' ?> Student</title>
    <link rel="stylesheet" href="../assets/css/bootstrap.min.css">
</head>
<body>
<div class="container mt-5">
    <h2><?= $id ? 'Edit' : 'Add' ?> Student</h2>
    <?php if (!empty($error)) echo '<div class="alert alert-danger">'.$error.'</div>'; ?>
    <form method="POST">
        <div class="mb-3">
            <label for="name" class="form-label">Name</label>
            <input type="text" class="form-control" id="name" name="name" value="<?= htmlspecialchars($name) ?>" required>
        </div>
        <div class="mb-3">
            <label for="email" class="form-label">Email</label>
            <input type="email" class="form-control" id="email" name="email" value="<?= htmlspecialchars($email) ?>" required>
        </div>
        <button type="submit" class="btn btn-primary">Save</button>
        <a href="students.php" class="btn btn-secondary">Cancel</a>
    </form>
</div>
</body>
</html>
