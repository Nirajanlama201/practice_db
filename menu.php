<?php
session_start();
if(!isset($_SESSION['username']))
{
	//die('you are not loged in');

	header('location:loginform.php');
}
?>

<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title></title>
	<style type="text/css">
		*{
			font-size:19px;
		}
		.nav-bar{
			display: block;
			background-color: #00ffff;
			color: white;
			padding: 10px;
		}
		.nav-bar p{
			display: inline-block;
		}
		.nav-bar a{
			float: right;
		}
		.left-menu{
			display: block;
			width: 25%;
			float: left;
		}
		.left-menu a{
			display: block;
			padding: 10px;
			text-decoration: none;
		}
		.left-menu a:hover{
			background-color: orangered;
		}
		.main-content{
			width: 74%;
			float: right;
		}
		.main-content table{
			border-collapse: collapse;
			background-color: pink;
			width: 90%;
		}
		.main-content table td,.main-content table th{
			padding: 8px;
		}
		.main-content table tr:nth-child(even){
			background-color:rgba(0,255,0,0.1);
		}
		.main-content form input[type='text'],.main-content form input[type='number'],.main-content form input[type='file'],.main-content form input[type='password']{
			display: block;
			padding: 3px;
			min-width: 50%;
		}
		.main-content form .button{
			display: inline-block;
			padding: 10px;
			color: white;
			border:none;
			text-transform: uppercase;
			cursor: pointer;
			margin: 4px;
		}
		.item-display img{
			display: block;
			height: 300px;
			width: 300px;
		}
	</style>
</head>
<body>
<div class="nav-bar">
	<p>welcome|<?php echo $_SESSION['username']?></p>
	<a href="logout.php">logout</a>
</div>
<div class="left-menu">
	<a href="itemform.php">InsertItem</a>
	<a href="display.php">DisplayItem</a>
	<a href="signup.php">Sign up</a>
	<a href="display_user.php">Display user</a>
	<a href="">Purchase</a>
	<a href="">Sales</a>
	<a href="">Report</a>
</div>
