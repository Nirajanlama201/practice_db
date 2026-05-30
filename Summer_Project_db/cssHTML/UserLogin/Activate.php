<?php
$id=$_GET['id'];
$q="UPDATE `signup_tbl` SET `status`='Activate' WHERE id=$id";
$con=mysqli_connect('localhost','root','');
$db=mysqli_select_db($con,"summer_project_db");
$result=mysqli_query($con,$q);
// echo "user Activated";
header('location:adm.php');
// echo"
//     <script>
//     alert('Staff Activated');
//     document.location.href = 'adm.php';
//     </script>
    
//     ";
?>