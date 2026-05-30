<?php
$id=$_GET['id'];
$query="DELETE FROM `contact_details_tbl` WHERE  id=$id";
include('connection.php');
$result=mysqli_query($con,$query);
header('location:display_contact.php');
?>