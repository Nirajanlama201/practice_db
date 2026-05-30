<?php
$f=fopen("data.csv","w");
$query="select * from tbl_item";
   	$con=mysqli_connect('localhost','root','');
	$db=mysqli_select_db($con,"practice_db") or die(mysqli_error($con));
	$result=mysqli_query($con,$query) or die(mysqli_error($con));
	while($row=mysqli_fetch_array($result,MYSQLI_NUM))
	{
		fputcsv($f, $row);
	}

?>
<a href="data.csv" download>click here to download</a>