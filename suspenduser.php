<?php


include("menu.php");
$id=$_GET['id'];

$query="UPDATE `tbl_users` SET `status`='suspend' WHERE id=$id";



$con=mysqli_connect('localhost','root','');
$db=mysqli_select_db($con,"practice_db") or die(mysqli_error($con));
$result=mysqli_query($con,$query) or die(mysqli_error($con));
echo "user suspended";


?>