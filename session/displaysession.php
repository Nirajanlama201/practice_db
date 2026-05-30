<?php
session_start();
echo "your name is :".$_SESSION['name'];
echo "<br>Token is:".$_SESSION['token'];

?>