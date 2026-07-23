<?php
session_start();
include 'db.php';

// ✅ Only students can access this page
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'student') {
    header('Location: index.php');
    exit;
}

// ✅ Fetch materials from upload database
$query = "SELECT id, title, description, file_path, uploaded_by, upload_date 
          FROM materials 
          ORDER BY upload_date DESC";
$result = $conn->query($query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>View Study Materials</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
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
</head>
<body>

<div class="container py-5">
    <h2 class="text-center mb-4 text-primary">📘 Available Study Materials</h2>

    <div class="row">
        <?php
        if ($result && $result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                $file = htmlspecialchars($row['file_path']);
                $filename = basename($file);
                $filepath = "uploads/" . $filename;

                echo '
                <div class="col-md-4 mb-4">
                    <div class="card h-100">
                        <div class="card-body">
                            <h5 class="card-title text-success">'.htmlspecialchars($row['title']).'</h5>
                            <p class="card-text">'.htmlspecialchars($row['description']).'</p>
                            <p class="text-muted mb-1"><strong>Uploaded By:</strong> '.htmlspecialchars($row['uploaded_by']).'</p>
                            <p class="text-muted"><strong>Date:</strong> '.htmlspecialchars($row['upload_date']).'</p>
                            <a href="'.$filepath.'" target="_blank" class="btn btn-primary w-100">📄 View / Download</a>
                        </div>
                    </div>
                </div>';
            }
        } else {
            echo '<div class="alert alert-warning text-center">No materials available yet!</div>';
        }
        ?>
    </div>

    <div class="text-center mt-4">
        <a href="student_dashboard.php" class="btn btn-secondary">⬅ Back to Dashboard</a>
    </div>
</div>

</body>
</html>
