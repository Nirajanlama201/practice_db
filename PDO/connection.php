
<?php
	
	$server='localhost';
	$username='root';
	$password='';
	$db='practice_db';
	try{

		$conn=new PDO("mysql:host=$server;dbname=$db",$username,$password);
		$conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
		$query="select * from tbl_users where status=?";

		$stmt=$conn->prepare($query);

		$stmt->bindparam(1,$status);
		$status='active';

		$stmt->execute();

		$data=$stmt->fetchAll();
		print_r($data);
		$stmt->execute();
		echo "connected";
	}
	catch(Exception $e)
	{
		die($e->getMessage());
	}

?>