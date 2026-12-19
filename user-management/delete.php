<?php
include 'connect.php';
if(isset($_GET['deleteid'])){
    $id=$_GET['deleteid'];
    $sql="delete from student2 where id=$id";
    $result=mysqli_query($con,$sql);
    
    if($result){
        header('location:display.php');
    }
}
?>