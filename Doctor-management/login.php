<?php
session_start();
include("connect.php");

if(isset($_POST['login'])){
    $email = $_POST['email'];
    $pwd   = $_POST['password'];

    $sql = "SELECT * FROM users WHERE email='$email' AND password='$pwd'";
    $result = mysqli_query($con, $sql);

    if(mysqli_num_rows($result) > 0){
        $row = mysqli_fetch_assoc($result);
        $_SESSION['user_name'] = $row['name'];
        $_SESSION['role'] = $row['role'];
        header("Location: dashboard.php");
    } else {
        echo "<script>alert('Invalid login');</script>";
    }
}
?>
<link rel="stylesheet" href="style.css">
<div class="container">
    <h2>Hospital Login</h2>
    <form method="post">
        <input type="text" name="email" placeholder="Email"><br>
        <input type="password" name="password" placeholder="Password"><br>
        <button name="login">Login</button>
        <h2>email:admin@gmail.com password:admin123</h2>
    </form>
</div>
