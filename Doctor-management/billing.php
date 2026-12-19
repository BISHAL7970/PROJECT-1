<?php
include("connect.php");
if(isset($_POST['bill'])){
    $patient_id = $_POST['patient_id'];
    $amount = $_POST['amount'];
    $date = date("Y-m-d");

    $sql = "INSERT INTO billing (patient_id, amount, date) 
            VALUES ('$patient_id','$amount','$date')";
    mysqli_query($con, $sql);
    header("Location: dashboard.php");
}
?>
<link rel="stylesheet" href="style.css">
<div class="container">
    <h2>Generate Bill</h2>
    <form method="post">
        <input type="number" name="patient_id" placeholder="Patient ID"><br>
        <input type="number" name="amount" placeholder="Amount"><br>
        <button name="bill">Generate Bill</button>
    </form>
</div>
