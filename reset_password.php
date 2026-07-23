<?php
session_start();
include 'db.php';

$enteredOtp = $_POST['otp'];

if ($enteredOtp == $_SESSION['reset_otp']) {

    header("Location: new_password.php");
    exit;

} else {
    echo "<script>alert('Invalid OTP'); window.location='verify_otp.php';</script>";
}
?>