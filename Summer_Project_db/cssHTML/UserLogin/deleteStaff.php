<?php
$id=$_GET['id'];
$query="DELETE FROM `signup_tbl` WHERE id=$id";
include('connection.php');
$result=mysqli_query($con,$query);
header('location:adm.php');
?>