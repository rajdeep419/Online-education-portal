<?php
error_reporting(E_ALL); ini_set('display_errors',1);
include 'db.php';
if ($_SERVER['REQUEST_METHOD']==='POST') {
    $name=trim($_POST['name']); $email=trim($_POST['email']); $password=trim($_POST['password']); $role=trim($_POST['role']); $dept=trim($_POST['department'] ?? '');
    if (empty($name)||empty($email)||empty($password)||empty($role)) { echo "<script>alert('All fields required');window.location='register.php';</script>"; exit; }
    $stmt=$conn->prepare('SELECT id FROM users WHERE email=?'); if (!$stmt) die($conn->error);
    $stmt->bind_param('s',$email); $stmt->execute(); $res=$stmt->get_result();
    if ($res && $res->num_rows>0) { echo "<script>alert('Email already registered');window.location='register.php';</script>"; exit; }
    $hash = password_hash($password, PASSWORD_DEFAULT);
    $stmt=$conn->prepare('INSERT INTO users (name,email,password,role,department) VALUES (?,?,?,?,?)'); if (!$stmt) die($conn->error);
    $stmt->bind_param('sssss',$name,$email,$hash,$role,$dept);
    if ($stmt->execute()) { echo "<script>alert('Registered. Please login');window.location='index.php';</script>"; exit; } else { die($stmt->error); }
}
?>
<!doctype html>
<html>
<head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Register</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
        font-family: "Poppins", sans-serif;
    }

    body {
        height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
        background: url('assets/image/image2.jpg') no-repeat center center/cover;
    }

    .login-container {
        width: 380px;
        padding: 40px 30px;
        border-radius: 15px;
        background: rgba(255, 255, 255, 0.15);
        box-shadow: 0 8px 32px 0 rgba(31, 38, 135, 0.37);
        backdrop-filter: blur(10px);
        border: 1px solid rgba(255, 255, 255, 0.18);
        color: #fff;
        text-align: center;
        animation: fadeIn 0.8s ease-in;
    }

    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(-20px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .login-container h2 {
        font-size: 28px;
        margin-bottom: 20px;
    }

    .input-group {
        text-align: left;
        margin-bottom: 20px;
    }

    .input-group label {
        display: block;
        font-size: 14px;
        margin-bottom: 5px;
        color: #e0e0e0;
    }

    .input-group input {
        width: 100%;
        padding: 12px;
        border-radius: 8px;
        border: none;
        outline: none;
        font-size: 15px;
    }

    .btn {
        width: 100%;
        background: #007bff;
        color: #fff;
        padding: 12px;
        font-size: 16px;
        border: none;
        border-radius: 8px;
        cursor: pointer;
        transition: 0.3s;
    }

    .btn:hover {
        background: #0056b3;
    }

    .register-text {
        margin-top: 15px;
        color: #ddd;
        font-size: 14px;
    }

    .register-text a {
        color: #fff;
        text-decoration: underline;
    }
</style>
</head>
<body class="bg-light d-flex align-items-center" style="min-height:100vh;">
<div class="container"><div class="row justify-content-center"><div class="col-md-6"><div class="card shadow-sm p-4 mt-4">
<h3 class="text-center mb-3">Register</h3>
<form method="post">
  <div class="mb-3"><label class="form-label">Name</label><input name="name" class="form-control" required></div>
  <div class="mb-3"><label class="form-label">Email</label><input type="email" name="email" class="form-control" required></div>
  <div class="mb-3"><label class="form-label">Password</label><input type="password" name="password" class="form-control" required></div>
  <div class="mb-3"><label class="form-label">Department</label><input name="department" class="form-control"></div>
  <div class="mb-3"><label class="form-label">Role</label>
    <select name="role" class="form-select" required>
      <option value="">Select Role</option>
      <option value="admin">Admin</option>
      <option value="faculty">Faculty</option>
      <option value="student">Student</option>
    </select>
  </div>
  <button class="btn btn-success w-100">Register</button>
</form>
<div class="text-center mt-2 small"><a href="index.php">Login</a></div>
</div></div></div></div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>