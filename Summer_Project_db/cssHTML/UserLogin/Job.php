<?php
$id = $_GET['id'];
$q = "SELECT * FROM `photo_tbl` where id=$id";
$con = mysqli_connect('localhost', 'root', '');
$db = mysqli_select_db($con, "summer_project_db");
$result = mysqli_query($con, $q);
$data = mysqli_fetch_array($result, MYSQLI_ASSOC);
?>
<link rel="stylesheet" href="table.css">

<body>
    <div class="table-container">
        <table border="1">
            <caption>company name: <span><?php echo $data['CompanyName']; ?></span></caption>
            <tr>
                <th align="center" colspan="2">Country:&nbsp;&nbsp;<?php echo $data['Country']; ?></th>
                <th colspan="2"><strong>Position:</strong>&nbsp;&nbsp;<?php echo $data['PersonnelDesignation']; ?></th>
            </tr>
            <tr>
                <th colspan="2">Salary</th>
                <th colspan="2">Demand Number</th>
            </tr>
            <tr>
                <td><strong>AUD:</strong><?php echo $data['Fcurrency']; ?></td>
                <td><strong>Nrs:</strong>&nbsp;&nbsp;<?php echo $data['NRS']; ?></td>
                <td><strong>Male:</strong><?php echo $data['Male']; ?></td>
                <td><strong>Female:</strong><?php echo $data['Female']; ?></td>
            </tr>
            <tr>
                <td colspan="2"><strong>Over Time:</strong>&nbsp;&nbsp;<?php echo $data['OT']; ?></td>
                <td colspan="2"><strong>Working Hours:</strong>&nbsp;&nbsp;<?php echo $data['workingHRS']; ?></td>
            </tr>
            <tr>
                <td colspan="2"><strong>Yearly Holidays:</strong>&nbsp;&nbsp;<?php echo $data['Annualleave']; ?></td>
                <td colspan="2"><strong>Working days:</strong>&nbsp;&nbsp;<?php echo $data['WorkingDays']; ?></td>
            </tr>
            <tr>
                <td colspan="2"><strong>Food:</strong>&nbsp;&nbsp;<?php echo $data['Food']; ?></td>
                <td ><strong>Accomodation:</strong>&nbsp;&nbsp;<?php echo $data['Accomodation']; ?></td>
                <td ><strong>Duration:</strong>&nbsp;&nbsp;<?php echo $data['Duration']; ?></td>
            </tr>
        </table>
        <a href=" requirements.php?id=<?php echo $id; ?> ">Interested</a>
    </div>
</body>

</html>


