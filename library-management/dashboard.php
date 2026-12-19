<?php
session_start();
include("connect.php");

if(!isset($_SESSION['user_name'])){
    header("Location: login.php");
    exit();
}
?>
<link rel="stylesheet" href="style.css">

<div class="navbar">
    <a href="add_book.php">Add Book</a>
    <a href="logout.php">Log Out</a>
</div>

<div class="container">
    <h2>Welcome <?php echo $_SESSION['user_name']; ?></h2>
    <h3>Book List</h3>
    <table>
        <tr>
            <th>ID</th><th>Title</th><th>Author</th><th>Publisher</th><th>Year</th><th>ISBN</th><th>Action</th>
        </tr>
        <?php
        $sql = "SELECT * FROM books";
        $result = mysqli_query($con, $sql);

        while($row = mysqli_fetch_assoc($result)){
            echo "<tr>
                    <td>".$row['id']."</td>
                    <td>".$row['title']."</td>
                    <td>".$row['author']."</td>
                    <td>".$row['publisher']."</td>
                    <td>".$row['year']."</td>
                    <td>".$row['isbn']."</td>
                    <td>
                        <a href='update_book.php?updateid=".$row['id']."'>Update</a> | 
                        <a href='delete_book.php?deleteid=".$row['id']."' onclick='return confirm(\"Are you sure?\")'>Delete</a>
                    </td>
                  </tr>";
        }
        ?>
    </table>
</div>
