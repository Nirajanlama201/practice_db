<?php
$id=$_GET['id'];
$q="UPDATE `bookings` SET `Status`='Pass' WHERE id=$id";
include('connection.php');
$result=mysqli_query($con,$q);
header('location:bookingsDisplay.php');

?>