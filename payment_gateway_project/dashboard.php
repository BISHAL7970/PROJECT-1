<?php
session_start(); if(!isset($_SESSION["admin_id"])){header("Location: login.php");exit;}
require_once "config/db.php";
function scalar($conn,$sql){$r=$conn->query($sql);return $r?$r->fetch_assoc():[];}
$revenue=scalar($conn,"SELECT COALESCE(SUM(amount),0) v FROM transactions WHERE status='SUCCESS'")["v"]??0;
$total=scalar($conn,"SELECT COUNT(*) v FROM transactions")["v"]??0;
$customers=scalar($conn,"SELECT COUNT(*) v FROM customers")["v"]??0;
$refunds=scalar($conn,"SELECT COUNT(*) v FROM refunds")["v"]??0;
$success=scalar($conn,"SELECT COUNT(*) v FROM transactions WHERE status='SUCCESS'")["v"]??0;
$pending=scalar($conn,"SELECT COUNT(*) v FROM transactions WHERE status='PENDING'")["v"]??0;
$failed=scalar($conn,"SELECT COUNT(*) v FROM transactions WHERE status='FAILED'")["v"]??0;
$recent=$conn->query("SELECT * FROM transactions ORDER BY id DESC LIMIT 8");
?>
<!doctype html><html><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Dashboard</title><link rel="stylesheet" href="assets/css/style.css"></head><body>
<div class="layout"><?php include "sidebar.php"; ?><main class="main"><header class="topbar"><div><h1>Dashboard</h1><p>Welcome, <?=htmlspecialchars($_SESSION["admin_name"])?></p></div><a class="btn primary" href="payment.php">+ New Payment</a></header>
<div class="cards">
<div class="card"><span>💰</span><small>Total Revenue</small><h2>₹<?=number_format($revenue,2)?></h2></div>
<div class="card"><span>💳</span><small>Transactions</small><h2><?=$total?></h2></div>
<div class="card"><span>👥</span><small>Customers</small><h2><?=$customers?></h2></div>
<div class="card"><span>↩️</span><small>Refunds</small><h2><?=$refunds?></h2></div>
</div>
<div class="grid2"><section class="panel"><h2>Payment Status</h2><div class="bars">
<div><label>Success <b><?=$success?></b></label><progress max="<?=max(1,$total)?>" value="<?=$success?>"></progress></div>
<div><label>Pending <b><?=$pending?></b></label><progress max="<?=max(1,$total)?>" value="<?=$pending?>"></progress></div>
<div><label>Failed <b><?=$failed?></b></label><progress max="<?=max(1,$total)?>" value="<?=$failed?>"></progress></div>
</div></section><section class="panel"><h2>Quick Actions</h2><div class="quick"><a href="payment.php">💳 Create Payment</a><a href="reports.php">📈 Generate Report</a><a href="customers.php">👥 Customers</a><a href="refunds.php">↩️ Refunds</a></div></section></div>
<section class="panel"><div class="panel-head"><div><h2>Recent Transactions</h2><p>Latest payment activity</p></div><a href="transactions.php">View all →</a></div><div class="table-wrap"><table><tr><th>Order</th><th>Customer</th><th>Amount</th><th>Method</th><th>Status</th></tr>
<?php while($r=$recent->fetch_assoc()): ?><tr><td><?=htmlspecialchars($r["order_id"])?></td><td><?=htmlspecialchars($r["customer_name"])?></td><td>₹<?=number_format($r["amount"],2)?></td><td><?=htmlspecialchars($r["payment_method"])?></td><td><span class="status <?=strtolower($r["status"])?>"><?=$r["status"]?></span></td></tr><?php endwhile; ?>
</table></div></section></main></div></body></html>