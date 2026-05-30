<?php
include('AdminMenu.php');
?>

<style>
    form textarea {
        border: none;
        padding: 20px 20px 20px 20px;
        box-shadow: 0 0 20px rgba(0, 0, 0, 0.8);
        border-radius: 10px;
    }

    form {
        text-align: center;
    }
    input[type="date"]{
        width: 400px;
        height: 30px;
        border: 2px solid #03526d;
        border-radius: 5px;
    }
    input[type="submit"] {
        border: none;
        width: 100px;
        height: 50px;
        background-color: #03526d;
        color: white;
        font-size: 20px;
        border-radius: 10px;
    }

    fieldset {
        border: none;
    }
    fieldset form input[type="date"]{
        padding-left: 30px;
    }
</style>
<header class="header">
        <div class="header-left">
            <h2>Insert Notice</h2>
        </div>
        <div class="header-right">
            <a onclick="confirmLogout()" class="nav">
                logout
            </a>
        </div>
    </header>
<main>
    <div class="main-content">
        <p> Notice</p>
        <hr>
        <br>
        <fieldset>
            <form action="NoticePost.php" method="post">
                <input type="date" name="Date"><br><br>
                <textarea name="Notice" id="" rows="10" cols="50">Enter Today's Notice</textarea><br>
                <input type="submit" name="submit" class="submit" onclick='Submit()'>
                <?php
                if (isset($_POST['submit'])) {
                    $Notice = $_POST['Notice'];
                    $date=$_POST['Date'];
                    $query = "INSERT INTO `notice_tbl`( `Date`, `Notice`) VALUES ('$date','$Notice')";
                    include('connection.php');
                    $result = mysqli_query($con, $query);
                }
                ?>
            </form><br><br>
            <?php
            $query = "SELECT * FROM `notice_tbl`";
            include('connection.php');
            $result = mysqli_query($con, $query);
            echo "<table border=1 cellspacing=0>";
            echo "<tr><th>S.N<th>Date<th>Notice<th>Action</th></tr>";
            while ($data = mysqli_fetch_array($result, MYSQLI_ASSOC)) {
                echo "<tr>";
                foreach ($data as $key => $value) {
                    echo "<td>$value</td>";
                }
                $id=$data['ID'];
                echo"<td><a href='DeleteNotice.php?id=$id' onclick='Delete()'>Delete</a></td>";
                echo "</tr>";
            }
            echo "</table>";
            ?>
        </fieldset>
    </div>
</main>
<script>
function Delete(){
        alert("Notice Deleted");
    }
    function Submit(){
        alert("You Have Posted Notice.Thank You!!!");
    }
</script>