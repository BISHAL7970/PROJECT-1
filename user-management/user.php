<?php
include 'connect.php';
if(isset($_POST['submit'])){
  $name = $_POST['name'];
  $email = $_POST['email'];
  $mobile = $_POST['mobile'];
  $password = $_POST['password'];

  $image = $_FILES['image']['name'];
  $tmp_name = $_FILES['image']['tmp_name'];
  $target = "uploads/".$image;

  // Check if email already exists
  $check_sql = "SELECT * FROM student2 WHERE email='$email'";
  $check_result = mysqli_query($con, $check_sql);

  if(mysqli_num_rows($check_result) > 0){
      echo "<script>alert('User already exists with this email');</script>";
  } else {
      if(move_uploaded_file($tmp_name, $target)){
        $sql = "INSERT INTO student2 (name,email,mobile,password,image)
                VALUES ('$name','$email','$mobile','$password','$image')";
        $result = mysqli_query($con,$sql);
        if($result){
          header('location:login.php');
          exit();
        } else {
          echo "Error: " . mysqli_error($con);
        }
      } else {
        echo "Image upload failed!";
      }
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
    <link rel="stylesheet" href="./css/style.css">
</head>

<body>
    <div class="container">
      <div class="form">
        <h2>Google Form</h2>
      </div>
        <form method="post" enctype="multipart/form-data">
  <div class="mb-3">
    <label for="name" class="form-label">Enter Your name</label>
    <input type="text" class="form-control" name="name" required> 
  </div>
  <div class="mb-3">
    <label for="email" class="form-label">Enter Your email</label>
    <input type="email" class="form-control"name="email" required> 
  </div>
  <div class="mb-3">
    <label for="mobile" class="form-label">Enter Your mobile number</label>
    <input type="phone" class="form-control"name="mobile" required> 
  </div>
  <div class="mb-3">
    <label for="password" class="form-label">Enter Your password</label>
    <input type="password" class="form-control"name="password" required> 
  </div>
  <div class="mb-3">
    <label for="image" class="form-label">Upload image</label>
    <input type="file" class="form-control"name="image"> 
  </div>
  
  <button type="submit" class="btn btn-primary" name="submit">Submit</button>
  
</form>

    </div>
</body>
</html>