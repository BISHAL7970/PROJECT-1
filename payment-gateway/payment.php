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

<title>Create Payment</title>

<link rel="stylesheet"
href="assets/css/style.css">

</head>

<body>

<div class="layout">

<?php include "sidebar.php"; ?>

<main class="main">

<header class="topbar">

<div>
<h2>Create Payment</h2>
<p>Create a new demo transaction</p>
</div>

</header>

<div class="form-panel">

<form action="api/create_payment.php"
method="POST">

<div class="form-grid">

<div class="form-group">

<label>Customer Name</label>

<input
type="text"
name="customer_name"
placeholder="Enter customer name"
required>

</div>

<div class="form-group">

<label>Email</label>

<input
type="email"
name="customer_email"
placeholder="customer@example.com"
required>

</div>

<div class="form-group">

<label>Amount</label>

<input
type="number"
name="amount"
min="1"
step="0.01"
placeholder="Enter amount"
required>

</div>

<div class="form-group">

<label>Payment Method</label>

<select name="payment_method" required>

<option value="">Select Method</option>

<option value="UPI">UPI</option>

<option value="Card">Card</option>

<option value="Net Banking">
Net Banking
</option>

<option value="Wallet">Wallet</option>

</select>

</div>

</div>

<div class="payment-note">

    <strong>Demo Payment</strong>

    <p>
        This project simulates a payment transaction.
        No real money is transferred.
    </p>

</div>

<button class="primary-btn"
type="submit">

    Process Payment

</button>

</form>

</div>

</main>

</div>

</body>
</html>