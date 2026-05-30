<!DOCTYPE html>
<html>

<head>
    <title>Upload PDF</title>
    <link rel="stylesheet" type="text/css" href="styles.css">
    <style>
        .container {
            width: 50%;
            margin: 0 auto;
            text-align: center;
        }

        input[type=file] {
            margin-bottom: 10px;
        }

        button {
            padding: 10px 20px;
            background-color: #007bff;
            color: #fff;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }

        button:hover {
            background-color: #0056b3;
        }
    </style>
</head>

<body>
    <div class="container">
        <h2>Upload PDF</h2>
        <form action="" method="post" enctype="multipart/form-data">
            <input type="file" name="pdfFile" accept=".pdf">
            <button type="submit" name="submit">Upload</button>
        </form>
    </div>
</body>

</html>





<?php
// Database connection
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "summer_project_db";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
// File upload handling
if (isset($_POST['submit'])) {
    $pdfName = $_FILES['pdfFile']['name'];
    $pdfTmpName = $_FILES['pdfFile']['tmp_name'];

    $pdfContent = file_get_contents($pdfTmpName);
    $pdfBinary = mysqli_real_escape_string($conn, $pdfContent);

    // Insert binary data into database
    $sql = "INSERT INTO `uploadfile_tbl`(`data`) VALUES ('')";

    if ($conn->query($sql) === TRUE) {
        echo "PDF stored successfully";
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
}

$conn->close();
?>