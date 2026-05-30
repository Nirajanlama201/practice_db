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
     <title>SummerProject_Menu</title>
     <link rel="stylesheet" href="SummerProject_Menu.css">
 </head>
 <body>
     <div class="nav-bar">
         <p>Welcome|<a href="ProfileOFGulf.php"><?php echo $_SESSION['name'] ?></a></p>
         <a href="logout.php">Logout</a>
     </div>
     <div class="left-menu">
         <a href="displayuser.php">Display user</a>
         <div class="dropdown">
             <button class="dropbtn">Display</button>
             <div class="dropdown-content">
                 <a href="display_email.php">Email Display</a>
                 <a href="display_Apply_details.php">Applied Clients</a>
                 <a href="display_contact.php">Contact Details</a>
             </div>
         </div>
         <a href="" class="report">Report</a>
     </div>