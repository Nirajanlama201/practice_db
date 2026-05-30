<?php
$id = $_GET['id'];
$q = "SELECT * FROM `photo_tbl` WHERE id=$id";
$con = mysqli_connect('localhost','root', '');
$db = mysqli_select_db($con, "summer_project_db");
$result = mysqli_query($con, $q);
$data = mysqli_fetch_array($result, MYSQLI_ASSOC);
?>
<div class="list-display">
    <h3>Name :<?php echo $data['FName']; ?></h3>
    <img src="imageUpload/<?php echo $data['Photo']; ?>" alt="" height="100px" width="100px">
</div>

