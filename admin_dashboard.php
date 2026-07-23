<?php
session_start();
include 'db.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header('Location: index.php');
    exit;
}
?>
<!doctype html>
<html lang="en">
<head>
  
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Admin Dashboard | Academic Resource Management System</title>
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
    background: linear-gradient(135deg, #6f42c1, #d63384);
    color: white;
    border-radius: 15px;
    box-shadow: 0 10px 25px rgba(0,0,0,0.4);
    }
    
    .card:hover {
      transform: translateY(-5px);
      box-shadow: 0 6px 15px rgba(0,0,0,0.2);
    }
    .card i {
      font-size: 2rem;
      color: #0d6efd;
    }

  .footer-section {
  background: linear-gradient(135deg, #212529, #343a40);
}

.footer-section h5 {
  color: white;
}

.footer-section p,
.footer-section li,
.footer-section a {
  color: #e6f2ff;
  font-size: 15px;
  line-height: 1.8;
  text-decoration: none;
}

.footer-section a:hover {
  color: #ffffff;
  padding-left: 5px;
  transition: 0.3s;
}

  </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark shadow-sm">
  <div class="container-fluid">
    <a class="navbar-brand" href="#">Admin Dashboard</a>
    <button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#nav"><span class="navbar-toggler-icon"></span></button>
    <div class="collapse navbar-collapse justify-content-end" id="nav">
      <ul class="navbar-nav">
        <li class="nav-item"><a class="nav-link" href="admin_dashboard.php"><i class="bi bi-house-door"></i> Home</a></li>
        <li class="nav-item"><a class="nav-link" href="manage_students.php"><i class="bi bi-people"></i> Manage Students</a></li>
        <li class="nav-item"><a class="nav-link" href="manage_faculty.php"><i class="bi bi-person-badge"></i> Manage Faculty</a></li>
        <li class="nav-item"><a class="nav-link" href="manage_courses.php"><i class="bi bi-book"></i> Manage Courses</a></li>
        <li class="nav-item"><a class="nav-link" href="manage_notices.php"><i class="bi bi-megaphone"></i> Notices</a></li>
        <li class="nav-item"><a class="nav-link text-danger" href="logout.php"><i class="bi bi-box-arrow-right"></i> Logout</a></li>
      </ul>
    </div>
  </div>
</nav>

<div class="container py-5">
   <marquee behavior="alternate" direction="right" scrollamount="6" style="font-size: 30px; color: #0d6efd; font-weight: 600; margin-bottom: 20px;">
    👋 Welcome, <?= htmlspecialchars($_SESSION['name']) ?>
</marquee>
  <div class="row g-4">
    <div class="col-md-3"><a href="manage_students.php" class="text-decoration-none"><div class="card p-4 text-center"><i class="bi bi-people-fill"></i><h5 class="mt-3">Manage Students</h5></div></a></div>
    <div class="col-md-3"><a href="manage_faculty.php" class="text-decoration-none"><div class="card p-4 text-center"><i class="bi bi-person-badge-fill"></i><h5 class="mt-3">Manage Faculty</h5></div></a></div>
    <div class="col-md-3"><a href="manage_courses.php" class="text-decoration-none"><div class="card p-4 text-center"><i class="bi bi-book-half"></i><h5 class="mt-3">Manage Courses</h5></div></a></div>
    <div class="col-md-3"><a href="manage_notices.php" class="text-decoration-none"><div class="card p-4 text-center"><i class="bi bi-megaphone-fill"></i><h5 class="mt-3">Manage Notices</h5></div></a></div>
  </div>
</div>
 <!-- Footer Section -->
<footer class="footer-section mt-5">

  <div class="container py-5">
    <div class="row text-white">

      <!-- Column 1 -->
      <div class="col-md-4 mb-4">
        <h5 class="fw-bold mb-3">Online Education Portal</h5>
        <p>
          This system helps manage students, faculty, courses, and study materials efficiently.<br><br>
          Admin can control all academic activities and ensure smooth management.
        </p>
      </div>

      <!-- Column 2 -->
      <div class="col-md-4 mb-4">
        <h5 class="fw-bold mb-3">Quick Access</h5>
        <ul class="list-unstyled">
          <li><a href="manage_students.php">• Manage Students</a></li>
          <li><a href="manage_faculty.php">• Manage Faculty</a></li>
          <li><a href="manage_courses.php">• Manage Courses</a></li>
          <li><a href="manage_notices.php">• Notices</a></li>
          <li><a href="view_materials.php">• Study Materials</a></li>
        </ul>
      </div>

      <!-- Column 3 -->
      <div class="col-md-4 mb-4">
        <h5 class="fw-bold mb-3">Contact & Info</h5>
        <ul class="list-unstyled">
          <li>📧 rajdeep1@gmail.com</li>
          <li>📞 +91 7255950419</li>
          <li>📍 Your College Name, India</li>
          <li>👨‍💻 Developed by <?= htmlspecialchars($_SESSION['name']) ?></li>
        </ul>
      </div>

    </div>

    <hr style="border-color: rgba(255,255,255,0.2);">

    <div class="text-center text-white">
      © 2026 Online Education Portal | All Rights Reserved
    </div>

  </div>

</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
