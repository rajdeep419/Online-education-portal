<!-- <?php
session_start();
include 'db.php';

// Faculty login check
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'faculty') {
    echo "<script>alert('Please login as faculty first!'); window.location='login.php';</script>";
    exit;
}

$message = "";

// Ensure marks table exists
$createSql = "CREATE TABLE IF NOT EXISTS marks (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_id INT NOT NULL,
    subject VARCHAR(255) NOT NULL,
    marks INT NOT NULL,
    uploaded_on TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (student_id) REFERENCES users(id) ON DELETE CASCADE
)";
$conn->query($createSql);

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $student_id = $_POST['student_id'] ?? '';
    $subject = $_POST['subject'] ?? '';
    $marks = $_POST['marks'] ?? '';

    if (empty($student_id) || empty($subject) || $marks === '') {
        $message = "⚠️ Please fill all fields!";
    } else {
        $stmt = $conn->prepare("INSERT INTO marks (student_id, subject, marks) VALUES (?, ?, ?)");
        $stmt->bind_param("isi", $student_id, $subject, $marks);

        if ($stmt->execute()) {
            // ✅ Show alert and reload without POST data
            echo "<script>
                alert('✅ Marks uploaded successfully!');
                window.location.href = 'upload_marks.php';
            </script>";
            exit;
        } else {
            $message = "❌ Insert failed: " . $stmt->error;
        }
    }
}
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
  <title>Upload Student Marks</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
  <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
    <div class="container-fluid">
      <a class="navbar-brand" href="faculty_dashboard.php">Faculty Panel</a>
      <div class="navbar-nav">
        <a class="nav-link" href="faculty_dashboard.php">Dashboard</a>
        <a class="nav-link active" href="upload_marks.php">Upload Marks</a>
        <a class="nav-link" href="upload_attendance.php">Upload Attendance</a>
        <a class="nav-link" href="logout.php">Logout</a>
      </div>
    </div>
  </nav>

  <div class="container mt-5">
    <div class="card shadow-lg p-4">
      <h3 class="text-center text-primary mb-4">Upload Student Marks</h3>

      <?php if (!empty($message)): ?>
        <div class="alert alert-info text-center"><?= htmlspecialchars($message) ?></div>
      <?php endif; ?>

      <form method="POST">
        <div class="mb-3">
          <label class="form-label">Select Student</label>
          <select class="form-select" name="student_id" required>
            <option value="">-- Select Student Name --</option>
            <?php
            $students = $conn->query("SELECT id, name FROM users WHERE role='student' ORDER BY name ASC");
            if ($students && $students->num_rows > 0) {
                while ($row = $students->fetch_assoc()) {
                    echo "<option value='{$row['id']}'>{$row['name']} (ID: {$row['id']})</option>";
                }
            } else {
                echo "<option disabled>No students found</option>";
            }
            ?>
          </select>
        </div>

        <div class="mb-3">
          <label class="form-label">Subject</label>
          <input type="text" class="form-control" name="subject" required>
        </div>

        <div class="mb-3">
          <label class="form-label">Marks</label>
          <input type="number" class="form-control" name="marks" min="0" max="100" required>
        </div>

        <button type="submit" class="btn btn-success w-100">Upload Marks</button>
      </form>
    </div>
  </div>
</body>
</html> -->
