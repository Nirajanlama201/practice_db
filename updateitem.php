<?php


include("menu.php");
$id=$_POST['id'];

$itemname=$_POST['itemname'];
$price=$_POST['price'];
$photo=$_FILES['photo']['name'];
$remarks=$_POST['remarks'];



$query="UPDATE `tbl_item` SET `name`='$itemname',`price`='$price',`photo`='$photo',`remarks`='$remarks' WHERE id=$id";

//uploading files to the server folder
move_uploaded_file($_FILES['photo']['tmp_name'], "images/$photo");

$con=mysqli_connect('localhost','root','');
$db=mysqli_select_db($con,"practice_db") or die(mysqli_error($con));
$result=mysqli_query($con,$query) or die(mysqli_error($con));
echo "data updated";


?>