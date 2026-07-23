<?php
session_start();
include 'db.php';

// Access check
if (!isset($_SESSION['role']) || !in_array($_SESSION['role'], ['admin', 'faculty'])) {
    header("Location: index.php");
    exit;
}

// Folder for uploaded files
$uploadDir = "uploads/";
if (!is_dir($uploadDir)) {
    mkdir($uploadDir, 0777, true);
}

// Add Course
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['action']) && $_POST['action'] === "add") {
    $title = trim($_POST['title']);
    $filename = "";

    // Handle file upload
    if (!empty($_FILES["file"]["name"])) {
        $filename = time() . "_" . basename($_FILES["file"]["name"]);
        $targetFile = $uploadDir . $filename;
        move_uploaded_file($_FILES["file"]["tmp_name"], $targetFile);
    }

    if ($title) {
        $stmt = $conn->prepare("INSERT INTO courses (title, file, created_by, created_at) VALUES (?, ?, ?, NOW())");
        $stmt->bind_param("ssi", $title, $filename, $_SESSION['user_id']);
        $stmt->execute();
        header("Location: manage_courses.php");
        exit;
    }
}

// Delete Course
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $res = $conn->query("SELECT file FROM courses WHERE id='$id'");
    $file = $res->fetch_assoc()['file'];
    if ($file && file_exists($uploadDir . $file)) {
        unlink($uploadDir . $file);
    }
    $conn->query("DELETE FROM courses WHERE id='$id'");
    header("Location: manage_courses.php");
    exit;
}

// Fetch all courses
$sql = "SELECT c.id, c.title, c.file, u.name AS creator, c.created_at
        FROM courses c
        LEFT JOIN users u ON c.created_by = u.id
        ORDER BY c.id DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <style>
    body {
      background: linear-gradient(120deg, #6a8defff, #e8f0ff);
      font-family: 'Segoe UI', sans-serif;
    }
    .navbar {
      background: #0d6efd;
    }
    .navbar-brand {
      font-weight: 600;
    }
    .nav-link {
      color: white !important;
      font-weight: 500;
      margin-right: 10px;
      transition: 0.3s;
    }
    .nav-link:hover {
      background-color: rgba(255,255,255,0.2);
      border-radius: 6px;
    }
    .card {
      transition: all 0.3s ease;
      border: none;
      border-radius: 15px;
      box-shadow: 0 4px 10px rgba(0,0,0,0.1);
    }
    .card:hover {
      transform: translateY(-5px);
      box-shadow: 0 6px 15px rgba(0,0,0,0.2);
    }
    .card i {
      font-size: 2rem;
      color: #0d6efd;
    }
  </style>
  <meta charset="UTF-8">
  <title>Manage Courses</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-4">
  <h2 class="mb-4 text-primary">Manage Courses</h2>

  <!-- Add Course Button -->
  <button class="btn btn-success mb-3" data-bs-toggle="modal" data-bs-target="#addModal">
    + Add Course
  </button>

  <!-- Course Table -->
  <table class="table table-bordered table-striped align-middle text-center">
    <thead class="table-primary">
      <tr>
        <th>ID</th>
        <th>Title</th>
        <th>File</th>
        <th>Created By</th>
        <th>Created At</th>
        <th>Action</th>
      </tr>
    </thead>
    <tbody>
      <?php while ($row = $result->fetch_assoc()): ?>
      <tr>
        <td><?= $row['id'] ?></td>
        <td><?= htmlspecialchars($row['title']) ?></td>
        <td>
          <?php if ($row['file']): ?>
            <a href="uploads/<?= htmlspecialchars($row['file']) ?>" target="_blank">Download</a>
          <?php else: ?>
            <span class="text-muted">No file</span>
          <?php endif; ?>
        </td>
        <td><?= htmlspecialchars($row['creator'] ?? '—') ?></td>
        <td><?= $row['created_at'] ?></td>
        <td>
          <a href="?delete=<?= $row['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete this course?')">Delete</a>
        </td>
      </tr>
      <?php endwhile; ?>
    </tbody>
  </table>

  <a href="admin_dashboard.php" class="btn btn-secondary mt-3">Back</a>
</div>

<!-- Add Course Modal -->
<div class="modal fade" id="addModal" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">
      <form method="post" enctype="multipart/form-data">
        <div class="modal-header">
          <h5 class="modal-title">Add Course</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <div class="mb-3">
            <label>Course Title</label>
            <input type="text" name="title" class="form-control" required>
          </div>
          <div class="mb-3">
            <label>Upload File (optional)</label>
            <input type="file" name="file" class="form-control">
          </div>
          <input type="hidden" name="action" value="add">
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
          <button type="submit" class="btn btn-success">Add</button>
        </div>
      </form>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
