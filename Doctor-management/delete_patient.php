<?php
include("connect.php");
$id = $_GET['deleteid']; // patient id from URL

$sql = "DELETE FROM patients WHERE id=$id";
if(mysqli_query($con, $sql)){
    header("Location: dashboard.php?section=patients");
} else {
    echo "Error: " . mysqli_error($con);
}
?>
