<?php
include("menu.php");

if ($_SESSION['username']!='nirajan')
{
	die('this user do not have access to open this page');

}
?>
<div class="main-content">
	<p> Item Display section</p>
	<hr>
	<br>
<?php

$query="SELECT id,username,password,status FROM `tbl_users`";
$con=mysqli_connect('localhost','root','');
$db=mysqli_select_db($con,"practice_db");
$result=mysqli_query($con,$query);
 
echo "<table border=1>";
echo "<tr><th>ID<th>ItemName<th>Price<th>status<th colspan=2>action</tr>";
while($data=mysqli_fetch_array($result,MYSQLI_ASSOC))
{
	echo "<tr>";
	foreach ($data as $key => $value) 
	{
		echo "<td>$value</td>";
	}
	$id=$data['id'];
	echo "<td><a href='activateuser.php?id=$id'>Activate</a></td>";
	echo "<td><a href='suspenduser.php?id=$id'>suspend</a></td>";
	echo "</tr>";
}
echo "</table>";
?>
</div>