<?php
session_start();
if (!isset($_SESSION['teacher_id'])) {
    header('Location: login.php');
    exit();
}
require_once '../config/db.php';
$teacher_id = $_SESSION['teacher_id'];

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$title = $description = $date = '';

if ($id) {
    $stmt = $conn->prepare('SELECT title, description, date FROM events WHERE id = ? AND created_by = ?');
    $stmt->bind_param('ii', $id, $teacher_id);
    $stmt->execute();
    $stmt->bind_result($title, $description, $date);
    $stmt->fetch();
    $stmt->close();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = $_POST['title'];
    $description = $_POST['description'];
    $date = $_POST['date'];
    if ($id) {
        $stmt = $conn->prepare('UPDATE events SET title=?, description=?, date=? WHERE id=? AND created_by=?');
        $stmt->bind_param('sssii', $title, $description, $date, $id, $teacher_id);
    } else {
        $stmt = $conn->prepare('INSERT INTO events (title, description, date, created_by) VALUES (?, ?, ?, ?)');
        $stmt->bind_param('sssi', $title, $description, $date, $teacher_id);
    }
    if ($stmt->execute()) {
        header('Location: events.php');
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
    <title><?= $id ? 'Edit' : 'Add' ?> Event</title>
    <link rel="stylesheet" href="../assets/css/bootstrap.min.css">
</head>
<body>
<div class="container mt-5">
    <h2><?= $id ? 'Edit' : 'Add' ?> Event</h2>
    <?php if (!empty($error)) echo '<div class="alert alert-danger">'.$error.'</div>'; ?>
    <form method="POST">
        <div class="mb-3">
            <label for="title" class="form-label">Title</label>
            <input type="text" class="form-control" id="title" name="title" value="<?= htmlspecialchars($title) ?>" required>
        </div>
        <div class="mb-3">
            <label for="description" class="form-label">Description</label>
            <textarea class="form-control" id="description" name="description" required><?= htmlspecialchars($description) ?></textarea>
        </div>
        <div class="mb-3">
            <label for="date" class="form-label">Date</label>
            <input type="date" class="form-control" id="date" name="date" value="<?= htmlspecialchars($date) ?>" required>
        </div>
        <button type="submit" class="btn btn-primary">Save</button>
        <a href="events.php" class="btn btn-secondary">Cancel</a>
    </form>
</div>
</body>
</html>
