<?php
include ('SummerProject_Menu.php');
$id=$_GET['id'];
$q="DELETE FROM `apply_job_db` WHERE id=$id";
$con=mysqli_connect('localhost','root','');
$db=mysqli_select_db($con,"summer_project_db");
$result=mysqli_query($con,$q);

echo 'Item deleted';
?>