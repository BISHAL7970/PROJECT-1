<?php
include("connect.php");
$id = $_GET['updateid'];

$sql = "SELECT * FROM books WHERE id=$id";
$result = mysqli_query($con, $sql);
$row = mysqli_fetch_assoc($result);

if(isset($_POST['update'])){
    $title = $_POST['title'];
    $author = $_POST['author'];
    $publisher = $_POST['publisher'];
    $year = $_POST['year'];
    $isbn = $_POST['isbn'];

    $sql = "UPDATE books SET title='$title', author='$author', publisher='$publisher', year='$year', isbn='$isbn' WHERE id=$id";
    mysqli_query($con, $sql);

    header("Location: dashboard.php");
}
?>
<link rel="stylesheet" href="style.css">
<div class="container">
    <h2>Update Book</h2>
    <form method="post">
        <input type="text" name="title" value="<?php echo $row['title']; ?>"><br>
        <input type="text" name="author" value="<?php echo $row['author']; ?>"><br>
        <input type="text" name="publisher" value="<?php echo $row['publisher']; ?>"><br>
        <input type="number" name="year" value="<?php echo $row['year']; ?>"><br>
        <input type="text" name="isbn" value="<?php echo $row['isbn']; ?>"><br>
        <button name="update">Update Book</button>
    </form>
</div>
