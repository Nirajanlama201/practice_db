
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Upload PDF</title>
</head>
<body>
    <h2>Upload PDF</h2>
    <form action="upload2.php" method="post" enctype="multipart/form-data">
        <label for="file">Select PDF:</label>
        <input type="file" name="file" id="file" accept="application/pdf">
        <input type="submit" name="submit" value="Upload">
    </form>
</body>
</html>
