<?php

$name=$_POST['name'];
$number=$_POST['contact'];
$email=$_POST['email'];
$textfield=$_POST['textf'];

$query="INSERT INTO `contact_details_tbl`(`FName`, `ContactNumber`, `EmailAddress`, `Feedback`) VALUES ('$name',$number,'$email','$textfield')";
$connect=mysqli_connect('localhost','root','');
$db=mysqli_select_db($connect,"summer_project_db");
$result=mysqli_query($connect,$query);
echo"
    <script>
    alert('Sent Successfully');
    document.location.href = 'contactUs.php';
    </script>
    
    ";
?>