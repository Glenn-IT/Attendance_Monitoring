<?php
// Student Registration with QR Code Generation
require_once '../config/db.php';
require_once '../vendor/phpqrcode/qrlib.php';

$error = ''; // Initialize error variable

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'];
    $email = $_POST['email'];
    
    // Basic server-side validation
    if (empty($name) || empty($email)) {
        $error = 'Name and email are required!';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Invalid email format!';
    } else {
        // Generate unique QR code data (e.g., student email)
        $qrData = $email;
        $qrFile = '../assets/images/' . md5($qrData) . '.png';
        QRcode::png($qrData, $qrFile, QR_ECLEVEL_L, 4);

        // Insert student into database
        $stmt = $conn->prepare('INSERT INTO students (name, email, qr_code) VALUES (?, ?, ?)');
        $stmt->bind_param('sss', $name, $email, $qrFile);
        if ($stmt->execute()) {
            echo 'Registration successful!';
            echo '<br><img src="' . $qrFile . '" alt="QR Code">';
        } else {
            $error = 'Error: ' . $stmt->error;
        }
        $stmt->close();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Student Registration</title>
    <link rel="stylesheet" href="../assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="../assets/css/custom.css">
</head>
<body>
<div class="container mt-5">
    <h2>Student Registration</h2>
    <?php if (!empty($error)) echo '<div class="alert alert-danger">'.$error.'</div>'; ?>
    <form method="POST" id="regForm" onsubmit="return validateForm('regForm')">
        <div class="mb-3">
            <label for="name" class="form-label">Name</label>
            <input type="text" class="form-control" id="name" name="name" required>
        </div>
        <div class="mb-3">
            <label for="email" class="form-label">Email</label>
            <input type="email" class="form-control" id="email" name="email" required>
        </div>
        <button type="submit" class="btn btn-primary">Register</button>
    </form>
</div>
<script src="../includes/validation.js"></script>
</body>
</html>
