<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Download PDF</title>
</head>
<body>
    <h2>Download PDFs</h2>
    <?php
    $dir = "uploads/";
    if (is_dir($dir)) {
        if ($dh = opendir($dir)) {
            while (($file = readdir($dh)) !== false) {
                if ($file != "." && $file != "..") {
                    echo "<a href='download.php?file=$file'>$file</a><br>";
                }
            }
            closedir($dh);
        }
    }
    ?>
</body>
</html>
