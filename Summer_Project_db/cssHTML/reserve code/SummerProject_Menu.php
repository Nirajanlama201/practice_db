 <?php
    // session_start();
    // if(!isset($_SESSION['username'])){
    //     die("you are not logged In");
    // }

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        * {
            box-sizing: border-box;
            margin: 0px;
            padding: 0px;
            font-size: 19px;
        }

        .nav-bar {
            width: 100%;
            height: 70px;
            background-color: rgba(102, 255, 0, 0.5);
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0px 50px;
        }

        .nav-bar a{
            text-decoration: none;
        }

        .left-menu {
            display: flex;
            flex-direction: column;
            width: 20%;
            float: left;
        }

        .left-menu a {
            text-decoration: none;
            padding: 15px;
            color: black;
        }

        .left-menu a:hover {
            background-color: rgb(89, 255, 82);
        }

        /* Style the dropdown container */
        .dropdown {
            float: left;
            overflow: hidden;
        }

        /* Style the dropdown button */
        .dropdown .dropbtn {
            font-size: 17px;
            text-align: left;
            border: none;
            outline: none;
            color: black;
            padding: 14px 20px;
            background-color: inherit;
            margin: 0;
            width: 100%;
        }
        .dropdown .dropbtn:hover {
            background-color: rgb(89, 255, 82);
        }

        /* Style the dropdown content */
        .dropdown-content {
            display: none;
            position: absolute;
            background-color: rgba(29, 33, 35, .6);
            min-width: 160px;
            z-index: 1;
        }

        /* Style links inside the dropdown */
        .dropdown-content a {
            float: none;
            color: #f2f2f2;
            padding: 12px 16px;
            text-decoration: none;
            display: block;
            text-align: left;
        }

        /* Add a dark background to dropdown links on hover */
        .dropdown-content a:hover {
            background-color: #ddd;
            color: rgba(29, 33, 35, .6);
        }

        /* Show the dropdown menu on hover */
        .dropdown:hover .dropdown-content {
            display: block;
        }
        .main-content{
            width: 75%;
            float: right;
           
        }
        .main-content .content-main{
            overflow: auto;
        }
        .main-content .content-main table td,.main-content .content-main table th{
            padding:8px;
            
        }
        .main-content p{
            font-size: 25px;
            padding: 10px;
        }
        
        .main-content table{
            border-collapse: collapse;
            margin: 20px;
            width: 95%;
        }
        .main-content table td,.main-content table th{
            padding: 8px;
        }
        .main-content table tr:nth-child(odd){
            background-color: rgba(153, 153, 153,0.5);
        }
        .main-content .list-display img{
            height: 150px;
            width: 150px;
        }
       
    </style>
</head>

<body>
    <div class="nav-bar">
        <p>Welcome|user</p>
        <a href="">Logout</a>
    </div>
    <div class="left-menu">
        <a href="usersignup/signup.php">signup</a>
        <a href="usersignup/displayuser.php">Display user</a>
        <a href="">Report</a>
        <div class="dropdown">
            <button class="dropbtn">Display</button>
            <div class="dropdown-content">
                <a href="display_email.php">Email Display</a>
                <a href="display_Apply_details.php">Applied Clients</a>
                <a href="display_contact.php">Contact Details</a>
            </div>
        </div>
    </div>
 
