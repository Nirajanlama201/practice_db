<?php
// session_start();
// if (!isset($_SESSION['name'])) {
//     // die("you are not logged In");
//     header('location:loginform.php');
// }
?>
<?php
include('connection.php');
include('AdminMenu.php');
?>
    <main>
        <div class="admpanel">
            <?php
            $query1 = "SELECT * FROM `signup_tbl` WHERE email NOT IN ('GulfMt123@gmail.com')";
            $result1 = mysqli_query($con, $query1);
            if ($result1) {
                $count = mysqli_num_rows($result1);
                echo "Total number of users = " . $count;
            }
            $query1 = "SELECT * FROM `signup_tbl` WHERE status='Activate'";
            $result1 = mysqli_query($con, $query1);
            if ($result1) {
                $count = mysqli_num_rows($result1);
                echo "<br><br>Active users = " . $count;
            }
            $query1 = "SELECT * FROM `signup_tbl` WHERE status='Deactivate'";
            $result1 = mysqli_query($con, $query1);
            if ($result1) {
                $count = mysqli_num_rows($result1);
                echo "<br><br>DeActive users = " . $count;
                echo "<br><br>";
            }
            ?>
        </div>
        <div class="main-content">
            <p> Display User</p>
            <hr>
            <br>
            <fieldset>
                <?php
                $query =  "SELECT `ID`, `username`, `password`, `email`, `status` FROM `signup_tbl` WHERE email NOT IN ('GulfMt123@gmail.com') ";
                $connect = mysqli_connect('localhost', 'root', '');
                $db = mysqli_select_db($connect, "summer_project_db");
                $result = mysqli_query($connect, $query);
                echo "<table border=1 cellspacing=0>";
                echo "<tr><th>S.N<th>User name<th>Password<th>Email<th>Status<th colspan=2>Action<th>Delete</tr>";
                while ($data = mysqli_fetch_array($result, MYSQLI_ASSOC)) {
                    echo "<tr>";
                    foreach ($data as $key => $value) {
                        echo "<td>$value</td>";
                    }
                    $id = $data['ID'];
                    echo "<td><a href='Activate.php?id=$id'>Activate</a></td>";
                    echo "<td><a href='deactivate.php?id=$id'>Deactivate</a></td>";
                    echo "<td><a href='deleteStaff.php?id=$id'>Delete</a></td>";
                    echo "</tr>";
                }
                echo "</table>";
                ?>
            </fieldset>

        </div>
    </main>
