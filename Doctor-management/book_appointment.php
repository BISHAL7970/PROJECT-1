<?php
include("connect.php");
if(isset($_POST['book'])){
    $patient_id = $_POST['patient_id'];
    $doctor_id = $_POST['doctor_id'];
    $date = $_POST['date'];
    $time = $_POST['time'];

    $sql = "INSERT INTO appointments (patient_id, doctor_id, date, time) 
            VALUES ('$patient_id','$doctor_id','$date','$time')";
    mysqli_query($con, $sql);
    header("Location: dashboard.php");
}
?>
<link rel="stylesheet" href="style.css">
<div class="container">
    <h2>Book Appointment</h2>
    <form method="post">
        <input type="number" name="patient_id" placeholder="Patient ID"><br>
        <input type="number" name="doctor_id" placeholder="Doctor ID"><br>
        <input type="date" name="date"><br>
        <input type="time" name="time"><br>
        <button name="book">Book Appointment</button>
    </form>
</div>
