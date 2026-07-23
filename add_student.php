<?php
session_start();
include 'db.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
  header('Location: index.php');
  exit;
}

$message = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
  $roll_no = $_POST['roll_no'];
  $course = $_POST['course'];
  $semester = $_POST['semester'];

  $stmt = $conn->prepare("INSERT INTO students (roll_no, course, semester) VALUES (?, ?, ?)");
  $stmt->bind_param("sss", $roll_no, $course, $semester);

  if ($stmt->execute()) {
    $message = "✅ Student added successfully!";
  } else {
    $message = "❌ Error: " . $conn->error;
  }
  $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Add Student | Admin Panel</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
  <div class="container mt-5">
    <div class="card shadow p-4">
      <h3 class="text-center text-primary mb-4">Add New Student</h3>

      <?php if (!empty($message)): ?>
        <div class="alert alert-info text-center"><?= $message ?></div>
      <?php endif; ?>

      <form method="POST">
        <div class="mb-3">
          <label class="form-label">Roll Number</label>
          <input type="text" class="form-control" name="roll_no" required>
        </div>
        <div class="mb-3">
          <label class="form-label">Course</label>
          <input type="text" class="form-control" name="course" required>
        </div>
        <div class="mb-3">
          <label class="form-label">Semester</label>
          <input type="text" class="form-control" name="semester" required>
        </div>
        <button type="submit" class="btn btn-success w-100">Add Student</button>
      </form>

      <div class="text-center mt-3">
        <a href="admin_dashboard.php" class="btn btn-secondary">Back to Dashboard</a>
      </div>
    </div>
  </div>
</body>
</html>
