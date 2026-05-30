<?php

$name = $_POST['name'];
$number = $_POST['contact'];
$email = $_POST['email'];
$textfield = $_POST['textf'];

$query = "INSERT INTO `contact_details_tbl`(`Name`, `Contact Number`, `Email Address`, `Feedback`) VALUES ('$name',$number,'$emai','$textfield')";
$connect = mysqli_connect('localhost', 'root', '');
$db = mysqli_select_db($connect, "summer_project_db");
$result = mysqli_query($connect, $query);
echo "success";
?>