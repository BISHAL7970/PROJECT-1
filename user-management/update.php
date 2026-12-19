<?php
include 'connect.php';
session_start();
    $userprofile=$_SESSION['user_name'];
if($userprofile==true){

}else{
    header("location:login.php");
}
$id = $_GET['updateid'];

if (isset($_POST['submit'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $mobile = $_POST['mobile'];
    $password = $_POST['password'];

    // Correct UPDATE query
    $sql = "UPDATE student2 
            SET name='$name', email='$email', mobile='$mobile', password='$password' 
            WHERE id=$id";
    
    $result = mysqli_query($con, $sql);

    if ($result) {
        header('Location: display.php');
        exit();
    } else {
        echo "Error: " . mysqli_error($con);
    }
}
?>


<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <div class="container">
        <form method="post">
  <div class="mb-3">
    <label for="name" class="form-label">Enter Your name</label>
    <input type="text" class="form-control" name="name"> 
  </div>
  <div class="mb-3">
    <label for="email" class="form-label">Enter Your email</label>
    <input type="text" class="form-control"name="email"> 
  </div>
  <div class="mb-3">
    <label for="mobile" class="form-label">Enter Your mobile number</label>
    <input type="text" class="form-control"name="mobile"> 
  </div>
  <div class="mb-3">
    <label for="password" class="form-label">Enter Your password</label>
    <input type="text" class="form-control"name="password"> 
  </div>
  
  <button type="submit" class="btn btn-primary" name="submit">Update</button>
</form>
    </div>
</body>
</html>