<?php
// include("SummerProject_Menu.php");
include("menu.php");
?>
<div class="main-content">
    <div class="search_container">
        <p></p>
        <p>Contact Display</p>
        <form action="searchContact.php" method="post">
            <input type="text" placeholder="search data" name="search">
            <button class="btn" name="submit"><i class="fa-solid fa-magnifying-glass"></i></button>
        </form>
    </div>
    <hr>
    <br>
    <div class="content-main">
    <fieldset>
        <?php
        $query = "SELECT * FROM `contact_details_tbl`";
        $connect = mysqli_connect('localhost', 'root', '');
        $db = mysqli_select_db($connect, "summer_project_db");
        $result = mysqli_query($connect, $query);
        echo "<table border=1 cellspacing=0>";
        echo "<tr><th>S.N<th>Full Name<th>Contact Number<th>Email Address<th>Feedback<th>Action</th></tr>";
        while ($data = mysqli_fetch_array($result, MYSQLI_ASSOC)) {
            echo "<tr>";
            foreach ($data as $key => $value) {
                echo "<td>$value</td>";
            }
            $id=$data['ID'];
            echo "<td><a href='deleteContact.php?id=$id' >Delete</a></td>";
            echo "</tr>";
        }
        echo "</table>";
        ?>
    </fieldset>
    </div>
</div>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
