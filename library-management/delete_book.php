<?php
include("connect.php");
$id = $_GET['deleteid'];

$sql = "DELETE FROM books WHERE id=$id";
mysqli_query($con, $sql);

header("Location: dashboard.php");
?>
