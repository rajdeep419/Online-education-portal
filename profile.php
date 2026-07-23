<?php
session_start();
include 'db.php';

// ✅ Check if logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// ✅ Fetch user details
$stmt = $conn->prepare("SELECT * FROM users WHERE id=?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();
$stmt->close();

// ✅ Handle Profile Picture Upload
if (isset($_POST['upload_pic'])) {
    if (!empty($_FILES['profile_pic']['name'])) {
        $target_dir = "uploads/profile_pics/";
        if (!is_dir($target_dir)) mkdir($target_dir, 0777, true);

        $filename = time() . "_" . basename($_FILES["profile_pic"]["name"]);
        $target_file = $target_dir . $filename;

        if (move_uploaded_file($_FILES["profile_pic"]["tmp_name"], $target_file)) {
            $update = $conn->prepare("UPDATE users SET profile_pic=? WHERE id=?");
            $update->bind_param("si", $filename, $user_id);
            $update->execute();
            $update->close();
            $_SESSION['message'] = "Profile picture updated successfully!";
            header("Location: profile.php");
            exit;
        } else {
            $_SESSION['message'] = "Error uploading file.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>My Profile</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
    body {
        background: linear-gradient(120deg, #5fa1d0ff, #737e88ff);
        font-family: 'Segoe UI', sans-serif;
    }
    .profile-card {
        max-width: 700px;
        margin: 40px auto;
        background: white;
        border-radius: 15px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        padding: 30px;
    }
    .profile-pic {
        width: 150px;
        height: 150px;
        object-fit: cover;
        border-radius: 50%;
        border: 4px solid #0d6efd;
    }
    .upload-btn {
        margin-top: 10px;
    }
</style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
  <div class="container-fluid">
    <a class="navbar-brand fw-bold" href="student_dashboard.php">🎓 Student Panel</a>
    <div class="navbar-nav ms-auto">
      <a class="nav-link" href="student_dashboard.php">Dashboard</a>
      <a class="nav-link active" href="profile.php">Profile</a>
      <a class="nav-link" href="logout.php">Logout</a>
    </div>
  </div>
</nav>

<div class="profile-card">
    <h3 class="text-center text-primary mb-4">My Profile</h3>

    <?php if (!empty($_SESSION['message'])): ?>
        <div class="alert alert-info"><?= $_SESSION['message']; unset($_SESSION['message']); ?></div>
    <?php endif; ?>

    <div class="text-center mb-3">
        <img src="<?= !empty($user['profile_pic']) ? 'uploads/profile_pics/'.$user['profile_pic'] : 'https://via.placeholder.com/150' ?>" 
             alt="Profile Picture" class="profile-pic">
        <form action="" method="POST" enctype="multipart/form-data" class="upload-btn">
            <input type="file" name="profile_pic" accept="image/*" class="form-control mb-2">
            <button type="submit" name="upload_pic" class="btn btn-sm btn-primary">Upload</button>
        </form>
    </div>

    <table class="table table-bordered">
        <tr><th>Name</th><td><?= htmlspecialchars($user['name']); ?></td></tr>
        <tr><th>Email</th><td><?= htmlspecialchars($user['email']); ?></td></tr>
        <tr><th>Role</th><td><?= htmlspecialchars(ucfirst($user['role'])); ?></td></tr>
        <tr><th>Phone</th><td><?= htmlspecialchars($user['phone'] ?? '—'); ?></td></tr>
        <tr><th>Date of Birth</th><td><?= htmlspecialchars($user['dob'] ?? '—'); ?></td></tr>
        <tr><th>Department</th><td><?= htmlspecialchars($user['department'] ?? '—'); ?></td></tr>
        <tr><th>Registered On</th><td><?= htmlspecialchars($user['created_at'] ?? '—'); ?></td></tr>
    </table>

    <div class="text-center">
        <a href="student_dashboard.php" class="btn btn-secondary">← Back to Dashboard</a>
    </div>
</div>

</body>
</html>
