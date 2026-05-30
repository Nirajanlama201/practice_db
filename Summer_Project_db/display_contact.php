<?php
include("SummerProject_Menu.php");
?>
<div class="main-content">
    <p>Contact Display</p>
    <hr>
    <br>
    <fieldset>
        <?php
        $query = "SELECT * FROM `contact_details_tbl`";
        $connect = mysqli_connect('localhost', 'root', '');
        $db = mysqli_select_db($connect, "summer_project_db");
        $result = mysqli_query($connect, $query);
        echo "<table border=1 cellspacing=0>";
        echo "<tr><th>S.N<th>Full Name<th>Contact Number<th>Email Address<th>Feedback</th></tr>";

        while ($data = mysqli_fetch_array($result, MYSQLI_ASSOC)) {
            echo "<tr>";
            foreach ($data as $key => $value) {
                echo "<td>$value</td>";
            }
            echo "</tr>";
        }
        echo "</table>";
        ?>
    </fieldset>
</div>