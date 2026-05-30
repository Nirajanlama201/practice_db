<?php
session_start();
if (!isset($_SESSION['name'])) {
    // die("you are not logged In");
    header('location:loginform.php');
}
?>

<?php
$id = $_GET['id'];
$q = "SELECT * FROM `apply_job_db` WHERE id=$id";
$con = mysqli_connect('localhost', 'root', '');
$db = mysqli_select_db($con, "summer_project_db");
$result = mysqli_query($con, $q);
$data = mysqli_fetch_array($result, MYSQLI_ASSOC);

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    <link rel="stylesheet" href="Listview.css">

</head>

<body>
    <nav class="navbar">
        <div class="container">
            <p><img src="image/cropped-logo.jpg" alt="">&nbsp;&nbsp;Welcome&nbsp;|&nbsp;<a href="ProfileOFGulf.php"><?php echo $_SESSION['name'] ?></a></p>
            <ul class="navbar-menu" id="navbar-menu">
                <li><a href="dashboard.php"><i class="fas fa-home fa-sm fa-fw mr-2 text-gray-400"></i>&nbsp;Home</a></li>
                <div class="dropdown-upload">
                    <button class="dropbtn-upload"><i class="fas fa-upload fa-sm fa-fw mr-2 text-gray-400"></i>&nbsp;Demand Upload</button>
                    <div class="dropdown-content-upload">
                        <a href="DemandPhotoUpload.php">Card Item Upload</a>
                    </div>
                </div>
                <div class="dropdown">
                    <button class="dropbtn"><i class="fas fa-concierge-bell fa-sm fa-fw mr-2 text-gray-400"></i>&nbsp;Services</button>
                    <div class="dropdown-content">
                        <a href="display_email.php">Email Display</a>
                        <a href="display_Apply_details.php">Applied Clients</a>
                        <a href="display_contact.php">Contact Details</a>
                        <a href="AppointmentDisplay.php">Action</a>
                    </div>
                </div>
                <div class="logout"><a onclick="confirmLogout()" class="nav">
                        logout
                    </a></div>
            </ul>
            <div class="hamburger" id="hamburger">
                <span></span>
                <span></span>
                <span></span>
            </div>
        </div>
    </nav>
    <div class="main-box-details">
        <div class="profile">
            <!-- <div class="subCover">
                <img src="<?php echo $data["LatestPhoto"]; ?>" alt="">
            </div> -->
            <div class="details">
                <img src="<?php echo $data["LatestPhoto"]; ?>" alt=""><span class="value"><?php echo $data['FullName']; ?></span>
            </div>
            <div class="file">
                <span><a href="">CV:-<?php echo $data["CV"]; ?></a></span>
                <?php
                        $file_path="uploads/" .$data['ScannedPassport'];
                        ?>
                       <span><a href='<?php echo $file_path ?>;' download='<?php echo $file_path ?>'>Download Passport</a></span> 
                <!-- <span><a href="">Passport:-<?php
                //  echo $data["ScannedPassport"]; 
                ?></a></span> -->
            </div>
        </div>
        <br>
        <br>
        <br>
        <br>
        <hr>

        <div class="main-intro">
            <div class="companyName">
                <h1>Company name || Applied job</h1>
                <span><?php echo $data['Message']; ?></span>
            </div>
            <div class="intro">
                <h1>Intro</h1>
                <ul>
                    <div class="div">
                        <li><i class="fa fa-envelope" aria-hidden="true"></i><?php echo $data['Email']; ?></li>
                    </div>
                    <div class="div">
                        <li><i class="fa fa-mobile" aria-hidden="true"></i><?php echo $data['ContactNumber']; ?></li>
                    </div>
                    <div class="div">
                        <li><i class="fa fa-map-marker" aria-hidden="true"></i><?php echo $data['CurrentAddress']; ?> </li>
                    </div>
                    <div class="div">
                        <li><i class="fa fa-map-marker" aria-hidden="true"></i><?php echo $data['PermanentAddress']; ?></li>
                    </div>
                    <div class="div" id="next">
                        <a href="MailtoClients.php?id=<?php echo $id ?>">next</a>
                    </div>
                </ul>
            </div>
        </div>
    </div>
    <script>
        function confirmLogout() {
            if (confirm("Are you sure you want to log out?")) {
                window.location.href = "logout.php";
            }
        }
        document.getElementById('hamburger').addEventListener('click', function() {
            var navbarMenu = document.getElementById('navbar-menu');
            navbarMenu.classList.toggle('active');
        });
    </script>
</body>

</html>