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
            if (isset($_POST['submit'])) {
                $search = $_POST['search'];
                $query = "SELECT * FROM `contact_details_tbl` WHERE Id like '%$search%' or FName like '%$search%' or ContactNumber like '%$search%'";
                $connect = mysqli_connect('localhost', 'root', '');
                $db = mysqli_select_db($connect, "summer_project_db");
                $result = mysqli_query($connect, $query);
                if ($result) {
                    if (mysqli_num_rows($result) > 0) {
                        echo "<table border=1>";
                        echo "<tr><th>S.N<th>Full Name<th>Contact Number<th>Email Address<th>Feedback</th></tr>";
                        while ($data = mysqli_fetch_assoc($result)) {
                            echo "<tr>";
                                foreach ($data as $key => $value) {
                                        echo "<td>$value</td>";
                                    }
                            echo "</tr>";
                         }
                        echo "</table>";
                    }
                } else {
                    echo '<h2 class=text> data not found </h2>';
                }
            }
            ?>

        </fieldset>
    </div>
</div>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
