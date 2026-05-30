<?php
$file=fopen("data.csv","r");
echo "<table border=1 cellspacing=0>";
while (!feof($file))
 {
	$arr=fgetcsv($file);
 	if (!$arr) 
 	{
 		die();//or continue;
 	}
		echo "<tr>";
		foreach ($arr as $value) 
		{
			echo "<td>$value</td>";
		}
		echo "</tr>";
}

	echo "</table>";

?>