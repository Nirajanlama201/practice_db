<?php
$file1=fopen("data.txt", "r");
$file2=fopen("data.txt", "w");

while (!feof($file1))
 {
	$content=fgetc($file1);
	{
		$content=fgetc($file1);
		fwrite($file2, $content);
	}
	fclose($file2);
	fclose($file1);
	echo "success";
}

?>