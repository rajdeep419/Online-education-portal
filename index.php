<?php
session_start();
if (isset($_SESSION['email'])) {
    if ($_SESSION['role'] === 'admin') header('Location: admin_dashboard.php');
    elseif ($_SESSION['role'] === 'faculty') header('Location: faculty_dashboard.php');
    else header('Location: student_dashboard.php');
    exit;
}
?>
<!doctype html>
<html>
<head>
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
    background: url('assets/image/image1.jpg') no-repeat center center/cover;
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
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Academic Portal - Login</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light d-flex align-items-center" style="min-height:100vh;">
<div class="container">
  <div class="row justify-content-center">
    <div class="col-md-5">
      <div class="card shadow-sm mt-5">
        <div class="card-body p-4">
          <h3 class="text-center mb-3">Login</h3>
          <form method="post" action="login.php">
            <div class="mb-3"><label class="form-label">Email</label><input type="email" name="email" class="form-control" required></div>
            <div class="mb-3"><label class="form-label">Password</label><input type="password" name="password" class="form-control" required></div>
            <button class="btn btn-primary w-100">Login</button>
            <div style="text-align:right; margin-top:8px;">
    <a href="forgot_password.php" style="color:#007bff; text-decoration:none;">
        Forgot Password?
    </a>
</div>
          </form>
          <hr>
          <div class="text-center small">No account? <a href="register.php">Register</a></div>
        </div>
      </div>
    </div>
  </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>