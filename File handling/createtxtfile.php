<?php
/*$data= array(
	array('ram','ktm'),
	array('shyam','ktm'),
	array('hari','ktm'),
	array('gita','ktm'),
	array('sita','ktm'),
	array('krishna','ktm'),
	array('rama','ktm')
);

$f=fopen("data.txt","w");
foreach ($data as $value) 
{
fwrite($f, $value);
}
echo "success";
fclose($f);*/


$f=fopen("data.txt","w");
$content="web is the drawing with dynamis function ";
fwrite($f, $content);
echo "success";
?>