<?php
session_start();
require_once '../config/db.php';
$type = '';
$id = 0;
if (isset($_SESSION['admin_id'])) {
    $type = 'admin';
    $id = $_SESSION['admin_id'];
    $table = 'admins';
} elseif (isset($_SESSION['teacher_id'])) {
    $type = 'teacher';
    $id = $_SESSION['teacher_id'];
    $table = 'teachers';
} else {
    header('Location: ../admin/login.php');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $old = $_POST['old_password'];
    $new = $_POST['new_password'];
    $stmt = $conn->prepare("SELECT password FROM $table WHERE id = ?");
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $stmt->bind_result($hash);
    $stmt->fetch();
    $stmt->close();
    if (password_verify($old, $hash)) {
        $new_hash = password_hash($new, PASSWORD_DEFAULT);
        $stmt = $conn->prepare("UPDATE $table SET password = ? WHERE id = ?");
        $stmt->bind_param('si', $new_hash, $id);
        $stmt->execute();
        $msg = 'Password updated!';
    } else {
        $err = 'Old password incorrect.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Profile</title>
    <link rel="stylesheet" href="../assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="../assets/css/custom.css">
</head>
<body>
<div class="container mt-5">
    <h2>Profile Management</h2>
    <?php if (!empty($msg)) echo '<div class="alert alert-success">'.$msg.'</div>'; ?>
    <?php if (!empty($err)) echo '<div class="alert alert-danger">'.$err.'</div>'; ?>
    <form method="POST" id="profileForm" onsubmit="return validateForm('profileForm')">
        <div class="mb-3">
            <label class="form-label">Old Password</label>
            <input type="password" class="form-control" name="old_password" required>
        </div>
        <div class="mb-3">
            <label class="form-label">New Password</label>
            <input type="password" class="form-control" name="new_password" required minlength="6">
        </div>
        <button type="submit" class="btn btn-primary">Change Password</button>
        <a href="../admin/dashboard.php" class="btn btn-secondary">Back</a>
    </form>
</div>
<script src="../includes/validation.js"></script>
</body>
</html>
