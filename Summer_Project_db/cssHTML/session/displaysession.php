<?php
session_start();
if(!isset($_SESSION['token'])){
    die("Your session is expired");
}
echo "Your name is : ".$_SESSION['name'];
echo "<br>Your name is : ".$_SESSION['token'];

?>