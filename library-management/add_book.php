<?php
include("connect.php");

if(isset($_POST['add'])){
    $title = $_POST['title'];
    $author = $_POST['author'];
    $publisher = $_POST['publisher'];
    $year = $_POST['year'];
    $isbn = $_POST['isbn'];

    $sql = "INSERT INTO books (title, author, publisher, year, isbn) 
            VALUES ('$title','$author','$publisher','$year','$isbn')";
    mysqli_query($con, $sql);

    header("Location: dashboard.php");
}
?>
<link rel="stylesheet" href="style.css">
<div class="container">
    <h2>Add Book</h2>
    <form method="post">
        <input type="text" name="title" placeholder="Book Title"><br>
        <input type="text" name="author" placeholder="Author"><br>
        <input type="text" name="publisher" placeholder="Publisher"><br>
        <input type="number" name="year" placeholder="Year"><br>
        <input type="text" name="isbn" placeholder="ISBN"><br>
        <button name="add">Add Book</button>
    </form>
</div>
