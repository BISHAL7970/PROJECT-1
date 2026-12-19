<?php
include("connect.php");
$id = $_GET['updateid']; // patient id from URL

// fetch existing data
$sql = "SELECT * FROM patients WHERE id=$id";
$result = mysqli_query($con, $sql);
$row = mysqli_fetch_assoc($result);

$name = $row['name'];
$age = $row['age'];
$gender = $row['gender'];
$mobile = $row['mobile'];
$disease = $row['disease'];

if(isset($_POST['update'])){
    $name = $_POST['name'];
    $age = $_POST['age'];
    $gender = $_POST['gender'];
    $mobile = $_POST['mobile'];
    $disease = $_POST['disease'];

    $sql = "UPDATE patients SET name='$name', age='$age', gender='$gender', mobile='$mobile', disease='$disease' WHERE id=$id";
    if(mysqli_query($con, $sql)){
        header("Location: dashboard.php?section=patients");
    } else {
        echo "Error: " . mysqli_error($con);
    }
}
?>
<link rel="stylesheet" href="style.css">
<div class="container">
    <h2>Update Patient</h2>
    <form method="post">
        <input type="text" name="name" value="<?php echo $name; ?>"><br>
        <input type="number" name="age" value="<?php echo $age; ?>"><br>
        <input type="text" name="gender" value="<?php echo $gender; ?>"><br>
        <input type="text" name="mobile" value="<?php echo $mobile; ?>"><br>
        <input type="text" name="disease" value="<?php echo $disease; ?>"><br>
        <button name="update">Update Patient</button>
    </form>
</div>
