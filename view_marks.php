<!-- <?php
session_start();
include 'db.php';
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'student') {
    header('Location: login.php');
    exit;
}

$student_id = $_SESSION['user_id'];
$result = $conn->query("SELECT subject, marks, uploaded_on FROM marks WHERE student_id=$student_id ORDER BY uploaded_on DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <style>
    body {
      background: linear-gradient(120deg, #bbc0b2ff, #e8f0ff);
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
<title>My Marks</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-4">
  <h3 class="text-primary mb-3">📊 My Marks</h3>
  <table class="table table-bordered table-striped">
    <thead class="table-primary">
      <tr><th>Subject</th><th>Marks</th><th>Uploaded On</th></tr>
    </thead>
    <tbody>
      <?php
      if ($result && $result->num_rows > 0) {
          while ($row = $result->fetch_assoc()) {
              echo "<tr>
                      <td>{$row['subject']}</td>
                      <td>{$row['marks']}</td>
                      <td>{$row['uploaded_on']}</td>
                    </tr>";
          }
      } else {
          echo "<tr><td colspan='3' class='text-center text-danger'>No marks found.</td></tr>";
      }
      ?>
    </tbody>
  </table>
  <a href="student_dashboard.php" class="btn btn-secondary">⬅ Back</a>
</div>
</body>
</html> -->
