<?php
include("SummerProject_Menu.php");
$email = $_POST['email'];
$query = "INSERT INTO `foot_email_tbl`(`email`) VALUES ('$email')";
$connect = mysqli_connect('localhost', 'root', '');
$db = mysqli_select_db($connect, "summer_project_db");
$result = mysqli_query($connect, $query);
echo "success";
?>