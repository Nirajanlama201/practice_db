
<?php
// $query="SELECT * FROM `jbdesc_tbl`";
// $connect = mysqli_connect('localhost', 'root', '');
// $db = mysqli_select_db($connect, "summer_project_db");
// $result = mysqli_query($connect, $query);
// echo "<table border=1 cellspacing=0>";
// echo "<tr><th rowspan=2>S.N</th><th rowspan=2>Country</th><th rowspan=2>Company name</th><th rowspan=2>Position</th><th colspan=2>Demand Number</th><th colspan=2>Yearly Salary</th><th rowspan=2>Over time</th><th rowspan=2>Working Hours</th><th rowspan=2>Working days</th><th rowspan=2>Yearly Holidays</th><th rowspan=2>Food</th><th rowspan=2>Accomodation</th><th rowspan=2>Duration</th><th rowspan=2>Status</th></tr>
// <tr><th>Male</th><th>Female</th><th>AUD</th><th>NRS</th></tr>";
// while ($data = mysqli_fetch_array($result, MYSQLI_ASSOC)) {
//     echo "<tr>";
//     foreach ($data as $key => $value) {
//         echo "<td>$value</td>";
//     }
//     $id=$data['ID'];
//     echo "<td><a href='Job.php?id=$id' >Apply</a></td>";
//     echo "</tr>";
// }
// echo "</table>";
?>
<style>
    .styled-table {
    border-collapse: collapse;
    margin: 25px 0;
    font-size: 18px;
    min-width: 400px;
    box-shadow: 0 0 20px rgba(0, 0, 0, 0.15);
}
.styled-table caption{
    margin-bottom: 20px;
    font-size: 25px;
    border: 1px solid black;
    padding: 20px;
    background-color: cadetblue;
    color: white;
}
.styled-table thead tr {
    background-color: #009879;
    color: #ffffff;
    text-align: left;
    font-weight: bold;
}

.styled-table th,
.styled-table td {
    padding: 12px 15px;
    border: 1px solid #dddddd;
}

.styled-table tbody tr {
    border-bottom: 1px solid #dddddd;
}

.styled-table tbody tr:nth-of-type(even) {
    background-color: #f3f3f3;
}

.styled-table tbody tr:last-of-type {
    border-bottom: 2px solid #009879;
}

</style>
 <?php

 $id=$_GET['id'];
$query="SELECT * FROM `photo_tbl` where id=$id";
include("connection.php");
$result = mysqli_query($con, $query);

echo "<table class='styled-table'>";

while ($row = mysqli_fetch_assoc($result)) {
    $CompanyName = $row['CompanyName'];
    $Name = $row['FName'];
    $Country = $row['Country'];
    $Male = $row['Male'];
    $Female = $row['Female'];
    $Fcurrency = $row['Fcurrency'];
    $NRS = $row['NRS'];
    $OT = $row['OT'];
    $workingHRS = $row['workingHRS'];
    $WorkingDays = $row['WorkingDays'];
    $Annualleave = $row['Annualleave'];
    $Food = $row['Food'];
    $Accomodation = $row['Accomodation'];
    $Duration = $row['Duration'];
    echo "
    
        <caption>$CompanyName</caption>
        <tbody>
            <tr>
                <td colspan='2'><strong>Country:</strong></td>
                <td colspan='2'>$Country</td>
                <td colspan='2'><strong>Position:</strong></td>
                <td colspan='2'> $Name</td>
            </tr>
            <tr>
                <td colspan='2'><strong>Over Time:</strong></td>
                <td colspan='2'>$OT</td>
                <td colspan='2'><strong>Working Hours:</strong></td>
                <td colspan='2'>$workingHRS</td>
            </tr>
            <tr>
                <td colspan='2'><strong>Yearly Holidays:</strong></td>
                <td colspan='2'>$Annualleave</td>
                <td colspan='2'><strong>Working Days:</strong></td>
                <td colspan='2'>$WorkingDays</td>
            </tr>
            <tr>
                <td colspan='2'><strong>Food:</strong></td>
                <td colspan='2'>$Food</td>
                <td colspan='2'><strong>Accomodation:</strong></td>
                <td colspan='2'>$Accomodation</td>
            </tr>
            <tr>
                <td colspan='2'><strong>Demand Numbers</strong></td>
                <td colspan='2'><strong>Monthly Salary</strong></td>
                <td colspan='2'><strong>Duration:</strong></td>
                <td colspan='2'> $Duration</td>
            </tr>
            <tr>
                <td><strong>Male</strong></td>
                <td><strong>Female</strong></td>
                <td><strong>AUD</strong></td>
                <td><strong>NRS</strong></td>
                <td colspan='4' rowspan='2'><a href='requirements.php?id=$id'>Apply</a></td>
            </tr>
            <tr>
            <td rowspan='2'>$Male</td>
            <td rowspan='2'>$Female</td>
            <td rowspan='2'>$Fcurrency</td>
            <td rowspan='2'>$NRS</td>
            </tr>
        </tbody>
          ";
}
echo "</table>";
?>