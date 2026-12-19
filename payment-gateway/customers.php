
<?php
include_once "./config/db.php";
$customers = $conn->query(
    "SELECT
        customer_email,
        MAX(customer_name) AS customer_name,
        COUNT(*) AS total_orders,
        SUM(
            CASE
                WHEN status = 'SUCCESS'
                THEN amount
                ELSE 0
            END
        ) AS total_spent
     FROM transactions
     GROUP BY customer_email
     ORDER BY total_spent DESC"
);
?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>Customers</title>

<link rel="stylesheet"
href="assets/css/style.css">

</head>

<body>

<div class="layout">

<?php include "sidebar.php"; ?>

<main class="main">

<header class="topbar">

<div>

<h2>Customers</h2>

<p>
Manage your customers
</p>

</div>

</header>

<div class="panel">

<div class="table-container">

<table>

<thead>

<tr>

<th>Customer</th>
<th>Email</th>
<th>Orders</th>
<th>Total Spent</th>
<th>Customer Type</th>

</tr>

</thead>

<tbody>

<?php while ($row = $customers->fetch_assoc()): ?>

<tr>

<td>

<div class="customer">

<div class="small-avatar">

<?= strtoupper(
substr($row["customer_name"], 0, 1)
) ?>

</div>

<strong>
<?= htmlspecialchars($row["customer_name"]) ?>
</strong>

</div>

</td>

<td>
<?= htmlspecialchars($row["customer_email"]) ?>
</td>

<td>
<?= $row["total_orders"] ?>
</td>

<td>
₹<?= number_format($row["total_spent"], 2) ?>
</td>

<td>

<?php

if ($row["total_spent"] >= 5000) {
    echo '<span class="status success">Premium</span>';
} else {
    echo '<span class="status pending">Regular</span>';
}

?>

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