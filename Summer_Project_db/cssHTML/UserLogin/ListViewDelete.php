<?php
$id=$_GET['id'];
$query="DELETE FROM `apply_job_db` WHERE  id=$id";
include('connection.php');
$result=mysqli_query($con,$query);
header('location:display_Apply_details.php');
?>