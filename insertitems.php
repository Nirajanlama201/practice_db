
<?php

include("menu.php");
$itemname=$_POST['itemname'];
$price=$_POST['price'];
$photo=$_POST['photo'];
$remarks=$_POST['remarks'];



$query="INSERT INTO `tbl_item`(`name`, `price`, `photo`, `remarks`) VALUES ('$itemname','$price','$photo','$remarks')";

$con=mysqli_connect('localhost','root','');
$db=mysqli_select_db($con,"practice_db") or die(mysqli_error($con));
$result=mysqli_query($con,$query) or die(mysqli_error($con));
echo "success";
?>