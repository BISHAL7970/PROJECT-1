<?php

session_start();
require_once "config/db.php";

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $email = trim($_POST["email"]);
    $password = $_POST["password"];

    $passwordHash = md5($password);

    $stmt = $conn->prepare(
        "SELECT id, name, email FROM users WHERE email = ? AND password = ?"
    );

    $stmt->bind_param("ss", $email, $passwordHash);
    $stmt->execute();

    $result = $stmt->get_result();

    if ($result->num_rows === 1) {

        $user = $result->fetch_assoc();

        $_SESSION["user_id"] = $user["id"];
        $_SESSION["user_name"] = $user["name"];
        $_SESSION["user_email"] = $user["email"];

        header("Location: dashboard.php");
        exit;

    } else {
        $error = "Invalid email or password.";
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Payment Gateway - Login</title>

<link rel="stylesheet" href="assets/css/style.css">

</head>

<body class="login-body">

<div class="login-container">

    <div class="login-card">

        <div class="login-logo">
            💳
        </div>

        <h1>PayAdmin</h1>

        <p class="login-subtitle">
            Payment Gateway Dashboard
        </p>

        <?php if ($error): ?>

            <div class="alert error">
                <?= htmlspecialchars($error) ?>
            </div>

        <?php endif; ?>

        <form method="POST">

            <label>Email</label>

            <input
                type="email"
                name="email"
                placeholder="Enter email"
                required
            >

            <label>Password</label>

            <input
                type="password"
                name="password"
                placeholder="Enter password"
                required
            >

            <button type="submit" class="primary-btn">
                Login
            </button>

        </form>

        <div class="demo-login">
            Demo Login<br>
            <b>bishal@gmail.com</b><br>
            <b>Bishal@12</b>
        </div>

    </div>

</div>

</body>
</html>