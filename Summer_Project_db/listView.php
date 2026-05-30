<?php
$id=$_GET['id'];
$q="SELECT * FROM `apply_job_db` WHERE id=$id";
$con=mysqli_connect('localhost','root','');
$db=mysqli_select_db($con,"summer_project_db");
$result=mysqli_query($con,$q);
$data=mysqli_fetch_array($result,MYSQLI_ASSOC);
include "SummerProject_Menu.php";
?>

<div class="main-content">
<p>Candidates Display</p>
    <hr>
    <br>
    <div class="list-display">
        
    <img src="images/<?php echo $data['LatestPhoto']; ?>" alt="">
        <h3>Name :               <?php echo $data['FullName']; ?></h3>
        <h3>Email Address :      <?php echo $data['Email']; ?></h3>
        <h3>Contact Number :     <?php echo $data['ContactNumber']; ?></h3>
        <h3>Permanent Address :  <?php echo $data['PermanentAddress']; ?></h3>
        <h3>Current Address :    <?php echo $data['CurrentAddress']; ?></h3>
        <h3>Message :            <?php echo $data['Message']; ?></h3>
    </div>
    <a href="apply_job_delete.php?id=<?php echo $id; ?>" onclick="return confirm('Are you sure to delete')"> Delete</a>
</div>