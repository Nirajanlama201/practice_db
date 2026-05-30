<?php
include("menu.php");

if ($_SESSION['name'] != 'GulfManagement') {
    die('This user do not have access to open this page');
}
?>

<div class="main-content">
    <p> Display User</p>
    <hr>
    <br>
    <div class="content-main">
        <fieldset>
            <?php
            $query =  "SELECT `ID`, `username`, `password`, `email`, `status` FROM `signup_tbl` ";
            $connect = mysqli_connect('localhost', 'root', '');
            $db = mysqli_select_db($connect, "summer_project_db");
            $result = mysqli_query($connect, $query);
            echo "<table border=1 cellspacing=0>";
            echo "<tr><th>S.N<th>User name<th>Password<th>Email<th>Status<th colspan=2>Action </th></tr>";
            while ($data = mysqli_fetch_array($result, MYSQLI_ASSOC)) {
                echo "<tr>";
                foreach ($data as $key => $value) {
                    echo "<td>$value</td>";
                }
                $id = $data['ID'];
                echo "<td><a href='Activate.php?id=$id'>Activate</a></td>";
                echo "<td><a href='deactivate.php?id=$id'>Deactivate</a></td>";
                echo "</tr>";
            }
            echo "</table>";
            ?>
        </fieldset>
    </div>
</div>