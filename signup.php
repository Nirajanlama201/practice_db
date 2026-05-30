<?php
include("menu.php");

if (isset($_POST['username']) && isset($_POST['password'])) 
{
	$username=$_POST['username'];
	$password=$_POST['password'];
	$encryptedpass=md5($password);
	$query="INSERT INTO `tbl_users`(`username`, `password`, `status`) VALUES ('$username','$encryptedpass','pending')";
	$con=mysqli_connect('localhost','root','');
	$db=mysqli_select_db($con,"practice_db") or die(mysqli_error($con));
	$result=mysqli_query($con,$query) or die(mysqli_error($con));
	echo "user created";
	exit();

}
?>

<div class="main-content">
	<h3>signup user</h3>
	<hr>
<fieldset> 
<form action="" method="post">
	UserName:<input type="text" name="username">
	password:<input type="password" name="password">
<br>

	<input type="submit" name="btn" class="button" style="background-color: green;">
	<input type="reset" name="btn" class="button" style="background-color: blue;">
	<input type="button" name="btn" class="button" value="delete" style="background-color: red;">
</form>
</fieldset>
</div>
