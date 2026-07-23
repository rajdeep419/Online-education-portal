<?php
session_start();
include 'db.php';

// ✅ Student login check
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'student') {
    header('Location: login.php');
    exit;
}
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<title>Student Dashboard</title>

<!-- Bootstrap -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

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
    background: linear-gradient(135deg, #bfa3f4, #aabc73);
    color: white;
    border-radius: 15px;
    box-shadow: 0 10px 25px rgba(0,0,0,0.4);
    }

    .card:hover {
      transform: translateY(-5px);
      box-shadow: 0 6px 15px rgba(0,0,0,0.2);
    }

    .footer-section {
  background: linear-gradient(135deg, #198754, #20c997); /* green theme for student */
}

.footer-section h5 {
  color: white;
}

.footer-section p,
.footer-section li,
.footer-section a {
  color: #eafff3;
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

<!-- ✅ Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark">
  <div class="container-fluid">
    <a class="navbar-brand fw-bold" href="#">🎓 Student Panel</a>
    <div class="navbar-nav ms-auto">
      <a class="nav-link active" href="student_dashboard.php">Dashboard</a>
      <a class="nav-link" href="logout.php">Logout</a>
    </div>
  </div>
</nav>

<!-- ✅ Main Content -->
<div class="container mt-5">

  <!-- Welcome -->
  <marquee behavior="alternate" direction="right" scrollamount="6"
    style="font-size: 28px; color: #0d6efd; font-weight: 600;">
    👋 Welcome, <?= htmlspecialchars($_SESSION['name']) ?>
  </marquee>

  <!-- Cards -->
  <div class="row justify-content-center mt-5">

    <!-- My Profile -->
    <div class="col-md-4 mb-4">
      <a href="profile.php" class="text-decoration-none">
        <div class="card text-center p-4 h-100">
          <img src="https://cdn-icons-png.flaticon.com/512/1077/1077063.png" width="60" class="mx-auto mb-3">
          <h5 class="fw-bold text-dark">My Profile</h5>
          <p class="text-muted mb-0">View & update your profile</p>
        </div>
      </a>
    </div>

    <!-- View Materials -->
    <div class="col-md-4 mb-4">
      <a href="student_view_materials.php" class="text-decoration-none">
        <div class="card text-center p-4 h-100">
          <img src="https://cdn-icons-png.flaticon.com/512/2991/2991108.png" width="60" class="mx-auto mb-3">
          <h5 class="fw-bold text-dark">View Materials</h5>
          <p class="text-muted mb-0">Access uploaded study files</p>
        </div>
      </a>
    </div>

    <!-- View Notices -->
    <div class="col-md-4 mb-4">
      <a href="view_notice.php" class="text-decoration-none">
        <div class="card text-center p-4 h-100">
          <img src="https://cdn-icons-png.flaticon.com/512/1827/1827349.png" width="60" class="mx-auto mb-3">
          <h5 class="fw-bold text-dark">View Notices</h5>
          <p class="text-muted mb-0">Check college notices & announcements</p>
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
        <h5 class="fw-bold mb-3">Student Panel</h5>
        <p>
          This panel helps students access study materials, course details, and important notices.<br><br>
          It provides an easy way to stay updated with academic resources.
        </p>
      </div>

      <!-- Column 2 -->
      <div class="col-md-4 mb-4">
        <h5 class="fw-bold mb-3">Quick Links</h5>
        <ul class="list-unstyled">
          <li><a href="student_dashboard.php">• Dashboard</a></li>
          <li><a href="view_materials.php">• Study Materials</a></li>
          <li><a href="view_courses.php">• Courses</a></li>
          <li><a href="view_notices.php">• Notices</a></li>
          <li><a href="logout.php">• Logout</a></li>
        </ul>
      </div>

      <!-- Column 3 -->
      <div class="col-md-4 mb-4">
        <h5 class="fw-bold mb-3">Student Info</h5>
        <ul class="list-unstyled">
          <li>👨‍🎓 Name: <?= htmlspecialchars($_SESSION['name']) ?></li>
          <li>📧 student@gmail.com</li>
          <li>📍 Your College Name</li>
          <li>📚 Role: Student</li>
        </ul>
      </div>

    </div>

    <hr style="border-color: rgba(255,255,255,0.2);">

    <div class="text-center text-white">
      © 2026 Student Resource Panel | All Rights Reserved
    </div>

  </div>

</footer>

</body>
</html>