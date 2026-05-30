<?php
$query="SELECT * FROM `notice_tbl`";
include('connection.php');
$result = mysqli_query($con, $query);
$data=mysqli_num_rows($result);
echo "$data";

?>