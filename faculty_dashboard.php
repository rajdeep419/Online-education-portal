<?php
session_start();
include 'db.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'faculty') {
    header('Location: index.php');
    exit;
}
?>

<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Faculty Dashboard</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

<style>
body {
  background: linear-gradient(120deg, #6a8defff, #e8f0ff);
  font-family: 'Segoe UI', sans-serif;
}

.navbar {
  background: #0d6efd;
}

.nav-link {
  color: white !important;
  font-weight: 600;
  margin-right: 10px;
}

.nav-link:hover {
  background-color: rgba(255,255,255,0.2);
  border-radius: 6px;
}

.card {
    background: linear-gradient(135deg, #bfa3f4, #aabc73);
    color: white;
    border-radius: 15px;
    box-shadow: 0 10px 25px rgba(0,0,0,0.4);
    }

.card:hover {
  transform: translateY(-5px);
}

.card i {
  font-size: 2rem;
  color: #0d6efd;
}

.footer-section {
  background: linear-gradient(135deg, #6f42c1, #a3778d);
}

.footer-section h5 {
  color: white;
}

.footer-section p,
.footer-section li,
.footer-section a {
  color: #f1f1f1;
  font-size: 15px;
  line-height: 1.8;
  text-decoration: none;
}

.footer-section a:hover {
  color: #ffd700;
  padding-left: 5px;
  transition: 0.3s;
}


</style>
</head>

<body>

<!-- ✅ Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark shadow-sm">
  <div class="container-fluid">
    <a class="navbar-brand" href="#">Faculty Dashboard</a>

    <div class="collapse navbar-collapse justify-content-end">
      <ul class="navbar-nav">
        <li class="nav-item"><a class="nav-link" href="faculty_dashboard.php">Home</a></li>
        <li class="nav-item"><a class="nav-link" href="upload_material.php">Upload Material</a></li>
        <li class="nav-item"><a class="nav-link" href="view_materials.php">View Materials</a></li>
        <li class="nav-item"><a class="nav-link text-danger" href="logout.php">Logout</a></li>
      </ul>
    </div>
  </div>
</nav>

<!-- ✅ Content -->
<div class="container py-5">

  <!-- Welcome -->
  <marquee behavior="alternate" direction="right" scrollamount="6"
    style="font-size: 28px; color: #0d6efd; font-weight: 600;">
    👋 Welcome, <?= htmlspecialchars($_SESSION['name']) ?>
  </marquee>

  <!-- Cards -->
  <div class="row justify-content-center mt-5 text-center">

    <!-- Upload Material -->
    <div class="col-md-4 mb-4">
      <a href="upload_material.php" class="text-decoration-none">
        <div class="card p-4">
          <i class="bi bi-upload"></i>
          <h5 class="mt-3 fw-semibold">Upload Material</h5>
        </div>
      </a>
    </div>

    <!-- View Materials -->
    <div class="col-md-4 mb-4">
      <a href="view_materials.php" class="text-decoration-none">
        <div class="card p-4">
          <i class="bi bi-folder2-open"></i>
          <h5 class="mt-3 fw-semibold">View Materials</h5>
        </div>
      </a>
    </div>

  </div>

</div>
<!-- Footer Section -->
<footer class="footer-section mt-5">

  <div class="container py-5">
    <div class="row text-white">

      <!-- Column 1 -->
      <div class="col-md-4 mb-4">
        <h5 class="fw-bold mb-3">Faculty Panel</h5>
        <p>
          This panel allows faculty members to upload and manage study materials easily.<br><br>
          It helps in sharing knowledge and resources with students efficiently.
        </p>
      </div>

      <!-- Column 2 -->
      <div class="col-md-4 mb-4">
        <h5 class="fw-bold mb-3">Quick Links</h5>
        <ul class="list-unstyled">
          <li><a href="faculty_dashboard.php">• Dashboard</a></li>
          <li><a href="upload_material.php">• Upload Material</a></li>
          <li><a href="view_materials.php">• View Materials</a></li>
          <li><a href="logout.php">• Logout</a></li>
        </ul>
      </div>

      <!-- Column 3 -->
      <div class="col-md-4 mb-4">
        <h5 class="fw-bold mb-3">Faculty Info</h5>
        <ul class="list-unstyled">
          <li>👨‍🏫 Name: <?= htmlspecialchars($_SESSION['name']) ?></li>
          <li>📧 faculty@gmail.com</li>
          <li>📍 Your College Name</li>
          <li>📚 Role: Faculty</li>
        </ul>
      </div>

    </div>

    <hr style="border-color: rgba(255,255,255,0.2);">

    <div class="text-center text-white">
      © 2026 Faculty Resource Panel | All Rights Reserved
    </div>

  </div>

</footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>