<?php
require 'db_connect.php';
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // sanitize + trim
    $first = trim($_POST['first_name'] ?? '');
    $last  = trim($_POST['last_name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $course= trim($_POST['course'] ?? '');
    $age   = trim($_POST['age'] ?? '');

    // server-side validation
    if ($first === '') $errors[] = 'First name is required.';
    if ($last === '')  $errors[] = 'Last name is required.';
    if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'A valid email is required.';
    if ($course === '') $errors[] = 'Course is required.';
    if ($age === '' || !filter_var($age, FILTER_VALIDATE_INT)) $errors[] = 'Age must be a number.';

    if (empty($errors)) {
        $stmt = $conn->prepare("INSERT INTO students (first_name, last_name, email, course, age) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param('ssssi', $first, $last, $email, $course, $age);
        if ($stmt->execute()) {
            header('Location: select.php?msg=added');
            exit;
        } else {
            $errors[] = 'Database error: ' . $stmt->error;
        }
    }
}
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Add Student</title>
  <!-- Bootstrap 5 CDN -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-4">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Add Student</h2>
    <a href="select.php" class="btn btn-secondary">View Students</a>
  </div>

  <?php if (!empty($errors)): ?>
    <div class="alert alert-danger">
      <ul class="mb-0">
        <?php foreach($errors as $e) echo '<li>'.htmlspecialchars($e).'</li>'; ?>
      </ul>
    </div>
  <?php endif; ?>

  <div class="card shadow-sm p-3">
    <form method="post" class="needs-validation" novalidate>
      <div class="row g-3">
        <div class="col-md-6">
          <label class="form-label">First name</label>
          <input type="text" name="first_name" class="form-control" required>
          <div class="invalid-feedback">First name is required.</div>
        </div>
        <div class="col-md-6">
          <label class="form-label">Last name</label>
          <input type="text" name="last_name" class="form-control" required>
          <div class="invalid-feedback">Last name is required.</div>
        </div>
        <div class="col-md-6">
          <label class="form-label">Email</label>
          <input type="email" name="email" class="form-control" required>
          <div class="invalid-feedback">A valid email is required.</div>
        </div>
        <div class="col-md-4">
          <label class="form-label">Course</label>
          <input type="text" name="course" class="form-control" required>
          <div class="invalid-feedback">Course is required.</div>
        </div>
        <div class="col-md-2">
          <label class="form-label">Age</label>
          <input type="number" name="age" min="1" max="120" class="form-control" required>
          <div class="invalid-feedback">Enter a valid age.</div>
        </div>
      </div>

      <div class="mt-3">
        <button class="btn btn-primary">Add Student</button>
        <a href="select.php" class="btn btn-outline-secondary">Cancel</a>
      </div>
    </form>
  </div>
</div>

<!-- Bootstrap JS (for client validation) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
// Simple Bootstrap form validation
(() => {
  'use strict';
  const forms = document.querySelectorAll('.needs-validation');
  Array.from(forms).forEach(form => {
    form.addEventListener('submit', event => {
      if (!form.checkValidity()) {
        event.preventDefault();
        event.stopPropagation();
      }
      form.classList.add('was-validated');
    }, false);
  });
})();
</script>
</body>
</html>
