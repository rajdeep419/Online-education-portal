<?php
session_start();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Verify OTP</title>
</head>
<body>

<div style="width:350px;margin:100px auto;">
    <h3>Verify OTP</h3>
    <form action="reset_password.php" method="POST">
        <input type="text" name="otp" placeholder="Enter OTP" required>
        <button type="submit">Verify</button>
    </form>
</div>

</body>
</html>