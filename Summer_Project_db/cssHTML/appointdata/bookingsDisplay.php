<?php

$query= "SELECT * FROM `bookings`";
include('connection.php');
$result = mysqli_query($con, $query);
echo "<table border=1 cellspacing=0>";
echo "<tr><th>S.N<th>Date<th>Time<th>Name<th>Email<th>Number<th>Status<th colspan=2>Decision<th></tr>";

while($data = mysqli_fetch_array($result, MYSQLI_ASSOC)){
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