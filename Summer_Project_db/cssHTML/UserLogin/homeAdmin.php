<?php
include('menu.php');
include('connection.php');
?>
<?php
session_start();
if (!isset($_SESSION['name'])) {
    // die("you are not logged In");
    header('location:loginform.php');
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    <link rel="stylesheet" href="prototype.css">
</head>

<body>
    <div class="container-fluid">
        <div class="row">
            <div class="col_xl Cone">
                <a href="">
                    <div class="card-body">
                        <div class="boxOne">
                        <?php
                                    $query = mysqli_query($con, "SELECT * FROM `foot_email_tbl`");
                                    $outusers = mysqli_num_rows($query);
                                    ?>
                            <div class="text-xs tone">Today's visitors</div>
                            <div class="col-auto">
                                <div class="h5 mb-0 mr-3 font-weight-bold text-gray-800"><?php echo $outusers; ?></div>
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
            <div class="col_xl Cthree">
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
            <div class="col_xl Cfour">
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

        </div>
    </div>
</body>

</html>