<?php
$data= array(
	array('ram','ktm','89998999'),
	array('shyam','ktm','89998999'),
	array('hari','ktm','89998999'),
	array('gita','ktm','89998999'),
	array('sita','ktm','89998999'),
	array('krishna','ktm','89998999'),
	array('rama','ktm','89998999')
);
$file=fopen("data.csv","w");
foreach ($data as $value) 
{
	fputcsv($file, $value);
}
echo "file created";
fclose($file);
?>