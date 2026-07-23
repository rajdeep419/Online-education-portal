<?php
include 'db.php';
session_start();

// --- Upload Notice ---
if (isset($_POST['upload_notice'])) {
    $title = $_POST['title'];
    $description = $_POST['description'];

    // Handle file upload
    $fileName = '';
    if (isset($_FILES['notice_file']) && $_FILES['notice_file']['error'] == 0) {
        $targetDir = "uploads/notices/";
        if (!is_dir($targetDir)) {
            mkdir($targetDir, 0777, true);
        }
        $fileName = basename($_FILES["notice_file"]["name"]);
        $targetFilePath = $targetDir . $fileName;

        if (move_uploaded_file($_FILES["notice_file"]["tmp_name"], $targetFilePath)) {
            $fileName = $targetFilePath;
        } else {
            echo "<script>alert('File upload failed!');</script>";
        }
    }

    // Insert into database
    $sql = "INSERT INTO notices (title, description, file_path, created_at) VALUES (?, ?, ?, NOW())";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sss", $title, $description, $fileName);

    if ($stmt->execute()) {
        echo "<script>alert('Notice uploaded successfully!'); window.location='manage_notices.php';</script>";
    } else {
        echo "<script>alert('Error uploading notice');</script>";
    }
}

// --- Clear Notice ---
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $conn->query("DELETE FROM notices WHERE id=$id");
    echo "<script>alert('Notice cleared successfully!'); window.location='manage_notices.php';</script>";
}

// Fetch all notices
$result = $conn->query("SELECT * FROM notices ORDER BY created_at DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head><style>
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
    <title>Manage Notices</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
    <h2 class="text-center text-primary mb-4">Manage Notices</h2>

    <!-- Upload Notice Form -->
    <div class="card p-4 mb-4">
        <h4>Upload New Notice</h4>
        <form method="POST" enctype="multipart/form-data">
            <div class="mb-3">
                <label class="form-label">Notice Title</label>
                <input type="text" name="title" class="form-control" placeholder="Enter notice title" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Notice Description</label>
                <textarea name="description" class="form-control" placeholder="Enter short description" required></textarea>
            </div>
            <div class="mb-3">
                <label class="form-label">Attach File (optional)</label>
                <input type="file" name="notice_file" class="form-control">
            </div>
            <button type="submit" name="upload_notice" class="btn btn-success">Upload Notice</button>
        </form>
    </div>

    <!-- Notices Table -->
    <div class="card p-4">
        <h4>All Notices</h4>
        <table class="table table-bordered mt-3">
            <thead class="table-secondary">
                <tr>
                    <th>ID</th>
                    <th>Title</th>
                    <th>Description</th>
                    <th>File</th>
                    <th>Date</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php
                if ($result && $result->num_rows > 0) {
                    while ($row = $result->fetch_assoc()) {
                        echo "<tr>
                                <td>{$row['id']}</td>
                                <td>{$row['title']}</td>
                                <td>{$row['description']}</td>
                                <td>";
                        if (!empty($row['file_path'])) {
                            echo "<a href='{$row['file_path']}' target='_blank'>View File</a>";
                        } else {
                            echo "No file";
                        }
                        echo "</td>
                              <td>{$row['created_at']}</td>
                              <td>
                                  <a href='manage_notices.php?delete={$row['id']}' class='btn btn-danger btn-sm' onclick='return confirm(\"Are you sure to delete this notice?\")'>Clear Notice</a>
                              </td>
                            </tr>";
                    }
                } else {
                    echo "<tr><td colspan='6' class='text-center'>No notices uploaded yet.</td></tr>";
                }
                ?>
            </tbody>
        </table>
        <a href="admin_dashboard.php" class="btn btn-secondary mt-2">Back</a>
    </div>
</div>
</body>
</html>
