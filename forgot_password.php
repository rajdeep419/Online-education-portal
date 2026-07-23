<?php
session_start();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Forgot Password</title>
    <style>
        body{
            height:600px;
            font-family: Arial;
            background:url('assets/image/image3.jpg') no-repeat center center/cover;
        }
        .box{
            width:350px;
            margin:100px auto;
            padding:20px;
            background:white;
            border-radius:8px;
            box-shadow:0 0 10px rgba(0,0,0,0.1);
        }
        input{
            width:100%;
            padding:10px;
            margin-top:10px;
        }
        button{
            width:100%;
            padding:10px;
            margin-top:15px;
            background:#007bff;
            color:white;
            border:none;
            cursor:pointer;
        }
    </style>
</head>
<body>

<div class="box">
    <h3>Forgot Password</h3>
    <form action="send_otp.php" method="POST">
        <label>Enter Registered Email</label>
        <input type="email" name="email" required>
        <button type="submit">Send OTP</button>
    </form>
</div>

</body>
</html>