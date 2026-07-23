<?php
session_start();
include 'db.php';

// ✅ Allow only faculty
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'faculty') {
    echo "<script>alert('Access denied! Faculty login required.'); window.location='index.php';</script>";
    exit;
}

$user_id = $_SESSION['user_id'];

// ✅ Create table if not exists
$conn->query("
CREATE TABLE IF NOT EXISTS materials (
  id INT AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(255) NOT NULL,
  description TEXT,
  file_path VARCHAR(255),
  uploaded_by INT,
  uploaded_on TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (uploaded_by) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
");

// ✅ Handle Upload
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title']);
    $desc = trim($_POST['description']);
    $fileName = '';

    if (!empty($_FILES['file']['name'])) {
        $uploadDir = 'uploads/';
        if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);

        $fileName = time() . '_' . basename($_FILES['file']['name']);
        $targetPath = $uploadDir . $fileName;

        if (move_uploaded_file($_FILES['file']['tmp_name'], $targetPath)) {
            $stmt = $conn->prepare("INSERT INTO materials (title, description, file_path, uploaded_by) VALUES (?, ?, ?, ?)");
            $stmt->bind_param("sssi", $title, $desc, $fileName, $user_id);
            $stmt->execute();
            echo "<script>alert('Material uploaded successfully!'); window.location='view_materials.php';</script>";
            exit;
        } else {
            echo "<script>alert('File upload failed. Please try again.');</script>";
        }
    } else {
        echo "<script>alert('Please select a file to upload.');</script>";
    }
}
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
  <title>Upload Study Material</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
  <div class="container-fluid">
    <a class="navbar-brand" href="faculty_dashboard.php">Faculty Panel</a>
    <div class="navbar-nav">
      <a class="nav-link" href="faculty_dashboard.php">Dashboard</a>
      <a class="nav-link active" href="upload_material.php">Upload Material</a>
      <a class="nav-link" href="view_materials.php">View Materials</a>
      <a class="nav-link" href="logout.php">Logout</a>
    </div>
  </div>
</nav>

<div class="container mt-5">
  <div class="card shadow-lg border-0 rounded-4">
    <div class="card-header bg-primary text-white text-center">
      <h4>📤 Upload Study Material</h4>
    </div>
    <div class="card-body p-4">
      <form method="POST" enctype="multipart/form-data">
        <div class="mb-3">
          <label class="form-label">Title</label>
          <input type="text" name="title" class="form-control" required>
        </div>

        <div class="mb-3">
          <label class="form-label">Description</label>
          <textarea name="description" class="form-control" rows="3"></textarea>
        </div>

        <div class="mb-3">
          <label class="form-label">Upload File</label>
          <input type="file" name="file" class="form-control" accept=".pdf,.doc,.ppt,.pptx,.txt,.zip,.jpg,.png" required>
        </div>

        <div class="text-center">
          <button type="submit" class="btn btn-success px-4">Upload</button>
          <a href="view_materials.php" class="btn btn-secondary px-4">View Materials</a>
        </div>
      </form>
    </div>
  </div>
</div>

</body>
</html>
