<?php
include("connect.php");

if(isset($_POST['add'])){
    $name = $_POST['name'];
    $specialization = $_POST['specialization'];
    $mobile = $_POST['mobile'];

    $sql = "INSERT INTO doctors (name, specialization, mobile) 
            VALUES ('$name','$specialization','$mobile')";
    mysqli_query($con, $sql);

    header("Location: dashboard.php");
}
?>
<link rel="stylesheet" href="style.css">
<div class="container">
    <h2>Add Doctor</h2>
    <form method="post">
        <input type="text" name="name" placeholder="Doctor Name"><br>
        <input type="text" name="specialization" placeholder="Specialization"><br>
        <input type="text" name="mobile" placeholder="Mobile"><br>
        <button name="add">Add Doctor</button>
    </form>
</div>
