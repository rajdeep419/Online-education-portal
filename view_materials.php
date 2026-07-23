<?php
session_start();
include 'db.php';

// ✅ Faculty check
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'faculty') {
    header('Location: index.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <style>
    body {
      background: linear-gradient(120deg, #51f5f5ff, #a1c9e3ff);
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
    <title>View Materials</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="card shadow-lg border-0 rounded-4">
        <div class="card-header bg-primary text-white text-center">
            <h4>📚 Uploaded Study Materials</h4>
        </div>
        <div class="card-body">
            <table class="table table-striped table-bordered align-middle text-center">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Title</th>
                        <th>Description</th>
                        <th>File Name</th>
                        <th>Upload Date</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $faculty_id = $_SESSION['user_id'];
                    $sql = "SELECT * FROM materials WHERE uploaded_by=? ORDER BY id DESC";
                    $stmt = $conn->prepare($sql);
                    $stmt->bind_param("i", $faculty_id);
                    $stmt->execute();
                    $result = $stmt->get_result();

                    if ($result->num_rows > 0) {
                        while ($row = $result->fetch_assoc()) {
                            $filePath = 'uploads/' . $row['file_path'];
                            echo "<tr>
                                    <td>{$row['id']}</td>
                                    <td>" . htmlspecialchars($row['title']) . "</td>
                                    <td>" . htmlspecialchars($row['description']) . "</td>
                                    <td>{$row['file_path']}</td>
                                    <td>{$row['upload_date']}</td>
                                    <td>
                                        <a href='{$filePath}' download class='btn btn-sm btn-success'>
                                            <i class='bi bi-download'></i> Download
                                        </a>
                                        <a href='delete_material.php?id={$row['id']}' 
                                           class='btn btn-sm btn-danger'
                                           onclick='return confirm(\"Delete this material?\")'>
                                           <i class='bi bi-trash'></i> Delete
                                        </a>
                                    </td>
                                  </tr>";
                        }
                    } else {
                        echo "<tr><td colspan='6' class='text-center'>No materials uploaded yet.</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
            <div class="d-grid">
                <a href="faculty_dashboard.php" class="btn btn-secondary">Back to Dashboard</a>
            </div>
        </div>
    </div>
</div>

<!-- Bootstrap Icons for download/delete icons -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

</body>
</html>
