<?php
session_start();
if (isset($_SESSION['user_name'])) {
    echo "Welcome " . $_SESSION['user_name'];
} else {
    echo "You are not logged in.";
}
?>


<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="display.css">

    
</head>
<style>
  .logout{
    padding:8px;
    border-radius:20px;
    background-color:red;
    color:black;
    margin:20px;
    
  }
  a{
    text-decoration:none;
  }
  .add{
    border-radius:20px;
    padding:10px;
  }
</style>
<body>
    <div class="container">
        <button class="btn btn-primary my-5 add">
            <a href="user.php" class="text-light">Add User</a></button>
            <button class="logout"><a href="login.php">Log Out</a></button>
            <table class="table">
  <thead>
    <tr>
      <th scope="col">SI no</th>
      <th scope="col">Name</th>
      <th scope="col">Email</th>
      <th scope="col">Mobile</th>
      <th scope="col">Password</th>
      <th scope="col">Image</th>
      <th scope="col">Operation</th>
     
    </tr>
  </thead>
  <tbody>


<?php


?>

<?php
include 'connect.php';
$userprofile=$_SESSION['user_name'];
if($userprofile==true){

}else{
    header("location:login.php");
}

$sql = "SELECT * FROM student2";
$result = mysqli_query($con, $sql);

if ($result) {
    while ($row = mysqli_fetch_assoc($result)) {
        $id = $row['id'];
        $name = $row['name'];
        $email = $row['email'];
        $mobile = $row['mobile'];
        $password = $row['password'];
        $image=$row['image'];

       echo "<tr>
        <td>$id</td>
        <td>$name</td>
        <td>$email</td>
        <td>$mobile</td>
        <td>$password</td>
        <td><img src='uploads/$image' width='100' height='100'></td>
        <td>
          <a href='delete.php?deleteid=$id' class='btn btn-danger'>Delete</a>
          <a href='update.php?updateid=$id' class='btn btn-success'>Update</a>
        </td>
      </tr>";


              
    }
}

?>


  
</body>
</html>