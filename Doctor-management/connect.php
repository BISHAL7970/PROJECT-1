<?php
$host = "localhost";
$user = "root";
$pass = "Bishal@12";
$db   = "hospital_db";

$con = mysqli_connect($host, $user, $pass, $db);

if(!$con){
    die("Connection failed: " . mysqli_connect_error());
}
?>
