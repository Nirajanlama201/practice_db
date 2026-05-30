<?php
include("menu.php");
?>
<div class="main-content">
	<p> Item Display section</p>
	<hr>
	<br>
<?php

$query="SELECT id,name,price,remarks FROM `tbl_item`";
$con=mysqli_connect('localhost','root','');
$db=mysqli_select_db($con,"practice_db");
$result=mysqli_query($con,$query);
 
echo "<table border=1>";
echo "<tr><th>ID<th>ItemName<th>Price<th>Remarks<th>action</tr>";
while($data=mysqli_fetch_array($result,MYSQLI_ASSOC))
{
	echo "<tr>";
	foreach ($data as $key => $value) {
		echo "<td>$value</td>";
	}
	$id=$data['id'];
	echo "<td><a href='itemview.php?id=$id'>view</a></td>";
	echo "</tr>";
}
echo "</table>";
echo "<h3><a href='createitemscsv.php'>Download</a>";
?>
</div>