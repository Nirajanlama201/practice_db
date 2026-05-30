<?php
$id=$_GET['id'];


$q="SELECT * FROM `tbl_item` WHERE id=$id";
$con=mysqli_connect('localhost','root','');
$db=mysqli_select_db($con,"practice_db");
$result=mysqli_query($con,$q);
$data=mysqli_fetch_array($result,MYSQLI_ASSOC);

include("menu.php")
?>

<div class="main-content">
	<p>Item insertion</p>
	<hr>
	<br>

<div class="item-display">
	<img src="images/<?php echo $data['photo']; ?>">
	<h3>name:<?php  echo $data['name']; ?></h3>
	<h3>name:<?php  echo $data['price']; ?></h3>
	<h3>name:<?php  echo $data['remarks']; ?></h3>
</div>
<a href="updateform.php?id=<?php echo$id; ?>">Edit</a>
<a href="delete.php?id=<?php echo$id; ?>" onclick=" return confirm('Are you sure to delete')">delete</a>
</div>
