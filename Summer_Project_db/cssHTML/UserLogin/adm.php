<?php
include('connection.php');
include('AdminMenu.php');
?>
<style>
    .admpanel table tr ,td{
        height: 50px;
        width: 200px;
        text-align: center;
    }
    .admpanel table tr th{
        background-color: #03526d;
        color: white;
        font-size: 25px;
    }
</style>
<header class="header">
    <div class="header-left">
        <h2>List of staffs</h2>
    </div>
    <div class="header-right">
        <a onclick="confirmLogout()" class="nav">
            logout
        </a>
    </div>
</header>
<main>
    <div class="admpanel">
        <?php
        $query1 = "SELECT * FROM `signup_tbl` WHERE email NOT IN ('GulfMt123@gmail.com')";
        $result1 = mysqli_query($con, $query1);
        echo "<table border=1 cellspacing=0>";
        echo "<tr><th>List<th>Numbers</th></tr>";
        if ($result1) {
            $count = mysqli_num_rows($result1);
            echo "<tr><td>Total Number Of Users </td> ";
            echo "<td>$count</td>";
            echo "</tr>";
        }
        $query1 = "SELECT * FROM `signup_tbl` WHERE status='Activate'";
        $result1 = mysqli_query($con, $query1);
        if ($result1) {
            $count = mysqli_num_rows($result1);
            echo "<tr>
            <td>Active Users</td>
            <td>$count</td>";
            echo"</tr>";

        }
        $query1 = "SELECT * FROM `signup_tbl` WHERE status='Deactivate'";
        $result1 = mysqli_query($con, $query1);
        if ($result1) {
            $count = mysqli_num_rows($result1);
            // echo "<br><br>DeActive users = " . $count;
            echo "<tr><td>DeActive Users  </td> ";
            echo "<td>$count</td>";
        }
        $query1 = "SELECT * FROM `signup_tbl` WHERE status='Pending'";
        $result1 = mysqli_query($con, $query1);
        if ($result1) {
            $count = mysqli_num_rows($result1);
            // echo "<br><br>Pending users = " . $count;
            // echo "<br><br>";
            echo "<tr><td>Pending Users  </td> ";
            echo "<td>$count</td>";
        }
        echo"</table>";
        ?>
    </div>
    <div class="main-content">
        <p> Display User</p>
        <hr>
        <br>
        <fieldset>
            <?php
            $query =  "SELECT `ID`, `username`, `password`, `email`, `status` FROM `signup_tbl` WHERE email NOT IN ('GulfManagement@gmail.com') ";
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
                echo "<td><a href='Activate.php?id=$id' onclick='Activated()'>Activate</a></td>";
                echo "<td><a href='deactivate.php?id=$id' onclick='Deactivate()'>Deactivate</a></td>";
                echo "<td><a href='deleteStaff.php?id=$id' onclick='Delete()'>Delete</a></td>";
                echo "</tr>";
            }
            echo "</table>";
            ?>
        </fieldset>

    </div>
</main>
<script>
    function Activated() {
        alert("User Activated")

    }
    function Deactivate() {
        alert("User Deactivated")

    }
    function Delete(){
        alert("User Deleted");
    }
</script>