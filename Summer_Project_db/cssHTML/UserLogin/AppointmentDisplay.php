<?php
include('menu.php');
include('connection.php');
?>

<main>
    <div class="main-content">
        <p>Status of candidates</p>
        <hr>
        <br>
            <fieldset>
                <?php
                $query = "SELECT * FROM `bookings`";
                include('connection.php');
                $result = mysqli_query($con, $query);
                echo "<table border=1 cellspacing=0>";
                echo "<tr><th>S.N<th>Date<th>Time<th>Name<th>Email<th>Number<th>Status<th>Delete<th>Further</tr>";
                while ($data = mysqli_fetch_array($result, MYSQLI_ASSOC)) {
                    echo "<tr>";
                    foreach ($data as $key => $value) {
                        echo "<td>$value</td>";
                    }
                    $id = $data['id'];
                    echo "<td><a href='ITDelete.php?id=$id'>Delete</a></td>";
                    echo "<td><a href='MailSender.php?id=$id'>GO Further</a></td>";
                    echo "</tr>";
                }
                echo "</table>";
                ?>
            </fieldset>
        </div>
    </div>

</main>