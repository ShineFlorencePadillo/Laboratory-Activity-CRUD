<?php
require 'db_connect.php';
$errors = [];

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id <= 0) {
    die('Invalid ID.');
}

// load existing
$stmt = $conn->prepare("SELECT * FROM students WHERE id = ?");
$stmt->bind_param('i', $id);
$stmt->execute();
$res = $stmt->get_result();
$student = $res->fetch_assoc();
if (!$student) {
    die('Student not found.');
}

// on submit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $first = trim($_POST['first_name'] ?? '');
    $last  = trim($_POST['last_name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $course= trim($_POST['course'] ?? '');
    $age   = trim($_POST['age'] ?? '');

    if ($first === '') $errors[] = 'First name is required.';
    if ($last === '')  $errors[] = 'Last name is required.';
    if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'A valid email is required.';
    if ($course === '') $errors[] = 'Course is required.';
    if ($age === '' || !filter_var($age, FILTER_VALIDATE_INT)) $errors[] = 'Age must be a number.';

    if (empty($errors)) {
        $u = $conn->prepare("UPDATE students SET first_name=?, last_name=?, email=?, course=?, age=? WHERE id=?");
        $u->bind_param('ssssii', $first, $last, $email, $course, $age, $id);
        if ($u->execute()) {
            header('Location: select.php?msg=updated');
            exit;
        } else {
            $errors[] = 'Database error: ' . $u->error;
        }
    }
}
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Edit Student</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-4">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Edit Student</h2>
    <a href="select.php" class="btn btn-secondary">Back to List</a>
  </div>

  <?php if (!empty($errors)): ?>
    <div class="alert alert-danger"><ul class="mb-0">
      <?php foreach ($errors as $e) echo '<li>'.htmlspecialchars($e).'</li>'; ?>
    </ul></div>
  <?php endif; ?>

  <div class="card shadow-sm p-3">
    <form method="post" class="needs-validation" novalidate>
      <div class="row g-3">
        <div class="col-md-6">
          <label class="form-label">First name</label>
          <input type="text" name="first_name" value="<?= htmlspecialchars($student['first_name']) ?>" class="form-control" required>
          <div class="invalid-feedback">First name is required.</div>
        </div>
        <div class="col-md-6">
          <label class="form-label">Last name</label>
          <input type="text" name="last_name" value="<?= htmlspecialchars($student['last_name']) ?>" class="form-control" required>
          <div class="invalid-feedback">Last name is required.</div>
        </div>
        <div class="col-md-6">
          <label class="form-label">Email</label>
          <input type="email" name="email" value="<?= htmlspecialchars($student['email']) ?>" class="form-control" required>
          <div class="invalid-feedback">A valid email is required.</div>
        </div>
        <div class="col-md-4">
          <label class="form-label">Course</label>
          <input type="text" name="course" value="<?= htmlspecialchars($student['course']) ?>" class="form-control" required>
          <div class="invalid-feedback">Course is required.</div>
        </div>
        <div class="col-md-2">
          <label class="form-label">Age</label>
          <input type="number" name="age" min="1" max="120" value="<?= htmlspecialchars($student['age']) ?>" class="form-control" required>
          <div class="invalid-feedback">Enter a valid age.</div>
        </div>
      </div>

      <div class="mt-3">
        <button class="btn btn-primary">Save changes</button>
        <a href="select.php" class="btn btn-outline-secondary">Cancel</a>
      </div>
    </form>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
(() => {
  'use strict';
  Array.from(document.querySelectorAll('.needs-validation')).forEach(form => {
    form.addEventListener('submit', event => {
      if (!form.checkValidity()) { event.preventDefault(); event.stopPropagation(); }
      form.classList.add('was-validated');
    }, false);
  });
})();
</script>
</body>
</html>
