<?php
session_start();
?>

<form action="update_password.php" method="POST">
    <input type="password" name="new_password" placeholder="Enter New Password" required>
    <button type="submit">Update Password</button>
</form>