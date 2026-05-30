<?php
// include("SummerProject_Menu.php");
include("menu.php");
?>

<style>
    table th {
    }
    table tr td{
        width: 20px;
    }
</style>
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
            $query = "SELECT * FROM `apply_job_db`";
            $connect = mysqli_connect('localhost', 'root', '');
            $db = mysqli_select_db($connect, "summer_project_db");
            $result = mysqli_query($connect, $query);
            echo "<table border=1>";
            echo "<tr><th>S.N<th>Full Name<th>Enter Message<th>Upload your CV<th>Upload your Scanned Passport<th>Show</th></tr>";
            while ($data = mysqli_fetch_array($result, MYSQLI_ASSOC)) {
                echo "<tr>
                <td>" . $data['ID'] . "</td>
                <td>" . $data['FullName'] . "</td>
                <td>" . $data['Message'] . "</td>
                <td>" . $data['CV'] . "</td>
                <td>" . $data['ScannedPassport'] . "</td>
                <td><a href='listView.php?id=$data[ID]'>view</a></td>
                </tr>";
            }
            echo "</table>";
            ?>
        </fieldset>
    </div>
</div>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
