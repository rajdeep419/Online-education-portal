<?php
session_start();
include 'db.php';
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header('Location: index.php');
    exit;
}

// ✅ Delete Faculty Logic
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $conn->query("DELETE FROM users WHERE id = $id AND role = 'faculty'");
    header("Location: manage_faculty.php");
    exit;
}

$res = $conn->query("SELECT id, name, email, department, created_at FROM users WHERE role = 'faculty'");
?>
<!doctype html>
<html>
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
<meta charset='utf-8'>
<meta name='viewport' content='width=device-width, initial-scale=1'>
<title>Manage Faculty</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-4">
    <h2 class="mb-3 text-primary">Manage Faculty</h2>

    <table class='table table-bordered align-middle'>
        <thead class="table-primary">
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Dept</th>
                <th>Created</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php while($row = $res->fetch_assoc()): ?>
            <tr>
                <td><?= $row['id'] ?></td>
                <td><?= htmlspecialchars($row['name']) ?></td>
                <td><?= htmlspecialchars($row['email']) ?></td>
                <td><?= htmlspecialchars($row['department']) ?></td>
                <td><?= $row['created_at'] ?></td>
                <td>
                    <a href="manage_faculty.php?delete=<?= $row['id'] ?>"
                       onclick="return confirm('Are you sure you want to delete this faculty?')"
                       class="btn btn-danger btn-sm">
                       <i class="bi bi-trash"></i> Delete
                    </a>
                </td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>

    <a href='admin_dashboard.php' class='btn btn-secondary'>Back</a>
</div>

<script src='https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js'></script>
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
</body>
</html>
