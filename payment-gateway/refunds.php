<?php

session_start();

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}

require_once "config/db.php";

$transactions = $conn->query(
    "SELECT * FROM transactions
     WHERE status='SUCCESS'
     ORDER BY id DESC"
);

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>Refunds</title>

<link rel="stylesheet"
href="assets/css/style.css">

</head>

<body>

<div class="layout">

<?php include "sidebar.php"; ?>

<main class="main">

<header class="topbar">

<div>

<h2>Refund Management</h2>

<p>
Manage successful transactions
</p>

</div>

</header>

<div class="panel">

<div class="table-container">

<table>

<thead>

<tr>

<th>Order ID</th>
<th>Customer</th>
<th>Amount</th>
<th>Status</th>
<th>Action</th>

</tr>

</thead>

<tbody>

<?php while ($row = $transactions->fetch_assoc()): ?>

<tr>

<td>
<?= htmlspecialchars($row["order_id"]) ?>
</td>

<td>
<?= htmlspecialchars($row["customer_name"]) ?>
</td>

<td>
₹<?= number_format($row["amount"], 2) ?>
</td>

<td>
<span class="status success">
PAID
</span>
</td>

<td>

<form method="POST"
action="api/refund.php"
onsubmit="return confirmRefund()">

<input
type="hidden"
name="transaction_id"
value="<?= $row["id"] ?>">

<button class="danger-btn">
Refund
</button>

</form>

</td>

</tr>

<?php endwhile; ?>

</tbody>

</table>

</div>

</div>

</main>

</div>

<script src="assets/js/app.js"></script>

</body>
</html>