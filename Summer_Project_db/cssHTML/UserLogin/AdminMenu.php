<?php
session_start();
if (!isset($_SESSION['name'])) {
    // die("You are not loggedIn");
    header('location:loginform.php');
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="adm.css">
    <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
</head>

<body>
    <!-- <header class="header">
        <div class="header-left">
            <h2>DASHBOARD</h2>
        </div>
        <div class="header-right">
            <a onclick="confirmLogout()" class="nav">
                logout
            </a>
        </div>
    </header> -->

    <aside class="sidebar">
        <div class="sidebar-title">
            <div class="sidebar-brand">
                <img src="images/cropped-logo.jpg" alt="">
                <span class="material-icons-outlined">Golf Management</span>
            </div>
        </div>
        <ul class="sidebar-list">
            <a href="adm.php">
                <li class="sidebar-list-item">
                    <span class="material-icons-outlined">View user</span>
                </li>
            </a>
            <a href="bookingsDisplay.php">
                <li class="sidebar-list-item">
                    <span class="material-icons-outlined">Appointment Decision</span>
                </li>
            </a>
            <a href="NoticePost.php">
                <li class="sidebar-list-item">
                    <span class="material-icons-outlined">Notice Board</span>
                </li>
            </a>
        </ul>
    </aside>
    <script>
      function confirmLogout() {
        if (confirm("Are you sure you want to log out?")) {
          window.location.href = "logout.php";
        }
      }
    </script>
