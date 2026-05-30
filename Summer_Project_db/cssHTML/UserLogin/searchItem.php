<?php
// include("SummerProject_Menu.php");
include("menu.php");
?>

<div class="main-content">
    <div class="search_container">
        <p></p>
        <p>Candidates Display</p>
        <form action="searchItem.php" method="post">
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
                $query = "SELECT * FROM `apply_job_db` where Id like '%$search%' or FullName like '%$search%' or ContactNumber like '%$search%'";
                $connect = mysqli_connect('localhost', 'root', '');
                $db = mysqli_select_db($connect, "summer_project_db");
                $result = mysqli_query($connect, $query);
                if ($result) {
                    if (mysqli_num_rows($result) > 0) {
                        echo "<table border=1>";
                        echo "<tr><th>S.N<th>Full Name<th>Email Address<th>Contact Number<th>Permanent Address<th>Currrent Address<th>Enter Message<th>Upload your CV<th>Upload latest Photo<th>Upload your Scanned Passport<th>Show</th></tr>";
                        while ($data = mysqli_fetch_assoc($result)) {
                            echo "<tr>
                                <td>" . $data['ID'] . "</td>
                                <td>" . $data['FullName'] . "</td>
                                <td>" . $data['Email'] . "</td>
                                <td>" . $data['ContactNumber'] . "</td>
                                <td>" . $data['PermanentAddress'] . "</td>
                                <td>" . $data['CurrentAddress'] . "</td>
                                <td>" . $data['Message'] . "</td>
                                <td>" . $data['CV'] . "</td>
                                <td><img src= '" . $data['LatestPhoto'] . "' height='100px' width='100px'></td>
                                <td>" . $data['ScannedPassport'] . "</td>
                                <td><a href='listView.php?id=$data[ID]'>view</a></td>
                                </tr>";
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