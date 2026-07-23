<?php
session_start();
include 'db.php';

$email = $_POST['email'];

$stmt = $conn->prepare("SELECT * FROM users WHERE email=?");
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 1) {

    $otp = rand(100000,999999);
    $_SESSION['reset_otp'] = $otp;
    $_SESSION['reset_email'] = $email;

    // SIMPLE MAIL FUNCTION (Server me mail enable hona chahiye)
    $subject = "Password Reset OTP";
    $message = "Your OTP for password reset is: $otp";
    $headers = "From: no-reply@yourdomain.com";

    mail($email, $subject, $message, $headers);

    header("Location: verify_otp.php");
    exit;

} else {
    echo "<script>alert('Email not registered'); window.location='forgot_password.php';</script>";
}
?>