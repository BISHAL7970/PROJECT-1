

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        body{
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            background-color: rgb(247, 8, 231);
        }
        .container{
           
            padding: 20px;
            background-color: white;
            border-radius: 10px;
        }
        .login{
            display: flex;
            justify-content: center;
        }
        button{
            width: 220px;
            padding: 10px;
            background-color: rgb(247, 8, 231);
            border-radius: 10px;
            color:white;
            
        }
        input{
            width: 200px;
            padding: 10px;
            border-radius: 10px;
        }
        
    </style>
</head>
<body>
    <form method="post">
        <div class="container">
        <div class="login" style="font-weight: bolder;">Login</div>
        <br>
        <input type="text" name="name" 
        placeholder="Username">
        <br><br>
        <input type="password" name="password" placeholder="Password">
        <br><br>
       <div class="forgot" style="display:flex;justify-content: center;"> <a href="forgot.php">Forgot Password</a></div>
        <br>
        
            <button name="login">Login</button>
        <br>
        <div class="div" style="display: flex;justify-content: center;">
            <a href="user.php">New Member?Signup Here</a>
        </div>
        
    </div>
    </form>
    <script>

</script>
</body>
</html>

<?php
session_start();
include("connect.php");

if (isset($_POST['login'])) {
    $name = $_POST['name'];
    $pwd  = $_POST['password'];

    $sql = "SELECT * FROM student2 WHERE email='$name' AND password='$pwd'";
    $data = mysqli_query($con, $sql);

    if ($data) {
        $total = mysqli_num_rows($data);

        if ($total > 0) {
            $_SESSION['user_name'] = $name; // set session
            header("Location: display.php");
            exit(); // stop execution
        } else {
            echo "<script>alert('Invalid email or password');</script>";
        }
    } else {
        echo "Error: " . mysqli_error($con);
    }
}
?>
