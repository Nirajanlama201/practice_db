<?php
include('connection.php');
include('AdminMenu.php');
?>

<main>
<div class="admpanel">
            <?php
            $query1 = "SELECT * FROM `bookings` WHERE Status='Pass'";
            $result1 = mysqli_query($con, $query1);
            if ($result1) {
                $count = mysqli_num_rows($result1);
                echo "Pass = " . $count;
            }
            $query1 = "SELECT * FROM `bookings` WHERE Status='Fail'";
            $result1 = mysqli_query($con, $query1);
            if ($result1) {
                $count = mysqli_num_rows($result1);
                echo "<br><br>Fail = " . $count;
            }
            $query1 = "SELECT * FROM `bookings` WHERE Status='pending'";
            $result1 = mysqli_query($con, $query1);
            if ($result1) {
                $count = mysqli_num_rows($result1);
                echo "<br><br>Pending = " . $count;
                echo "<br><br>";
            }
            ?>
        </div>
<div class="main-content">
    <p> Appointments</p>
    <hr>
    <br>
    <fieldset>
        <?php
        $query = "SELECT * FROM `bookings`";
        include('connection.php');
        $result = mysqli_query($con, $query);
        echo "<table border=1 cellspacing=0>";
        echo "<tr><th>S.N<th>Date<th>Time<th>Name<th>Email<th>Number<th>Status<th colspan=2>Decision</tr>";

        while ($data = mysqli_fetch_array($result, MYSQLI_ASSOC)) {
            echo "<tr>";
            foreach ($data as $key => $value) {
                echo "<td>$value</td>";
            }
            $id = $data['id'];
            echo "<td><a href='ITPass.php?id=$id'>Pass</a></td>";
            echo "<td><a href='ITfail.php?id=$id'>Fail</a></td>";
            echo "</tr>";
        }
        echo "</table>";

        ?>
        </fieldset>
        </div>
    </div>
    
</main>