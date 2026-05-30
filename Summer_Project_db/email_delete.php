<?php
include ('menu.php');
$id=$_GET['id'];
$q="DELETE FROM `foot_email_tbl` WHERE id=$id";
$con=mysqli_connect('localhost','root','');
$db=mysqli_select_db($con,"summer_project_db");
$result=mysqli_query($con,$q);
// echo 'Item deleted';
header('location:display_email.php');
?>
