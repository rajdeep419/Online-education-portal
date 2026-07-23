<!-- <?php
session_start();
include 'db.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'student') {
    header('Location: login.php');
    exit;
}

$student_id = $_SESSION['user_id'];
$result = $conn->query("SELECT date, status FROM attendance WHERE student_id=$student_id ORDER BY date DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>My Attendance</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-4">
  <h3 class="text-primary mb-3">📅 My Attendance</h3>
  <table class="table table-bordered table-striped">
    <thead class="table-primary">
      <tr><th>Date</th><th>Status</th></tr>
    </thead>
    <tbody>
      <?php
      if ($result && $result->num_rows > 0) {
          while ($row = $result->fetch_assoc()) {
              echo "<tr>
                      <td>{$row['date']}</td>
                      <td>{$row['status']}</td>
                    </tr>";
          }
      } else {
          echo "<tr><td colspan='2' class='text-center text-danger'>No attendance records found.</td></tr>";
      }
      ?>
    </tbody>
  </table>
  <a href="student_dashboard.php" class="btn btn-secondary">⬅ Back</a>
</div>
</body>
</html> -->
