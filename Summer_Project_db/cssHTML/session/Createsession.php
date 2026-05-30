<?php
session_start();
$_SESSION['name']="admin";
$_SESSION['token']="hello";
echo "You have saved your session";
?>