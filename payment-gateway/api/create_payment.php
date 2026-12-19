<?php

session_start();

if (!isset($_SESSION["user_id"])) {
    header("Location: ../login.php");
    exit;
}

require_once "../config/db.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: ../payment.php");
    exit;
}

$name = trim($_POST["customer_name"]);
$email = trim($_POST["customer_email"]);
$amount = floatval($_POST["amount"]);
$method = trim($_POST["payment_method"]);

if ($name === "" || $email === "" || $amount <= 0 || $method === "") {
    die("Invalid payment information.");
}

$orderId = "ORD" . time() . rand(100, 999);

/*
    Demo behavior:
    80% SUCCESS
    10% PENDING
    10% FAILED
*/

$random = rand(1, 10);

if ($random <= 8) {
    $status = "SUCCESS";
} elseif ($random == 9) {
    $status = "PENDING";
} else {
    $status = "FAILED";
}

$stmt = $conn->prepare(
    "INSERT INTO transactions
    (order_id, customer_name, customer_email, amount,
     payment_method, status)
     VALUES (?, ?, ?, ?, ?, ?)"
);

$stmt->bind_param(
    "sssdss",
    $orderId,
    $name,
    $email,
    $amount,
    $method,
    $status
);

if ($stmt->execute()) {

    if ($status === "SUCCESS") {
        header("Location: ../transactions.php?success=1");
    } elseif ($status === "FAILED") {
        header("Location: ../transactions.php?failed=1");
    } else {
        header("Location: ../transactions.php?pending=1");
    }

    exit;

} else {

    die("Payment processing failed.");

}

?>