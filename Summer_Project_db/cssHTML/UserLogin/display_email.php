<?php
// include("SummerProject_Menu.php");
include("menu.php");
?>

<div class="main-content">
    <p>Email Display</p>
    <hr>
    <br>
    <div class="content-main">
    <fieldset>
        <?php
        $query = "SELECT * FROM `foot_email_tbl`";
        $connect = mysqli_connect('localhost', 'root', '');
        $db = mysqli_select_db($connect, "summer_project_db");
        $result = mysqli_query($connect, $query);
        echo "<table border=1 cellspacing=0>";
        echo "<tr><th>S.N<th>Email Address<th colspan=2>Action</th></tr>";
        while ($data = mysqli_fetch_array($result, MYSQLI_ASSOC)) {
            echo "<tr>";
            foreach ($data as $key => $value) {
                echo "<td>$value</td>";
            }
            $id=$data['ID'];
            echo "<td><a href='email_delete.php?id=$id' >Delete</a></td>";
            echo "<td><a href='Contact_person.php?id=$id' >Contact</a></td>";
            echo "</tr>";
        }
        echo "</table>";
        ?>

    </fieldset>
    </div>
</div>