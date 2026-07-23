<?php session_start(); include 'db.php'; if (!isset($_SESSION['role'])||$_SESSION['role']!=='admin'){ header('Location:index.php'); exit; } $res = $conn->query('SELECT id,name,email,role,department,created_at FROM users'); ?>
<!doctype html><html><head><meta charset='utf-8'><meta name='viewport' content='width=device-width,initial-scale=1'><title>Manage Users</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"></head>
<body class="bg-light"><div class="container py-4"><h2>Manage Users</h2>
<table class="table table-bordered"><thead><tr><th>ID</th><th>Name</th><th>Email</th><th>Role</th><th>Dept</th><th>Created</th></tr></thead><tbody>
<?php while($row=$res->fetch_assoc()): ?>
<tr><td><?= $row['id'] ?></td><td><?= htmlspecialchars($row['name']) ?></td><td><?= htmlspecialchars($row['email']) ?></td><td><?= $row['role'] ?></td><td><?= htmlspecialchars($row['department']) ?></td><td><?= $row['created_at'] ?></td></tr>
<?php endwhile; ?>
</tbody></table>
<a class="btn btn-secondary" href="admin_dashboard.php">Back</a></div><script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script></body></html>