<?php
$server='localhost';
$username='root';
$password='';
$db='practice_db';
//$connection=mysqli_connect($server,$username,$password)

try{
	$conn=new PDO("mysql:host=$server;dbname=$db", $username, $password);

	// $conn->setAttribute(PDO::ATTER_ERRMODE,PDO::ERRMODE_EXCEPTION);
	$query="SELECT * FROM `tbl_users` where status=? ";
    $stmt=$conn->prepare($query);
	$stmt->bindparam(1,$status);

	$status='active';

	$stmt->execute();

	$data=$stmt->fetchall();

	print_r($data);

	$stmt->execute();

echo "connected";

}
catch(Exception $e)
{
	die($e->getMessage()); 
}
?>