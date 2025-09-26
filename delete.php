<?php
require 'db_connect.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id <= 0) die('Invalid ID.');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // perform delete
    $stmt = $conn->prepare("DELETE FROM students WHERE id = ?");
    $stmt->bind_param('i', $id);
    if ($stmt->execute()) {
        header('Location: select.php?msg=deleted');
        exit;
    } else {
        $error = 'Could not delete: ' . $stmt->error;
    }
} else {
    // fetch to show confirmation
    $s = $conn->prepare("SELECT first_name, last_name FROM students WHERE id = ?");
    $s->bind_param('i', $id);
    $s->execute();
    $res = $s->get_result();
    $student = $res->fetch_assoc();
    if (!$student) die('Student not found.');
}
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Delete Student</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-4">
  <h2>Delete Student</h2>

  <?php if (!empty($error)): ?>
    <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
  <?php endif; ?>

  <div class="card p-3 shadow-sm">
    <p>Are you sure you want to delete <strong><?= htmlspecialchars($student['first_name'] . ' ' . $student['last_name']) ?></strong>?</p>
    <form method="post">
      <button class="btn btn-danger">Yes, delete</button>
      <a href="select.php" class="btn btn-outline-secondary">Cancel</a>
    </form>
  </div>
</div>
</body>
</html>
