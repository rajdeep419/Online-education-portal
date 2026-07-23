<!-- <?php
session_start();
include 'db.php';

// Faculty login check
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'faculty') {
    echo "<script>alert('Please login as faculty first!'); window.location='login.php';</script>";
    exit;
}

$message = "";

// ✅ Ensure correct attendance table
$createAttendanceTable = "
CREATE TABLE IF NOT EXISTS attendance (
  id INT AUTO_INCREMENT PRIMARY KEY,
  student_id INT NOT NULL,
  course_id INT DEFAULT NULL,
  date DATE NOT NULL,
  status ENUM('Present','Absent') NOT NULL,
  uploaded_on TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE,
  FOREIGN KEY (course_id) REFERENCES courses(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";
if (!$conn->query($createAttendanceTable)) {
    die("Could not create attendance table: " . $conn->error);
}

// ✅ Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $selected_students = isset($_POST['students']) ? $_POST['students'] : [];
    $today = date('Y-m-d');
    $course_id = isset($_POST['course_id']) ? intval($_POST['course_id']) : null;

    if (empty($selected_students)) {
        $message = "⚠️ Please select at least one student.";
    } else {
        $stmt = $conn->prepare("INSERT INTO attendance (student_id, course_id, date, status) VALUES (?, ?, ?, ?)");

        if ($stmt === false) {
            $message = "❌ Database error (prepare failed): " . $conn->error;
        } else {
            $successCount = 0;
            foreach ($selected_students as $sid) {
                $sid = intval($sid);
                $status = 'Present';

                // Avoid duplicate entries for same student/date
                $check = $conn->prepare("SELECT id FROM attendance WHERE student_id = ? AND date = ?");
                $check->bind_param("is", $sid, $today);
                $check->execute();
                $check->store_result();

                if ($check->num_rows == 0) {
                    $stmt->bind_param("iiss", $sid, $course_id, $today, $status);
                    if ($stmt->execute()) {
                        $successCount++;
                    }
                }
                $check->close();
            }
            $stmt->close();

            if ($successCount > 0) {
                $message = "✅ Attendance uploaded successfully for {$successCount} students!";
            } else {
                $message = "ℹ️ Attendance already exists for selected students today.";
            }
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
    <title>Upload Attendance | Faculty</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
    <div class="container-fluid">
        <a class="navbar-brand" href="faculty_dashboard.php">Faculty Panel</a>
        <div class="navbar-nav">
            <a class="nav-link" href="faculty_dashboard.php">Dashboard</a>
            <a class="nav-link active" href="upload_attendance.php">Upload Attendance</a>
            <a class="nav-link" href="upload_marks.php">Upload Marks</a>
            <a class="nav-link" href="logout.php">Logout</a>
        </div>
    </div>
</nav>

<div class="container mt-5">
    <div class="card shadow-lg p-4">
        <h3 class="text-center text-primary mb-4">Upload Attendance</h3>

        <?php if (!empty($message)): ?>
            <div class="alert alert-info text-center"><?= htmlspecialchars($message) ?></div>
        <?php endif; ?>

        <form method="POST">
            <div class="mb-3">
                <label class="form-label fw-bold">Select Course:</label>
                <select name="course_id" class="form-select" required>
                    <option value="">-- Select Course --</option>
                    <?php
                    $courses = $conn->query("SELECT id, title FROM courses ORDER BY title ASC");
                    if ($courses && $courses->num_rows > 0) {
                        while ($c = $courses->fetch_assoc()) {
                            echo "<option value='{$c['id']}'>{$c['title']}</option>";
                        }
                    }
                    ?>
                </select>
            </div>

            <div class="table-responsive">
                <table class="table table-bordered table-striped">
                    <thead class="table-primary">
                        <tr>
                            <th>Select</th>
                            <th>Student Name</th>
                            <th>Student ID</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $students = $conn->query("SELECT id, name FROM users WHERE role='student' ORDER BY name ASC");
                        if ($students && $students->num_rows > 0) {
                            while ($row = $students->fetch_assoc()) {
                                echo "
                                <tr>
                                    <td><input type='checkbox' name='students[]' value='{$row['id']}'></td>
                                    <td>".htmlspecialchars($row['name'])."</td>
                                    <td>{$row['id']}</td>
                                </tr>";
                            }
                        } else {
                            echo "<tr><td colspan='3' class='text-center text-danger'>No students found</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
            <button type="submit" class="btn btn-success w-100 mt-3">Upload Attendance</button>
        </form>
    </div>
</div>

</body>
</html> -->
