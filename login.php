<?php
$username=$_POST['username'];
$password=$_POST['password'];
$unencryptedpass=$password;
$password=md5($password);

$query="SELECT * FROM `tbl_users` WHERE username='$username' and password='$password' and status='active'";
$con=mysqli_connect('localhost','root','');
$db=mysqli_select_db($con,"practice_db") or die(mysqli_error($con));
$result=mysqli_query($con,$query) or die(mysqli_error($con));

$rows=mysqli_affected_rows($con);

if ($rows==0) {
	echo "either username or password is wrong or you are not active user";
}
else{ 


	if (isset($_POST['chk_remember'])) 
	{
		setcookie("username",$username,time()+60);
		setcookie("password",$unencryptedpass,time()+60);

	}
	session_start();
	$_SESSION['username']=$username;
	header('location:menu.php');
}
?>