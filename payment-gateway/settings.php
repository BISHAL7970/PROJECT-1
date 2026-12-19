<?php

session_start();

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>Settings</title>

<link rel="stylesheet"
href="assets/css/style.css">

</head>

<body>

<div class="layout">

<?php include "sidebar.php"; ?>

<main class="main">

<header class="topbar">

<div>

<h2>Settings</h2>

<p>
Configure your payment gateway
</p>

</div>

</header>

<div class="settings-grid">

<div class="panel">

<h3>Gateway Configuration</h3>

<p class="muted">
Demo configuration
</p>

<div class="form-group">

<label>Gateway Name</label>

<input
type="text"
value="PayAdmin"
readonly>

</div>

<div class="form-group">

<label>Environment</label>

<select>

<option>Sandbox / Demo</option>

<option>Production</option>

</select>

</div>

<div class="form-group">

<label>Currency</label>

<select>

<option>INR - Indian Rupee</option>

<option>USD - US Dollar</option>

</select>

</div>

<button class="primary-btn"
onclick="saveSettings()">

Save Settings

</button>

</div>

<div class="panel">

<h3>Payment Methods</h3>

<p class="muted">
Available payment methods
</p>

<div class="method-row">

<span>📱 UPI</span>

<label class="switch">
<input type="checkbox" checked>
<span></span>
</label>

</div>

<div class="method-row">

<span>💳 Card</span>

<label class="switch">
<input type="checkbox" checked>
<span></span>
</label>

</div>

<div class="method-row">

<span>🏦 Net Banking</span>

<label class="switch">
<input type="checkbox" checked>
<span></span>
</label>

</div>

<div class="method-row">

<span>👛 Wallet</span>

<label class="switch">
<input type="checkbox">
<span></span>
</label>

</div>

</div>

</div>

</main>

</div>

<script src="assets/js/app.js"></script>

</body>
</html>