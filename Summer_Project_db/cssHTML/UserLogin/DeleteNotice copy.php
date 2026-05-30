<?php
$id=$_GET['id'];
$q="DELETE FROM `notice_tbl` WHERE id=$id";
include('connection.php');
$result=mysqli_query($con,$q);
header('location:NoticePost.php');
?>