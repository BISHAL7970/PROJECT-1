<?php
include("connect.php");
if(isset($_POST['add'])){
    $name = $_POST['name'];
    $age = $_POST['age'];
    $gender = $_POST['gender'];
    $mobile = $_POST['mobile'];
    $disease = $_POST['disease'];

    $sql = "INSERT INTO patients (name, age, gender, mobile, disease) 
            VALUES ('$name','$age','$gender','$mobile','$disease')";
    mysqli_query($con, $sql);
    header("Location: dashboard.php");
}
?>
<link rel="stylesheet" href="style.css">
<div class="container">
    <h2>Add Patient</h2>
    <form method="post">
        <input type="text" name="name" placeholder="Patient Name"><br>
        <input type="number" name="age" placeholder="Age"><br>
        <input type="text" name="gender" placeholder="Gender"><br>
        <input type="text" name="mobile" placeholder="Mobile"><br>
        <input type="text" name="disease" placeholder="Disease"><br>
        <button name="add">Add Patient</button>
    </form>
</div>
