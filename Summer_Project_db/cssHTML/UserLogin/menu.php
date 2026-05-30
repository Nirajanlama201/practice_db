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
    <title>Menu</title>
    <link rel="stylesheet" href="menu.css">
    <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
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