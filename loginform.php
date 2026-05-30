<?php
$username='';
$password='';

if (isset($_COOKIE['username'])) 
{
	$username=$_COOKIE['username'];
}
if (isset($_COOKIE['password'])) 
{
	$password=$_COOKIE['password'];
}
?>

<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title></title>
</head>
<body>
<form action="login.php" method="post">
	<label>username</label>
	<input type="text" name="username" value="<?php echo $username; ?>"><br>
	<label>password</label>
	<input type="password" name="password" value="<?php echo $password; ?>"><br>

	<input type="checkbox" name="chk_remember">remember user
	<br>
	<input type="submit" name="btn">
</form>
</body>
</html>