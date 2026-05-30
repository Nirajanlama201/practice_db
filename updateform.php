<?php
include("menu.php");
$id=$_GET['id'];



$q="SELECT * FROM `tbl_item` WHERE id=$id";
$con=mysqli_connect('localhost','root','');
$db=mysqli_select_db($con,"practice_db");
$result=mysqli_query($con,$q);
$data=mysqli_fetch_array($result,MYSQLI_ASSOC);
?>

<div class="main-content">
	<p>Item update</p>
	<hr>
	<br>
	<fieldset>
<form action="updateitem.php" method="post" enctype="multipart/form-data">

	<input type="hidden" name="id" value="<?php echo $id; ?>">
	ItemName : <input type="text" name="itemname" value="<?php echo $data['name']; ?>">
	price    : <input type="number" name="price" value="<?php echo $data['price']; ?>">
	photo    : <input type="file" name="photo" value="<?php echo $data['photo']; ?>">
	remarks  : <input type="text" name="remarks" value="<?php echo $data['remarks']; ?>">
	<input type="submit" name="btn" class="button" style="background-color: green;">
	<input type="reset" name="btn" class="button" style="background-color: blue">
	<input type="button" name="btn" class="button" value="delete" style="background-color: red;">
</form>
