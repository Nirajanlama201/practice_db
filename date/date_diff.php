<?php 
$dob="2001/11/25";
$mili2=date("U");
$dob_obj=date_create($dob);

$mili1=date_format($dob_obj,"U");


$diff=$mili2-$mili1;
if ($diff<0)
 {
	$dif=$diff*(-1);
}
echo intval($diff/60/60/24/365);

 ?>