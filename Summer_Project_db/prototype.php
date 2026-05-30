<?php
error_reporting(0);
?>

<!DOCTYPE html>
<html lang="en">
<head>
     <title>Document</title>
</head>
<body>
    <form action="" method="post" enctype="multipart/form-data">
        <input type="file" name="uploadfile" id=""><br>
        <input type="submit" name="submit" value="upload file">
    </form>
</body>
</html>

<?php

$filename = $_FILES['uploadfile']["name"];
$tempname = $_FILES['uploadfile']["tmp_name"];
$folder = "images/".$filename;
echo $folder;
move_uploaded_file($tempname,$folder);
echo "<img src='$folder' alt='' height='100px' width='100px'>";
?>
