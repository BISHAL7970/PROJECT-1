<?php

session_start();

if (!isset($_SESSION["user_id"])) {
    header("Location: ../login.php");
    exit;
}

require_once "../config/db.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: ../refunds.php");
    exit;
}

$transactionId = intval($_POST["transaction_id"]);

$stmt = $conn->prepare(
    "SELECT amount
     FROM transactions
     WHERE id=? AND status='SUCCESS'"
);

$stmt->bind_param("i", $transactionId);

$stmt->execute();

$result = $stmt->get_result();

if ($result->num_rows === 0) {
    die("Transaction cannot be refunded.");
}

$row = $result->fetch_assoc();

$amount = $row["amount"];

$conn->begin_transaction();

try {

    $update = $conn->prepare(
        "UPDATE transactions
         SET status='REFUNDED'
         WHERE id=?"
    );

    $update->bind_param("i", $transactionId);

    $update->execute();

    $refund = $conn->prepare(
        "INSERT INTO refunds
        (transaction_id, amount, reason, status)
        VALUES (?, ?, ?, 'COMPLETED')"
    );

    $reason = "Customer refund";

    $refund->bind_param(
        "ids",
        $transactionId,
        $amount,
        $reason
    );

    $refund->execute();

    $conn->commit();

    header("Location: ../refunds.php");
    exit;

} catch (Exception $e) {

    $conn->rollback();

    die("Refund failed.");

}

?>