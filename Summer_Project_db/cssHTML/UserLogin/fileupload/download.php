<?php
// database connection details
$q="SELECT * FROM `files`";
$con=mysqli_connect('localhost','root','');
$db=mysqli_select_db($con,"summer_project_db");
$result=mysqli_query($con,$q);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <div class="container">
        <h2>Uploaded files</h2>
        <table border="1" cellspacing=0>
            <tr>
            <th>File Name</th>
            <th>File Size</th>
            <th>File Type</th>
            <th>Download</th>
            </tr>
            <tr>
                <?php
                if($result){
                    while ($data = mysqli_fetch_array($result, MYSQLI_ASSOC)) {
                        $file_path="uploads/" .$data['filename'];
                        echo "<tr>
                        <td>" . $data['filename'] . "</td>
                        <td>" . $data['filesize'] . "bytes</td>
                        <td>" . $data['filetype'] . "</td>
                        <td><a href='echo $file_path;' download='$file_path'>Download</a></td>
                        </tr>";
                    }
                }
                ?>
            </tr>
        </table>
    </div>
</body>
</html>
