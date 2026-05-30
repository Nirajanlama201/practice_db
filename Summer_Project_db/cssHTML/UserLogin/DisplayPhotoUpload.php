<?php
$q = "SELECT * FROM `photo_tbl` ";
$connect = mysqli_connect('localhost', 'root', '');
$db = mysqli_select_db($connect, "summer_project_db");
$result = mysqli_query($connect, $q);
echo "<table border=1 cellspacing=0>";
echo "<tr><th>ID<th>Name<th>photo<th>action</tr>";
while ($data = mysqli_fetch_array($result, MYSQLI_ASSOC)) {
        echo "<tr>";
        foreach ($data as $key => $value) {
            echo "<td>$value</td>";
        }
        $id = $data['ID'];
        echo "<td><a href='DemandPhotoview.php?id=$id' >view</a></td>";
    }
echo "</table>";




