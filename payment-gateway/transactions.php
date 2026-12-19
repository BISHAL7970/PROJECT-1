<?php

session_start();

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}

require_once "config/db.php";

$search = "";

if (isset($_GET["search"])) {
    $search = trim($_GET["search"]);
}

if ($search !== "") {

    $searchValue = "%" . $search . "%";

    $stmt = $conn->prepare(
        "SELECT * FROM transactions
         WHERE order_id LIKE ?
         OR customer_name LIKE ?
         OR customer_email LIKE ?
         ORDER BY id DESC"
    );

    $stmt->bind_param(
        "sss",
        $searchValue,
        $searchValue,
        $searchValue
    );

    $stmt->execute();

    $transactions = $stmt->get_result();

} else {

    $transactions = $conn->query(
        "SELECT * FROM transactions ORDER BY id DESC"
    );

}

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>Transactions</title>

<link rel="stylesheet"
href="assets/css/style.css">

</head>

<body>

<div class="layout">

<?php include "sidebar.php"; ?>

<main class="main">

<header class="topbar">

<div>

<h2>Transactions</h2>

<p>
Complete payment transaction history
</p>

</div>

<a href="payment.php"
class="primary-btn">

+ New Payment

</a>

</header>

<?php if (isset($_GET["success"])): ?>

<div class="alert success">
Payment completed successfully.
</div>

<?php endif; ?>

<?php if (isset($_GET["failed"])): ?>

<div class="alert error">
Payment failed.
</div>

<?php endif; ?>

<?php if (isset($_GET["pending"])): ?>

<div class="alert warning">
Payment is pending.
</div>

<?php endif; ?>

<div class="panel">

<div class="filter-bar">

<form method="GET">

<input
type="text"
name="search"
value="<?= htmlspecialchars($search) ?>"
placeholder="Search order, customer or email">

<button class="outline-btn">
Search
</button>

</form>

</div>

<div class="table-container">

<table>

<thead>

<tr>

<th>ID</th>
<th>Order ID</th>
<th>Customer</th>
<th>Amount</th>
<th>Method</th>
<th>Status</th>
<th>Date</th>

</tr>

</thead>

<tbody>

<?php while ($row = $transactions->fetch_assoc()): ?>

<tr>

<td>
#<?= $row["id"] ?>
</td>

<td>
<strong>
<?= htmlspecialchars($row["order_id"]) ?>
</strong>
</td>

<td>

<div class="customer">

<div class="small-avatar">

<?= strtoupper(
substr($row["customer_name"], 0, 1)
) ?>

</div>

<div>

<strong>
<?= htmlspecialchars($row["customer_name"]) ?>
</strong>

<small>
<?= htmlspecialchars($row["customer_email"]) ?>
</small>

</div>

</div>

</td>

<td>
₹<?= number_format($row["amount"], 2) ?>
</td>

<td>
<?= htmlspecialchars($row["payment_method"]) ?>
</td>

<td>

<span class="status <?= strtolower($row["status"]) ?>">

<?= htmlspecialchars($row["status"]) ?>

</span>

</td>

<td>
<?= date("d M Y", strtotime($row["created_at"])) ?>
</td>

</tr>

<?php endwhile; ?>

</tbody>

</table>

</div>

</div>

</main>

</div>

</body>
</html>