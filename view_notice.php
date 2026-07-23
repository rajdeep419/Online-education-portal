<?php
session_start();
include 'db.php';

// Fetch all notices ordered by newest first
$sql = "SELECT * FROM notices ORDER BY created_at DESC";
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
      font-weight: 600;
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
    <title>View Notices</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f8f9fa; }
        .card {
            border-radius: 15px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
            transition: transform 0.2s;
        }
        .card:hover {
            transform: translateY(-5px);
        }
        .container {
            margin-top: 40px;
        }
        .card-title {
            color: #0d6efd;
            font-weight: 600;
        }
    </style>
</head>
<body>
<div class="container">
    <h2 class="text-center mb-4">📢 Latest Notices</h2>

    <div class="row g-4 justify-content-center">
        <?php
        if ($result && $result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                echo '
                <div class="col-md-4">
                    <div class="card p-3">
                        <div class="card-body">
                            <h5 class="card-title">' . htmlspecialchars($row['title']) . '</h5>
                            <p class="card-text">' . nl2br(htmlspecialchars($row['description'])) . '</p>
                            <p class="text-muted small">📅 ' . htmlspecialchars($row['created_at']) . '</p>';

                if (!empty($row['file_path'])) {
                    echo '<a href="' . htmlspecialchars($row['file_path']) . '" target="_blank" class="btn btn-sm btn-outline-primary">View File</a>';
                }

                echo '</div></div></div>';
            }
        } else {
            echo '<p class="text-center text-muted">No notices available</p>';
        }
        ?>
    </div>
</div>
</body>
</html>
