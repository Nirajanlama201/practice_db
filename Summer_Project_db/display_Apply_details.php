<?php
include("SummerProject_Menu.php")
?>
<div class="main-content">
    <p>Candidates Display</p>
    <hr>
    <br>
    <div class="content-main">
        <fieldset>
            <?php
            $query = "SELECT * FROM `apply_job_db`";
            $connect = mysqli_connect('localhost', 'root', '');
            $db = mysqli_select_db($connect, "summer_project_db");
            $result = mysqli_query($connect, $query);
            echo "<table border=1>";
            echo "<tr><th>S.N<th>Full Name<th>Email Address<th>Contact Number<th>Permanent Address<th>Currrent Address<th>Enter Message<th>Upload your CV<th>Upload latest Photo<th>Upload your Scanned Passport<th>Show</th></tr>";
            while ($data = mysqli_fetch_array($result, MYSQLI_ASSOC)) {
                echo "<tr>";
                foreach ($data as $key => $value) {
                    echo "<td>$value</td>";
                }
                $id=$data['ID'];
                echo "<td><a href='listView.php?id=$id'>view</a></td>";
                echo "</tr>";
            }
            echo "</table>";
            ?>
        </fieldset>
    </div>
</div>