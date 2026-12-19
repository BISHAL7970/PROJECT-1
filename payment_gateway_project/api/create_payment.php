<?php
session_start(); if(!isset($_SESSION["admin_id"])){header("Location: ../login.php");exit;}
require_once "../config/db.php";
$name=trim($_POST["customer_name"]??""); $email=trim($_POST["customer_email"]??""); $phone=trim($_POST["phone"]??"");
$amount=(float)($_POST["amount"]??0); $method=trim($_POST["payment_method"]??"");
if($name===""||!filter_var($email,FILTER_VALIDATE_EMAIL)||$amount<=0||$method==="") die("Invalid payment data.");
$stmt=$conn->prepare("INSERT INTO customers(name,email,phone,password) VALUES(?,?,?,'')");
$stmt->bind_param("sss",$name,$email,$phone); $stmt->execute();
$order="ORD".date("YmdHis").random_int(100,999);
$status=["SUCCESS","SUCCESS","SUCCESS","PENDING","FAILED"][random_int(0,4)];
$stmt=$conn->prepare("INSERT INTO transactions(order_id,customer_name,customer_email,amount,payment_method,status) VALUES(?,?,?,?,?,?)");
$stmt->bind_param("sssdss",$order,$name,$email,$amount,$method,$status); $stmt->execute(); $tid=$stmt->insert_id;
$ref="PAY".date("YmdHis").random_int(1000,9999);
$stmt=$conn->prepare("INSERT INTO payments(transaction_id,payment_reference,gateway,currency) VALUES(?,?,?,?)");
$gateway="Demo Gateway"; $currency="INR"; $stmt->bind_param("isss",$tid,$ref,$gateway,$currency); $stmt->execute();
header("Location: ../receipt.php?id=".$tid); exit;
?>