<?php
session_start();
require_once "config/db.php";
$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";

    $stmt = $conn->prepare("SELECT id,name,email,password FROM users WHERE email=? LIMIT 1");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $user = $stmt->get_result()->fetch_assoc();

    if ($user && password_verify($password, $user["password"])) {
        session_regenerate_id(true);
        $_SESSION["admin_id"] = $user["id"];
        $_SESSION["admin_name"] = $user["name"];
        header("Location: dashboard.php");
        exit;
    }
    $error = "Invalid email or password.";
}
?>
<!doctype html><html><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>PayAdmin Login</title><link rel="stylesheet" href="assets/css/style.css"></head>
<body class="login-body"><div class="login-card"><div class="logo">💳</div><h1>PayAdmin</h1><p>Payment Gateway Management</p>
<?php if($error): ?><div class="alert error"><?=htmlspecialchars($error)?></div><?php endif; ?>
<form method="post"><label>Email</label><input type="email" name="email" required><label>Password</label><input type="password" name="password" required><button class="btn primary">Login</button></form>
<div class="demo">Demo: admin@example.com / Bishal@12</div></div></body></html>