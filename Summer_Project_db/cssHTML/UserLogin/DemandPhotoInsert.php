<?php

$CompanyName=$_POST['CompanyName'];
$Name=$_POST['Name'];
$Country=$_POST['Country'];
$Photo=$_FILES['photo']['name'];
$Male=$_POST['Male'];
$Female=$_POST['Female'];
$Fcurrency=$_POST['Fcurrency'];
$NRS=$_POST['NRS'];
$OverTime=$_POST['OverTime'];
$WorkingHRS=$_POST['WorkingHRS'];
$WorkingDays=$_POST['WOrkingDays'];
$Annualleave=$_POST['Annualleave'];
$Food=$_POST['Food'];
$Accomodation=$_POST['Accomodation'];
$Duration=$_POST['Duration'];
// $q="INSERT INTO `photo_tbl`(`FName`, `Country`, `Photo`) VALUES ('$Name','$Country','$Photo')";

$q="INSERT INTO `photo_tbl`(`CompanyName`, `FName`, `Country`, `Photo`, `Male`, `Female`, `Fcurrency`, `NRS`, `OT`, `workingHRS`, `WorkingDays`, `Annualleave`, `Food`, `Accomodation`, `Duration`) VALUES ('$CompanyName','$Name','$Country','$Photo','$Male','$Female','$Fcurrency',$NRS,'$OverTime','$WorkingHRS','$WorkingDays','$Annualleave','$Food','$Accomodation','$Duration')";
move_uploaded_file($_FILES['photo']['tmp_name'],"imageUpload/$Photo");
$con=mysqli_connect('localhost','root','');
$db=mysqli_select_db($con,"summer_project_db");
$result=mysqli_query($con,$q);
// echo "Photo uploaded";
echo"
    <script>
    alert('Uploaded Successfully');
    document.location.href = 'DemandPhotoUpload.php';
    </script>
    ";

?>