<?php
include('menu.php');
include('connection.php');
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    <link rel="stylesheet" href="dashboard.css">
</head>

<body>
    <div class="container-fluid">
        <div class="row">
            <div class="col_xl Cone" onclick="movetoemail()">
                <a href="">
                    <div class="card-body">
                        <div class="boxOne">
                            <?php
                            $query = mysqli_query($con, "SELECT * FROM `foot_email_tbl`");
                            $outusers = mysqli_num_rows($query);
                            ?>
                            <div class="text-xs tone">Today's visitors</div>
                            <div class="col-auto">
                                <div class="h5 mb-0 mr-3 font-weight-bold text-gray-800" ><?php echo $outusers; ?></div>
                            </div>
                        </div>
                        <div class="boxTwo">
                            <i class="fas fa-users fa-sm fa-fw mr-2 text-gray-400"></i>
                        </div>
                    </div>
                </a>
            </div>
            <div class="col_xl Ctwo">
                <a href="">
                    <div class="card-body">
                        <div class="boxOne">
                            <?php
                            $query = mysqli_query($con, "SELECT * FROM `photo_tbl`");
                            $outusers = mysqli_num_rows($query);
                            ?>
                            <div class="text-xs ttwo">Total demands
                            </div>
                            <div class="col-auto">
                                <div class="h5 mb-0 mr-3 font-weight-bold text-gray-800"><?php echo $outusers; ?></div>
                            </div>
                        </div>
                        <div class="boxTwo">
                            <i class="fas fa-chart-bar"></i>
                        </div>
                    </div>
                </a>
            </div>
            <div class="col_xl Cthree" onclick="movetoApplicants()">
                <a href="">
                    <div class="card-body">
                        <div class="boxOne">
                            <?php
                            $query = mysqli_query($con, "SELECT * FROM `apply_job_db`");
                            $outusers = mysqli_num_rows($query);
                            ?>
                            <div class="text-xs tone tthree">Applicants
                            </div>
                            <div class="col-auto">
                                <div class="h5 mb-0 mr-3 font-weight-bold text-gray-800"><?php echo $outusers; ?></div>
                            </div>
                        </div>
                        <div class="boxTwo">
                            <i class="fas fa-users"></i>
                        </div>
                    </div>
                </a>
            </div>
            <div class="col_xl Cfour" onclick="movetoContact()">
                <a href="">
                    <div class="card-body">
                        <div class="boxOne">
                            <?php
                            $query = mysqli_query($con, "SELECT * FROM `contact_details_tbl`");
                            $outusers = mysqli_num_rows($query);
                            ?>
                            <div class="text-xs tfour">contacts
                            </div>
                            <div class="col-auto">
                                <div class="h5 mb-0 mr-3 font-weight-bold text-gray-800"><?php echo $outusers; ?></div>
                            </div>
                        </div>
                        <div class="boxTwo">
                            <i class="fas fa-user"></i>
                        </div>
                    </div>
                </a>
            </div>
            <div class="col_xl Cfive">
                <a href="AppointmentDisplay.php.">
                    <div class="card-body">
                        <div class="boxOne">
                            <?php
                            $query = mysqli_query($con, "SELECT * FROM `bookings`");
                            $outusers = mysqli_num_rows($query);
                            ?>
                            <div class="text-xs tfour">Appointments
                            </div>
                            <div class="col-auto">
                                <div class="h5 mb-0 mr-3 font-weight-bold text-gray-800"><?php echo $outusers; ?></div>
                            </div>
                        </div>
                        <div class="boxTwo">
                            <i class="fas fa-user"></i>
                        </div>
                    </div>
                </a>
            </div>

        </div>
        <div class="noticeboard">
            <?php
            $query = "SELECT * FROM `notice_tbl`";
            include('connection.php');
            $result = mysqli_query($con, $query);
            echo "<div class='notice-board'>";
            echo "<h1>Notice Board</h1>";
            while ($row = mysqli_fetch_assoc($result)) {
                $Date = $row['Date'];
                $Notice = $row['Notice'];
                echo "
                        <div class='notice'>
                            <h2>$Date</h2>
                            <p>$Notice</p>
                        </div>
                        
                        ";
            }
            echo "</div>";
            ?>
        </div>
    </div>
    <script>
       function movetoemail(){
        window.location.href='display_email.php';
        }

        function movetoApplicants(){
            window.location.href='display_Apply_details.php';
        }
        function movetoContact(){
            window.location.href='display_contact.php';
        }
    </script>
</body>

</html>