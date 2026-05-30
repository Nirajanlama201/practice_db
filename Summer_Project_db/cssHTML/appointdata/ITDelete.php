<?php
$id=$_GET['id'];
$q="DELETE FROM `bookings` WHERE id=$id";
include('connection.php');
$result=mysqli_query($con,$q);
header('location:AppointmentDisplay.php');
?>