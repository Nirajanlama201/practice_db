<?php
$id=$_GET['id'];
$q="UPDATE `signup_tbl` SET `status`='Deactivate' WHERE id=$id";
$con=mysqli_connect('localhost','root','');
$db=mysqli_select_db($con,"summer_project_db");
$result=mysqli_query($con,$q);
// echo "user Dectivated";
header('location:adm.php');
?>





