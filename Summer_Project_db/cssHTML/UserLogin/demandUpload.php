<?php
// include("SummerProject_Menu.php");
include("menu.php");
?>
<link rel="stylesheet" href="demandUpload.css">
<link rel="stylesheet" href="all.css">

<body>
    <form action="Vacancy.php" method="post">
        <div class="upload">
            <caption>Vacancy Upload</caption>
        </div>

        <input type="text" class="Country" name="Country" placeholder="Country Name">
        <input type="text" class="CompanyName" name="CompanyName" placeholder="Company Name">
        <input type="text" class="Designation" name="Designation" placeholder="Designation"><br>
        <input type="number" class="Male" name="Male" placeholder="Male">
        <input type="number" class="Female" name="Female" placeholder="Female"><br>
        <input type="text" class="Fsalary" name="Fsalary" placeholder="Foreign Salary">
        <input type="number" class="Nrs" name="Nrs" placeholder="NRS"><br>
        <input type="text" class="Overtime" name="Overtime" placeholder="Over Time">
        <input type="text" class="Whours" name="Whours" placeholder="Working Hours">
        <input type="text" class="Wdays" name="Wdays" placeholder="Working days"><br>
        <input type="text" class="AnnualLeave" name="AnnualLeave" placeholder="Annual Leave">
        <input type="text" class="Food" name="Food" placeholder="Food"><br>
        <input type="text" class="Accomodation" name="Accomodation" placeholder="Accomodation">
        <input type="text" class="Duration" name="Duration" placeholder="Duration"><br>
        <input type="text" class="" name="status" placeholder="Status"><br>
        <input type="submit" class="" name="btn" placeholder="">
    </form>
</body>

</html>