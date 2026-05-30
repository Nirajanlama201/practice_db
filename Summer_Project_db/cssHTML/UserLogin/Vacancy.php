<?php
$Country = $_POST['Country'];
$CompanyName=$_POST['CompanyName'];
$Designation = $_POST['Designation'];
$Male = $_POST['Male'];
$Female = $_POST['Female'];
$Fsalary = $_POST['Fsalary'];
$Nrs = $_POST['Nrs'];
$Overtime = $_POST['Overtime'];
$Whours = $_POST['Whours'];
$Wdays = $_POST['Wdays'];
$AnnualLeave = $_POST['AnnualLeave'];
$Food = $_POST['Food'];
$Accomodation = $_POST['Accomodation'];
$Duration = $_POST['Duration'];
$status=$_POST['status'];
// $query = "INSERT INTO `jbdesc_tbl`(`Country`, `PersonnelDesignation`, `Male`, `Female`, `Fcurrency`, `NRS`, `OT`, `workingHRS`, `WorkingDays`, `Annualleave`, `Food`, `Accomodation`, `Duration`, `Status`) VALUES ('$Country','$Designation',$Male,$Female,'$Fsalary',$Nrs,'$Overtime','$Whours','$Wdays','$AnnualLeave','$Food','$Accomodation','$Duration','$status');";
$query = "INSERT INTO `jbdesc_tbl`(`Country`, `CompanyName`, `PersonnelDesignation`, `Male`, `Female`, `Fcurrency`, `NRS`, `OT`, `workingHRS`, `WorkingDays`, `Annualleave`, `Food`, `Accomodation`, `Duration`, `Status`) VALUES ('$Country','$CompanyName','$Designation',$Male,$Female,'$Fsalary',$Nrs,'$Overtime','$Whours','$Wdays','$AnnualLeave','$Food','$Accomodation','$Duration','$status')";
$connect = mysqli_connect('localhost', 'root', '');
$db = mysqli_select_db($connect, "summer_project_db");
$result = mysqli_query($connect, $query);
echo "success";
?>

