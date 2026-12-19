<?php

session_start();

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}

require_once "config/db.php";

$totalTransactions = 0;
$successfulPayments = 0;
$pendingPayments = 0;
$failedPayments = 0;
$totalRevenue = 0;

$result = $conn->query(
    "SELECT COUNT(*) AS total FROM transactions"
);

if ($result) {
    $totalTransactions = $result->fetch_assoc()["total"];
}

$result = $conn->query(
    "SELECT COUNT(*) AS total FROM transactions WHERE status='SUCCESS'"
);

if ($result) {
    $successfulPayments = $result->fetch_assoc()["total"];
}

$result = $conn->query(
    "SELECT COUNT(*) AS total FROM transactions WHERE status='PENDING'"
);

if ($result) {
    $pendingPayments = $result->fetch_assoc()["total"];
}

$result = $conn->query(
    "SELECT COUNT(*) AS total FROM transactions WHERE status='FAILED'"
);

if ($result) {
    $failedPayments = $result->fetch_assoc()["total"];
}

$result = $conn->query(
    "SELECT COALESCE(SUM(amount),0) AS revenue
     FROM transactions
     WHERE status='SUCCESS'"
);

if ($result) {
    $totalRevenue = $result->fetch_assoc()["revenue"];
}

$recent = $conn->query(
    "SELECT *
     FROM transactions
     ORDER BY id DESC
     LIMIT 8"
);

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>Dashboard - PayAdmin</title>

<link rel="stylesheet"
href="assets/css/style.css">

</head>

<body>

<div class="layout">

    <?php include "sidebar.php"; ?>

    <main class="main">

        <header class="topbar">

            <div>

                <h2>Dashboard</h2>

                <p>
                    Welcome back,
                    <?= htmlspecialchars($_SESSION["user_name"]) ?>
                </p>

            </div>

            <div class="profile">

                <div class="avatar">
                    <?= strtoupper(substr($_SESSION["user_name"], 0, 1)) ?>
                </div>

                <span>
                    <?= htmlspecialchars($_SESSION["user_name"]) ?>
                </span>

            </div>

        </header>

        <section class="stats-grid">

            <div class="stat-card">

                <div class="stat-icon blue">💰</div>

                <div>
                    <p>Total Revenue</p>

                    <h2>
                        ₹<?= number_format($totalRevenue, 2) ?>
                    </h2>
                </div>

            </div>

            <div class="stat-card">

                <div class="stat-icon green">✓</div>

                <div>
                    <p>Successful</p>

                    <h2><?= $successfulPayments ?></h2>
                </div>

            </div>

            <div class="stat-card">

                <div class="stat-icon orange">⏳</div>

                <div>
                    <p>Pending</p>

                    <h2><?= $pendingPayments ?></h2>
                </div>

            </div>

            <div class="stat-card">

                <div class="stat-icon red">✕</div>

                <div>
                    <p>Failed</p>

                    <h2><?= $failedPayments ?></h2>
                </div>

            </div>

        </section>

        <section class="dashboard-grid">

            <div class="panel">

                <div class="panel-header">

                    <div>
                        <h3>Recent Transactions</h3>
                        <p>Latest payment activity</p>
                    </div>

                    <a href="transactions.php"
                       class="outline-btn">
                        View All
                    </a>

                </div>

                <div class="table-container">

                    <table>

                        <thead>

                            <tr>

                                <th>Order ID</th>
                                <th>Customer</th>
                                <th>Amount</th>
                                <th>Method</th>
                                <th>Status</th>

                            </tr>

                        </thead>

                        <tbody>

                        <?php while ($row = $recent->fetch_assoc()): ?>

                            <tr>

                                <td>
                                    <?= htmlspecialchars($row["order_id"]) ?>
                                </td>

                                <td>
                                    <div class="customer">
                                        <div class="small-avatar">
                                            <?= strtoupper(substr($row["customer_name"], 0, 1)) ?>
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

                            </tr>

                        <?php endwhile; ?>

                        </tbody>

                    </table>

                </div>

            </div>

            <div class="panel">

                <div class="panel-header">

                    <div>
                        <h3>Quick Actions</h3>
                        <p>Manage your gateway</p>
                    </div>

                </div>

                <div class="quick-actions">

                    <a href="payment.php" class="quick-card">
                        <span>💳</span>
                        <strong>Create Payment</strong>
                        <small>Generate new transaction</small>
                    </a>

                    <a href="transactions.php" class="quick-card">
                        <span>📊</span>
                        <strong>Transactions</strong>
                        <small>View payment history</small>
                    </a>

                    <a href="customers.php" class="quick-card">
                        <span>👥</span>
                        <strong>Customers</strong>
                        <small>Manage customers</small>
                    </a>

                    <a href="refunds.php" class="quick-card">
                        <span>↩️</span>
                        <strong>Refunds</strong>
                        <small>Manage refunds</small>
                    </a>

                </div>

            </div>

        </section>

    </main>

</div>

<script src="assets/js/app.js"></script>

</body>
</html>