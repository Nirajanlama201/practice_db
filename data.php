<?php
//to execute any query we follow following steps

/*
1. connecting to db server
2. selecting database
3. executing query

1.mysqli_connect(server name,user name,password)
2.mysqli_select_db(connection,databasename)
3.mysqli_query(connection,query)

*/

//$query="INSERT INTO 'tbl_items'('name','price','photo','remarks')values('samsung','8000','null','ok')";

$query="INSERT INTO `tbl_item`(`name`, `price`, `photo`, `remarks`) VALUES ('oppo','8000','null','ok')";

$con=mysqli_connect('localhost','root','');
$db=mysqli_select_db($con,"practice_db");
$result=mysqli_query($con,$query);
echo "success";
?>