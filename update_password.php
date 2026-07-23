<?php
session_start();
include 'db.php';

$newPassword = password_hash($_POST['new_password'], PASSWORD_DEFAULT);
$email = $_SESSION['reset_email'];

$stmt = $conn->prepare("UPDATE users SET password=? WHERE email=?");
$stmt->bind_param("ss", $newPassword, $email);
$stmt->execute();

session_destroy();

echo "<script>alert('Password Updated Successfully'); window.location='index.php';</script>";
?>