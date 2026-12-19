<?php
session_start();
include("connect.php");

require 'PHPMailer-master/src/PHPMailer.php';
require 'PHPMailer-master/src/SMTP.php';
require 'PHPMailer-master/src/Exception.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

if(isset($_POST['send_otp'])){
    $email = $_POST['email'];

    $check_sql = "SELECT * FROM student2 WHERE email='$email'";
    $check_result = mysqli_query($con, $check_sql);

    if(mysqli_num_rows($check_result) > 0){
        $otp = rand(1000,9999);
        $_SESSION['reset_email'] = $email;
        $_SESSION['reset_otp']   = $otp;

        $mail = new PHPMailer(true);
        try {
            $mail->isSMTP();
            $mail->Host = 'smtp.gmail.com';
            $mail->SMTPAuth = true;
            $mail->Username = 'vishalkumar7970751360@gmail.com';       // your Gmail
            $mail->Password = 'zfhx pemh vrft rrwy';         // Gmail App Password
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Port = 587;

            $mail->setFrom('yourgmail@gmail.com', 'Student Management System');
            $mail->addAddress($email);
            $mail->Subject = 'Password Reset OTP';
            $mail->Body    = "Your OTP is: $otp";

            $mail->send();
            echo "<script>alert('OTP sent to your email');</script>";
        } catch (Exception $e) {
            echo "Mailer Error: {$mail->ErrorInfo}";
        }
    } else {
        echo "<script>alert('Email not registered');</script>";
    }
}

// Step 2: Verify OTP and login
if(isset($_POST['verify_otp'])){
    $entered_otp = $_POST['otp'];
    if($entered_otp == $_SESSION['reset_otp']){
        // OTP correct → log user in
        $_SESSION['user_name'] = $_SESSION['reset_email'];
        header("Location: display.php");
        exit();
    } else {
        echo "<script>alert('Invalid OTP');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Forgot Password</title>
    <link rel="stylesheet" href="forgot.css">
</head>
<body>
   <div class="container">
     <div class="forgot">
        <h2>Forgot Password</h2>
     </div>
    <!-- Step 1: Send OTP -->
    <form method="post">
        
        <input type="email" name="email" required placeholder="Enter your email">
        <button type="submit" name="send_otp" class="otp">Send OTP</button>
    </form>

    <br><br>

    <!-- Step 2: Verify OTP -->
    <form method="post">
        
        <input type="text" name="otp" required placeholder="Enter your otp">
        <button type="submit" name="verify_otp">Verify & Login</button>
    </form>
   </div>
</body>
</html>
